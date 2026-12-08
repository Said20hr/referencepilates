<?php

namespace App\Filament\Resources\Videos;

use App\Filament\Resources\Videos\Pages\CreateVideo;
use App\Filament\Resources\Videos\Pages\EditVideo;
use App\Filament\Resources\Videos\Pages\ListVideos;
use App\Filament\Resources\Videos\Pages\VideoStats;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Video;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Vidéos';

    protected static ?string $modelLabel = 'vidéo';

    protected static ?string $pluralModelLabel = 'vidéos';

    /**
     * Nombre de niveaux affichés dans la pile de catégories.
     */
    public const MAX_LEVELS = 3;

    /**
     * Remonte la chaîne de catégories (de la catégorie elle-même jusqu'à la racine),
     * puis la retourne dans l'ordre racine → feuille.
     */
    public static function getCategoryChain(?Category $category): array
    {
        $chain = [];

        while ($category) {
            $chain[] = $category->name;
            $category = $category->parent;
        }

        return array_reverse($chain);
    }

    /**
     * Construit la liste des catégories avec indentation pour
     * distinguer visuellement les catégories principales des sous-catégories.
     */
    /**
     * Construit la liste des catégories avec icônes Heroicon et couleurs par niveau.
     */
    protected static function getCategoryOptions(): array
    {
        $categories = Category::query()
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        $colors = ['#f43f5e', '#14b8a6', '#0ea5e9', '#8b5cf6', '#f59e0b'];

        // Icône Heroicon "arrow-right" (outline) en SVG brut
        $arrowIcon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="%s" style="width:14px;height:14px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>';

        $options = [];

        $buildTree = function ($parentId, $depth) use (&$buildTree, &$options, $categories, $colors, $arrowIcon) {
            foreach ($categories->where('parent_id', $parentId) as $category) {
                $color = $colors[$depth % count($colors)];
                $leftSpacing = $depth * 22; // pixels d'indentation par niveau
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
                Tabs::make('Vidéo')
                    ->columnSpanFull()
                    ->tabs([

                        Tab::make('Général')
                            ->icon(Heroicon::OutlinedInformationCircle)
                            ->schema([
                                Section::make('Informations principales')
                                    ->columns(1)
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Titre')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->validationMessages([
                                                'unique' => 'Ce titre est déjà utilisé par une autre vidéo. Veuillez en choisir un différent.',
                                            ])
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('slug', Str::slug($state));
                                            })
                                            ->helperText('Le titre affiché sur la page de la vidéo et dans les listes. Le slug est généré automatiquement à partir de ce titre.'),

                                        Hidden::make('slug')
                                            ->required()
                                            ->unique(ignoreRecord: true),

                                        Select::make('category_id')
                                            ->label('Catégorie')
                                            ->options(fn () => self::getCategoryOptions())
                                            ->allowHtml()
                                            ->required()
                                            ->searchable()
                                            ->native(false)
                                            ->helperText('Choisissez le niveau exact auquel appartient la vidéo : catégorie principale, sous-catégorie, ou sous-sous-catégorie.'),

                                        TextInput::make('order')
                                            ->label('Position dans la catégorie')
                                            ->numeric()
                                            ->minValue(0)
                                            ->helperText('Les vidéos s’affichent aux membres de la plus petite à la plus grande position. Vous pouvez aussi les glisser depuis la liste avec « Réordonner ».'),

                                        Select::make('tags')
                                            ->label('Tags')
                                            ->relationship('tags', 'name')
                                            ->multiple()
                                            ->searchable()
                                            ->preload()
                                            ->helperText('Mots-clés associés à la vidéo, utilisés pour la recherche et les suggestions.'),

                                        TextInput::make('vimeo_link')
                                            ->label('Vidéo Vimeo')
                                            ->required()
                                            ->regex('/^\s*(\d+|https:\/\/(www\.|player\.)?vimeo\.com\/(video\/)?\d+\S*)\s*$/')
                                            ->validationMessages([
                                                'regex' => 'Collez le lien Vimeo (ex : https://vimeo.com/123456789) ou seulement son numéro.',
                                            ])
                                            // The site stores and plays the numeric Vimeo id.
                                            ->dehydrateStateUsing(fn (?string $state) => preg_match('/(\d{5,})/', (string) $state, $m) ? $m[1] : trim((string) $state))
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Lien Vimeo ou numéro de la vidéo. Le numéro est enregistré automatiquement.'),

                                        TextInput::make('duration')
                                            ->label('Durée')
                                            ->required()
                                            ->regex('/^([0-9]{1,2}):([0-5][0-9])$/')
                                            ->validationMessages([
                                                'regex' => 'La durée doit être au format minutes:secondes, ex : 12:45.',
                                            ])
                                            ->placeholder('12:45')
                                            ->helperText('Durée de la vidéo au format mm:ss.'),
                                    ]),

                                Section::make('Visibilité')
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('available')
                                            ->label('Disponible')
                                            ->onIcon('heroicon-m-check')
                                            ->offIcon('heroicon-m-x-mark')
                                            ->onColor('success')
                                            ->offColor('danger')
                                            ->helperText('Si désactivé, la vidéo est masquée du site mais reste dans l\'administration.'),

                                        Toggle::make('new')
                                            ->label('Nouveauté')
                                            ->onIcon('heroicon-m-sparkles')
                                            ->onColor('warning')
                                            ->helperText('Affiche un badge "Nouveau" sur la vidéo pendant la période définie par le site.'),
                                    ]),
                            ]),

                        Tab::make('Contenu')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Image de couverture')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(4096)
                                    ->directory('videos')
                                    ->helperText('Format JPG, PNG ou WEBP. Taille maximale 4 Mo. Cette image sert de miniature sur le site.'),

                                Textarea::make('excerpt')
                                    ->label('Extrait / Résumé')
                                    ->required()
                                    ->maxLength(300)
                                    ->rows(3)
                                    ->helperText('Court résumé affiché dans les listes de vidéos. 300 caractères maximum.'),

                                RichEditor::make('body')
                                    ->label('Description complète')
                                    ->required()
                                    ->columnSpanFull()
                                    ->helperText('Description détaillée affichée sur la page de la vidéo. Mise en forme riche disponible.'),
                            ]),

                        Tab::make('SEO')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                Section::make('Référencement')
                                    ->description('Ces champs influencent l\'affichage de la vidéo dans les moteurs de recherche.')
                                    ->columns(1)
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label('Titre SEO')
                                            ->maxLength(60)
                                            ->helperText('Titre affiché dans les résultats Google. 60 caractères maximum recommandé.'),

                                        Textarea::make('meta_description')
                                            ->label('Méta description')
                                            ->maxLength(160)
                                            ->rows(2)
                                            ->helperText('Description affichée sous le titre dans les résultats Google. 160 caractères maximum recommandé.'),

                                        TextInput::make('meta_keywords')
                                            ->label('Mots-clés SEO')
                                            ->maxLength(255)
                                            ->helperText('Mots-clés séparés par des virgules, ex : pilates, renforcement, débutant.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->addSelect([
                    'viewers_count' => DB::table('user_video')->selectRaw('count(distinct user_id)')->whereColumn('user_video.video_id', 'videos.id'),
                    'completed_count' => DB::table('user_video')->selectRaw('count(distinct user_id)')->whereColumn('user_video.video_id', 'videos.id')
                        ->where(fn ($w) => $w->where('seen', 1)->orWhere('completed', 1)),
                ]))
            ->recordUrl(fn (Video $record) => static::getUrl('stats', ['record' => $record]))
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->square(),

                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->wrap()
                    ->limit(30),

                ViewColumn::make('category_stack')
                    ->label('Catégorie et Ancêtres')
                    ->view('filament.tables.columns.category-stack'),

                ToggleColumn::make('available')
                    ->label('Disponible')
                    ->onColor('success')
                    ->offColor('danger'),

                TextColumn::make('duration')
                    ->label('Durée')
                    ->icon('heroicon-o-clock')
                    ->iconPosition('before')
                    ->color('gray'),

                TextColumn::make('viewers_count')
                    ->label('Spectateurs')
                    ->state(fn (Video $record): int => (int) $record->viewers_count)
                    ->badge()
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('viewers_count', $direction)),

                TextColumn::make('completion')
                    ->label('Vue en entier')
                    ->state(fn (Video $record) => $record->viewers_count
                        ? round($record->completed_count / $record->viewers_count * 100).' %'
                        : '—')
                    ->description(fn (Video $record) => $record->completed_count ? $record->completed_count.' membres' : null)
                    ->color('gray'),

                TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),

                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->color('gray'),

                TextColumn::make('created_at')
                    ->label('Ajoutée le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            // Order of the videos inside a category, as members see it: filter by category,
            // click « Réordonner », then drag the videos.
            ->reorderable('order')
            ->reorderRecordsTriggerAction(fn ($action, bool $isReordering) => $action
                ->button()
                ->label($isReordering ? 'Terminer' : 'Réordonner')
                ->tooltip('Filtrez d’abord par catégorie, puis glissez les vidéos dans l’ordre voulu.'))
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Catégorie')
                    ->options(fn () => self::getCategoryOptions())
                    ->searchable(),

                TernaryFilter::make('available')
                    ->label('Disponibilité')
                    ->placeholder('Toutes')
                    ->trueLabel('Disponibles')
                    ->falseLabel('Indisponibles'),
            ])
            ->recordActions([
                Action::make('stats')
                    ->label('Statistiques')
                    ->icon(Heroicon::OutlinedChartBar)
                    ->url(fn (Video $record) => static::getUrl('stats', ['record' => $record])),
                EditAction::make()
                    ->label('Éditer'),
                ActionGroup::make([
                    Action::make('toggleAvailable')
                        ->label(fn (Video $record) => $record->available ? 'Masquer du site' : 'Remettre en ligne')
                        ->icon(fn (Video $record) => $record->available ? Heroicon::OutlinedEyeSlash : Heroicon::OutlinedEye)
                        ->action(fn (Video $record) => $record->update(['available' => ! $record->available])),
                    DeleteAction::make()
                        ->label('Supprimer définitivement')
                        ->modalHeading('Supprimer définitivement la vidéo ?')
                        ->modalDescription('La fiche, les statistiques et la place dans les programmes des membres seront perdues. Pour la retirer du site sans rien perdre, utilisez plutôt « Masquer du site ».')
                        ->modalSubmitActionLabel('Oui, supprimer définitivement'),
                ]),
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
            'index'  => ListVideos::route('/'),
            'create' => CreateVideo::route('/create'),
            'edit'   => EditVideo::route('/{record}/edit'),
            'stats'  => VideoStats::route('/{record}/stats'),
        ];
    }
}
