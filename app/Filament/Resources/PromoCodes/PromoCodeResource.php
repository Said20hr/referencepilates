<?php

namespace App\Filament\Resources\PromoCodes;

use App\Filament\Resources\PromoCodes\Pages\ListPromoCodes;
use App\Models\Plan;
use App\Models\PromoCode;
use App\Services\StripePromoCodes;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use UnitEnum;

class PromoCodeResource extends Resource
{
    protected static ?string $model = PromoCode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Gestion des abonnements';

    protected static ?string $navigationLabel = 'Codes promo';

    protected static ?string $modelLabel = 'code promo';

    protected static ?string $pluralModelLabel = 'codes promo';

    public static function regularPrice(): float
    {
        return (float) (Plan::first()?->price ?? 0);
    }

    public static function form(Schema $schema): Schema
    {
        $regular = self::regularPrice();
        $eur = fn ($n) => number_format((float) $n, 2, ',', ' ').' €';

        return $schema->columns(1)->components([
            Section::make('Le code')->schema([
                TextInput::make('code')
                    ->label('Code à saisir par le membre')
                    ->required()
                    ->maxLength(30)
                    ->regex('/^[A-Za-z0-9_-]+$/')
                    ->unique(PromoCode::class, 'code')
                    ->placeholder('PRINTEMPS7')
                    ->extraInputAttributes(['style' => 'text-transform:uppercase'])
                    ->helperText('Lettres, chiffres, - et _ uniquement. Il sera mis en majuscules.'),
                TextInput::make('name')
                    ->label('Nom affiché au membre')
                    ->required()
                    ->maxLength(60)
                    ->placeholder('Offre de printemps'),
            ]),

            Section::make('La réduction')
                ->description('Prix normal actuel : '.$eur($regular).' / mois.')
                ->schema([
                    Radio::make('type')
                        ->label('Type de réduction')
                        ->required()
                        ->default(PromoCode::FIXED_PRICE)
                        ->options([
                            PromoCode::FIXED_PRICE => 'Un prix mensuel fixe (ex. 7 € / mois)',
                            PromoCode::PERCENT     => 'Un pourcentage de réduction (ex. −50 %)',
                        ])
                        ->live(),
                    TextInput::make('value')
                        ->label(fn (Get $get) => $get('type') === PromoCode::PERCENT ? 'Réduction (%)' : 'Prix mensuel pendant la promotion (€)')
                        ->required()
                        ->numeric()
                        ->minValue(fn (Get $get) => $get('type') === PromoCode::PERCENT ? 1 : 0)
                        ->maxValue(fn (Get $get) => $get('type') === PromoCode::PERCENT ? 100 : max($regular - 0.01, 0))
                        ->step(0.01)
                        ->suffix(fn (Get $get) => $get('type') === PromoCode::PERCENT ? '%' : '€ / mois')
                        ->live(debounce: 400),
                    Radio::make('duration')
                        ->label('Pendant combien de temps ?')
                        ->required()
                        ->default('repeating')
                        ->options([
                            'repeating' => 'Un nombre de mois, puis retour au prix normal',
                            'forever'   => 'Tant que le membre reste abonné',
                        ])
                        ->live(),
                    TextInput::make('duration_months')
                        ->label('Nombre de mois')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(36)
                        ->default(3)
                        ->suffix('mois')
                        ->visible(fn (Get $get) => $get('duration') === 'repeating')
                        ->required(fn (Get $get) => $get('duration') === 'repeating')
                        ->live(debounce: 400),
                    Text::make(function (Get $get) use ($regular, $eur) {
                        $value = (float) $get('value');
                        if ($value <= 0) {
                            return 'Renseignez la réduction pour voir le résultat.';
                        }
                        $price = $get('type') === PromoCode::PERCENT ? $regular * (1 - $value / 100) : $value;
                        $length = $get('duration') === 'forever' ? 'sans limite de durée' : 'pendant '.((int) $get('duration_months') ?: '…').' mois, puis '.$eur($regular).' / mois';

                        return 'Le membre paiera '.$eur($price).' / mois '.$length.'.';
                    }),
                ]),

            Section::make('Limites (facultatif)')->columns(2)->schema([
                TextInput::make('max_redemptions')
                    ->label("Nombre maximum d'utilisations")
                    ->numeric()
                    ->minValue(1)
                    ->placeholder('Illimité'),
                DatePicker::make('expires_at')
                    ->label("Valable jusqu'au")
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->minDate(now()->addDay())
                    ->placeholder('Sans date limite'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Code')->weight('bold')->copyable()->searchable(),
                TextColumn::make('name')->label('Nom')->description(fn (PromoCode $r) => $r->summary())->wrap(),
                TextColumn::make('times_redeemed')
                    ->label('Utilisations')
                    ->formatStateUsing(fn (PromoCode $r) => $r->times_redeemed.($r->max_redemptions ? ' / '.$r->max_redemptions : '')),
                TextColumn::make('expires_at')->label('Expire le')->date('d/m/Y')->placeholder('Jamais')->sortable(),
                IconColumn::make('active')->label('Actif')->boolean(),
                TextColumn::make('created_at')->label('Créé le')->date('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau code promo')
                    ->slideOver()
                    ->modalWidth('2xl')
                    ->modalDescription('Le code est créé automatiquement dans Stripe. Une fois créé, la réduction ne peut plus être modifiée : désactivez-le et créez-en un nouveau.')
                    ->using(function (array $data) {
                        $promo = PromoCode::create([
                            ...$data,
                            'duration_months' => $data['duration'] === 'repeating' ? $data['duration_months'] : null,
                            'expires_at'      => filled($data['expires_at'] ?? null) ? Carbon::parse($data['expires_at'])->endOfDay() : null,
                            'regular_price'   => (string) self::regularPrice(),
                            'created_by'      => auth()->id(),
                        ]);

                        try {
                            app(StripePromoCodes::class)->create($promo);
                        } catch (\Throwable $e) {
                            $promo->delete();
                            Log::error('[PromoCode] Stripe creation failed', ['message' => $e->getMessage()]);
                            Notification::make()->danger()->title('Stripe a refusé ce code')->body($e->getMessage())->persistent()->send();

                            throw new \Filament\Support\Exceptions\Halt();
                        }

                        return $promo;
                    })
                    ->successNotificationTitle('Code promo créé dans Stripe'),
            ])
            ->recordActions([
                Action::make('toggle')
                    ->label(fn (PromoCode $r) => $r->active ? 'Désactiver' : 'Réactiver')
                    ->icon(fn (PromoCode $r) => $r->active ? 'heroicon-o-pause-circle' : 'heroicon-o-play-circle')
                    ->color(fn (PromoCode $r) => $r->active ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->action(function (PromoCode $r) {
                        try {
                            app(StripePromoCodes::class)->setActive($r, ! $r->active);
                            Notification::make()->success()->title($r->active ? 'Code réactivé' : 'Code désactivé')->send();
                        } catch (\Throwable $e) {
                            Notification::make()->danger()->title('Stripe a refusé la modification')->body($e->getMessage())->send();
                        }
                    }),
                Action::make('refresh')
                    ->label('Actualiser')
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->action(function (PromoCode $r) {
                        try {
                            app(StripePromoCodes::class)->refreshUsage($r);
                        } catch (\Throwable $e) {
                            Notification::make()->danger()->title('Impossible de joindre Stripe')->body($e->getMessage())->send();
                        }
                    }),
            ]);
    }

    public static function canEdit($record): bool
    {
        return false; // Stripe coupons cannot be changed once created
    }

    public static function getPages(): array
    {
        return ['index' => ListPromoCodes::route('/')];
    }
}
