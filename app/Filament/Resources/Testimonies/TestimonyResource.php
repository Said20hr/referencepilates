<?php

namespace App\Filament\Resources\Testimonies;

use App\Filament\Resources\Testimonies\Pages\ListTestimonies;
use App\Models\Testimony;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class TestimonyResource extends Resource
{
    protected static ?string $model = Testimony::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $recordTitleAttribute = 'firstName';

    protected static string|UnitEnum|null $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Témoignages';

    protected static ?string $modelLabel = 'témoignage';

    protected static ?string $pluralModelLabel = 'témoignages';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Identité')
                    ->description('Informations sur la personne qui témoigne')
                    ->columns(1)
                    ->schema([
                        TextInput::make('firstName')
                            ->label('Prénom')
                            ->required()
                            ->maxLength(100)
                            ->regex('/^[A-Za-zÀ-ÿ\'\-\s]+$/')
                            ->validationMessages([
                                'regex' => 'Le prénom ne doit contenir que des lettres, espaces, apostrophes ou tirets (pas de chiffres ni de caractères spéciaux).',
                            ])
                            ->helperText('Prénom affiché publiquement avec le témoignage, ex : "Marie".'),

                        TextInput::make('lastName')
                            ->label('Nom')
                            ->required()
                            ->maxLength(100)
                            ->regex('/^[A-Za-zÀ-ÿ\'\-\s]+$/')
                            ->validationMessages([
                                'regex' => 'Le nom ne doit contenir que des lettres, espaces, apostrophes ou tirets (pas de chiffres ni de caractères spéciaux).',
                            ])
                            ->helperText('Nom de famille affiché publiquement, ex : "Dupont". Pensez à respecter le RGPD si la personne n\'a pas donné son accord pour la diffusion de son nom complet.'),

                        TextInput::make('job')
                            ->label('Profession')
                            ->maxLength(150)
                            ->helperText('Métier ou titre affiché sous le nom, ex : "Professeure de yoga". Laisser vide si non renseigné.'),
                    ]),

                Section::make('Photo')
                    ->description('Photo de la personne (optionnelle)')
                    ->columns(1)
                    ->schema([
                        FileUpload::make('testimony_photo_url')
                            ->label('Photo')
                            ->image()
                            ->imageEditor()
                            ->avatar()
                            ->maxSize(2048)
                            ->directory('temoignages')
                            ->helperText('Format JPG, PNG ou WEBP. Taille maximale 2 Mo. L\'image sera recadrée automatiquement en cercle.'),
                    ]),

                Section::make('Témoignage')
                    ->description('Note et contenu du témoignage')
                    ->columns(1)
                    ->schema([
                        Select::make('rating')
                            ->label('Note')
                            ->required()
                            ->options([
                                1 => '★☆☆☆☆ (1/5)',
                                2 => '★★☆☆☆ (2/5)',
                                3 => '★★★☆☆ (3/5)',
                                4 => '★★★★☆ (4/5)',
                                5 => '★★★★★ (5/5)',
                            ])
                            ->native(false)
                            ->helperText('Note attribuée par le client, de 1 à 5 étoiles.'),

                        Textarea::make('description')
                            ->label('Texte du témoignage')
                            ->required()
                            ->maxLength(1000)
                            ->rows(5)
                            ->helperText('Le contenu du témoignage tel qu\'il sera affiché sur le site. 1000 caractères maximum.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('testimony_photo_url')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(url('/images/avatar-placeholder.png')),

                TextColumn::make('firstName')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('lastName')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('job')
                    ->label('Profession')
                    ->searchable()
                    ->toggleable()
                    ->placeholder('— non renseigné —')
                    ->color('gray'),

                TextColumn::make('rating')
                    ->label('Note')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => str_repeat('★', $state) . str_repeat('☆', 5 - $state))
                    ->color(fn (int $state): string => match (true) {
                        $state >= 5 => 'success',
                        $state >= 4 => 'info',
                        $state >= 3 => 'warning',
                        default     => 'danger',
                    })
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Témoignage')
                    ->limit(60)
                    ->wrap()
                    ->tooltip(fn (TextColumn $column): ?string => $column->getState()),

                TextColumn::make('created_at')
                    ->label('Ajouté le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau témoignage')
                    ->slideOver()
                    ->modalWidth('2xl'),
            ])
            ->recordActions([
                EditAction::make()
                    ->slideOver()
                    ->modalWidth('2xl')
                    ->modalHeading('Modifier le témoignage')
                    ->modalDescription('Êtes-vous sûr de vouloir mettre à jour ce témoignage ? Il est visible publiquement sur le site.')
                    ->modalSubmitActionLabel('Oui, confirmer la mise à jour'),
                DeleteAction::make()
                    ->modalHeading('Supprimer le témoignage')
                    ->modalDescription('Êtes-vous sûr de vouloir supprimer ce témoignage ? Cette action est irréversible.')
                    ->modalSubmitActionLabel('Oui, supprimer'),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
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
            'index' => ListTestimonies::route('/'),
        ];
    }
}
