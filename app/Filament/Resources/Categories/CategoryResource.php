<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CategoryTree;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Catégories';

    protected static ?string $modelLabel = 'catégorie';

    protected static ?string $pluralModelLabel = 'catégories';

    protected static array $levelColors = ['#f43f5e', '#14b8a6', '#0ea5e9', '#8b5cf6', '#f59e0b'];

    protected static function getCategoryOptions(?int $excludeId = null): array
    {
        $categories = Category::query()
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        $arrowIcon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="%s" style="width:14px;height:14px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>';

        $options = [];

        $buildTree = function ($parentId, $depth) use (&$buildTree, &$options, $categories, $arrowIcon, $excludeId) {
            foreach ($categories->where('parent_id', $parentId) as $category) {
                if ($excludeId !== null && $category->id === $excludeId) {
                    continue;
                }

                $color = self::$levelColors[$depth % count(self::$levelColors)];
                $leftSpacing = $depth * 22;
                $icon = sprintf($arrowIcon, $color);

                $options[$category->id] = '<span style="display:inline-flex;align-items:center;gap:8px;padding:6px 4px;margin-left:' . $leftSpacing . 'px;color:' . $color . ';font-weight:600;">'
                    . ($depth > 0 ? $icon : '')
                    . '<span>' . e($category->name) . '</span>'
                    . '</span>';

                $buildTree($category->id, $depth + 1);
            }
        };

        $buildTree(null, 0);

        return $options;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informations générales')
                    ->columns(1)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Ce nom de catégorie est déjà utilisé. Veuillez en choisir un différent.',
                            ])
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state)))
                            ->helperText('Le slug est généré automatiquement à partir de ce nom.'),

                        TextInput::make('short_name')
                            ->label('Nom court (menus)')
                            ->maxLength(40)
                            ->helperText('Affiché dans le menu des catégories et sur les cartes. Laisser vide pour utiliser le nom complet.'),

                        Hidden::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Select::make('parent_id')
                            ->label('Catégorie parente')
                            ->options(fn ($record) => self::getCategoryOptions($record?->id))
                            ->allowHtml()
                            ->searchable()
                            ->native(false)
                            ->placeholder('Aucune (catégorie principale)')
                            ->helperText('Laisser vide si cette catégorie est une catégorie principale.'),

                        TextInput::make('order')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->default(0),

                        Textarea::make('description')
                            ->label('Description')
                            ->maxLength(500)
                            ->rows(4),
                    ]),

                Section::make('Image')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('picture')
                            ->label('Image')
                            ->image()
                            ->imageEditor()
                            ->maxSize(4096)
                            ->directory('categories'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->whereNull('parent_id')
                ->with(['children.children.children']))
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('children_count')
                    ->label('Sous-catégories')
                    ->counts('children')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('videos_count')
                    ->label('Vidéos')
                    ->counts('videos')
                    ->badge()
                    ->color('success'),

                TextColumn::make('order')
                    ->label('Ordre')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                Panel::make([
                    ViewColumn::make('children_tree')
                        ->view('filament.tables.columns.category-children-tree'),
                ])->collapsible(),
            ])
            ->defaultSort('order', 'asc')
            ->recordActions([
                EditAction::make()
                    ->slideOver()
                    ->modalWidth('xl')
                    ->modalHeading('Modifier la catégorie')
                    ->modalDescription('Êtes-vous sûr de vouloir mettre à jour cette catégorie ?')
                    ->modalSubmitActionLabel('Oui, confirmer la mise à jour'),
                DeleteAction::make()
                    ->hidden(fn (Category $record) => $record->videos()->exists() || $record->children()->exists())
                    ->modalHeading('Supprimer la catégorie')
                    ->modalDescription('Êtes-vous sûr de vouloir supprimer cette catégorie ? Le contenu lié devra être réaffecté.')
                    ->modalSubmitActionLabel('Oui, supprimer'),
            ])
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => CategoryTree::route('/'),
            'list'   => ListCategories::route('/list'),
            'create' => CreateCategory::route('/create'),
            'edit'   => EditCategory::route('/{record}/edit'),
        ];
    }
}
