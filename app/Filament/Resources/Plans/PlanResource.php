<?php

namespace App\Filament\Resources\Plans;

use App\Filament\Resources\Plans\Pages\ListPlans;
use App\Models\Plan;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Abonnements';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Formules';

    protected static ?string $modelLabel = 'formule';

    protected static ?string $pluralModelLabel = 'formules';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informations générales')
                    ->description('Nom et identifiant de la formule')
                    ->columns(1)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom de la formule')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, callable $set) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->helperText('Le nom affiché aux clients, ex : "Abonnement Premium".'),

                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->validationMessages([
                                'regex' => 'Le slug ne doit contenir que des lettres minuscules, des chiffres et des tirets (ex : abonnement-premium).',
                            ])
                            ->helperText('Identifiant unique utilisé dans l\'URL. Lettres minuscules, chiffres et tirets uniquement, sans espaces.'),

                        TextInput::make('Abbreviation')
                            ->label('Abréviation')
                            ->required()
                            ->maxLength(10)
                            ->regex('/^[A-Z0-9]{2,10}$/')
                            ->validationMessages([
                                'regex' => 'L\'abréviation doit contenir entre 2 et 10 caractères, en majuscules et/ou chiffres uniquement (ex : PREM, VIP2).',
                            ])
                            ->helperText('Code court affiché dans les tableaux et badges, ex : "PREM", "BASIC". Majuscules uniquement.'),

                        TextInput::make('price')
                            ->label('Prix')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix('€')
                            ->helperText('Montant en euros, avec deux décimales maximum (ex : 29.99).'),
                    ]),

                Section::make('Intégration Stripe')
                    ->description('Identifiants liés à Stripe pour la facturation automatique')
                    ->columns(1)
                    ->schema([
                        TextInput::make('stripe_name')
                            ->label('Nom du produit Stripe')
                            ->maxLength(255)
                            ->helperText('Le nom exact du produit tel qu\'il apparaît dans le tableau de bord Stripe.'),

                        TextInput::make('stripe_id')
                            ->label('ID Stripe (Price ID)')
                            ->maxLength(255)
                            ->regex('/^(price_|prod_)[A-Za-z0-9]+$/')
                            ->validationMessages([
                                'regex' => 'L\'ID Stripe doit commencer par "price_" ou "prod_" suivi de caractères alphanumériques (ex : price_1Hh1XYZ...).',
                            ])
                            ->helperText('Doit correspondre exactement au Price ID Stripe utilisé par les abonnements de ce plan (dashboard Stripe → Produits → Tarifs). C\'est ce qui relie les abonnés à cette formule.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('Abbreviation')
                    ->label('Abréviation')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        str_contains(strtoupper($state), 'VIP')   => 'warning',
                        str_contains(strtoupper($state), 'PREM')  => 'success',
                        str_contains(strtoupper($state), 'BASIC') => 'gray',
                        default                                  => 'info',
                    })
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Prix')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2, ',', ' ') . ' €')
                    ->sortable()
                    ->alignEnd()
                    ->weight('semibold')
                    ->color('success'),

                TextColumn::make('subscriptions_count')
                    ->label('Abonnés actifs')
                    ->counts(['subscriptions' => fn ($query) => $query->where('stripe_status', 'active')])
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0  => 'gray',
                        $state < 10   => 'info',
                        $state < 50   => 'success',
                        default       => 'warning',
                    })
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->fontFamily('mono')
                    ->color('gray'),

                TextColumn::make('stripe_name')
                    ->label('Produit Stripe')
                    ->searchable()
                    ->toggleable()
                    ->placeholder('— non défini —'),

                TextColumn::make('stripe_id')
                    ->label('ID Stripe')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->fontFamily('mono')
                    ->copyable()
                    ->copyMessage('ID copié !')
                    ->placeholder('— non défini —'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('price', 'asc')
            ->headerActions([
                CreateAction::make()
                    ->label('Nouvelle formule')
                    ->slideOver()
                    ->modalWidth('2xl'),
            ])
            ->recordActions([
                EditAction::make()
                    ->slideOver()
                    ->modalWidth('2xl')
                    ->modalHeading('Modifier la formule')
                    ->modalDescription('Êtes-vous sûr de vouloir mettre à jour cette formule ? Les abonnés actuellement liés à cette formule seront impactés par ce changement.')
                    ->modalSubmitActionLabel('Oui, confirmer la mise à jour'),
                DeleteAction::make()
                    ->modalHeading('Supprimer la formule')
                    ->modalDescription('Êtes-vous sûr de vouloir supprimer cette formule ? Cette action est irréversible.')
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
            'index' => ListPlans::route('/'),
        ];
    }
}
