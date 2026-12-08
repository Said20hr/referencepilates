<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/** Blog articles shown to members in "Articles". */
class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'article';

    protected static ?string $pluralModelLabel = 'articles';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Article')->schema([
                TextInput::make('title')->label('Titre')->required()->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->label('Adresse (slug)')->required()->maxLength(255)->unique(ignoreRecord: true),
                Textarea::make('excerpt')->label('Résumé')->rows(2)->maxLength(500)
                    ->helperText('Deux lignes affichées dans la liste des articles.'),
                FileUpload::make('image')->label('Image')->image()->disk('public')
                    ->directory('posts/'.now()->format('FY'))->maxSize(4096)->imageEditor(),
                RichEditor::make('body')->label('Contenu')->required()->columnSpanFull(),
            ]),
            Section::make('Publication')->columns(2)->schema([
                Select::make('status')->label('Statut')->required()->native(false)->default('DRAFT')
                    ->options(['PUBLISHED' => 'Publié', 'DRAFT' => 'Brouillon']),
                Toggle::make('featured')->label('Mis en avant')->inline(false),
            ]),
            Section::make('Référencement')->collapsed()->schema([
                TextInput::make('seo_title')->label('Titre SEO')->maxLength(255),
                Textarea::make('meta_description')->label('Description SEO')->rows(2)->maxLength(300),
                TextInput::make('meta_keywords')->label('Mots-clés'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square(),
                TextColumn::make('title')->label('Titre')->searchable()->weight('semibold')->wrap(),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn ($state) => $state === 'PUBLISHED' ? 'Publié' : 'Brouillon')
                    ->color(fn ($state) => $state === 'PUBLISHED' ? 'success' : 'gray'),
                IconColumn::make('featured')->label('En avant')->boolean(),
                TextColumn::make('updated_at')->label('Modifié')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(['PUBLISHED' => 'Publié', 'DRAFT' => 'Brouillon']),
            ])
            ->headerActions([
                CreateAction::make()->label('Nouvel article')->slideOver()->modalWidth('4xl')
                    ->mutateDataUsing(fn (array $data) => $data + ['author_id' => auth()->id()]),
            ])
            ->recordActions([
                EditAction::make()->slideOver()->modalWidth('4xl'),
                DeleteAction::make()->modalDescription("L'article disparaîtra de l'espace membre. Son image reste stockée."),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPosts::route('/')];
    }
}
