<?php

namespace App\Filament\Concerns;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Carbon;

/** "Offrir l'accès" / "Retirer l'accès" actions for members (AccessGrant rows). */
trait GrantsAccess
{
    public static function grantAccessAction(): Action
    {
        return Action::make('grantAccess')
            ->label("Offrir l'accès")
            ->icon('heroicon-o-gift')
            ->color('success')
            ->modalHeading(fn (User $record) => "Offrir l'accès à {$record->name}")
            ->modalDescription("Le membre accède à toutes les vidéos sans carte bancaire jusqu'à la date de fin. L'accès s'arrête tout seul et des rappels lui sont envoyés avant la fin.")
            ->modalSubmitActionLabel("Offrir l'accès")
            ->schema([
                Select::make('length')
                    ->label('Durée')
                    ->required()
                    ->default('1m')
                    ->native(false)
                    ->options([
                        '1w'      => '1 semaine',
                        '1m'      => '1 mois',
                        '3m'      => '3 mois',
                        '6m'      => '6 mois',
                        '12m'     => '1 an',
                        'date'    => "Jusqu'à une date…",
                        'forever' => "Jusqu'à ce que je le retire",
                    ])
                    ->live(),
                DatePicker::make('until')
                    ->label('Date de fin')
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->minDate(now()->addDay())
                    ->visible(fn (Get $get) => $get('length') === 'date')
                    ->required(fn (Get $get) => $get('length') === 'date'),
                TextInput::make('reason')
                    ->label('Raison (visible uniquement par les admins)')
                    ->placeholder('Partenaire, ambassadrice, geste commercial…')
                    ->maxLength(255),
            ])
            ->action(function (User $record, array $data) {
                $ends = match ($data['length']) {
                    'forever' => null,
                    'date'    => Carbon::parse($data['until'])->endOfDay(),
                    '1w'      => now()->addWeek(),
                    default   => now()->addMonthsNoOverflow((int) $data['length']),
                };

                $record->accessGrants()->create([
                    'starts_at'  => now(),
                    'ends_at'    => $ends,
                    'reason'     => $data['reason'] ?? null,
                    'granted_by' => auth()->id(),
                ]);

                Notification::make()->success()
                    ->title('Accès offert')
                    ->body($ends ? "Jusqu'au ".$ends->format('d/m/Y').'.' : "Jusqu'à ce que vous le retiriez.")
                    ->send();
            });
    }

    public static function revokeAccessAction(): Action
    {
        return Action::make('revokeAccess')
            ->label("Retirer l'accès offert")
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (User $record) => $record->accessGrants()->active()->exists())
            ->requiresConfirmation()
            ->modalDescription(fn (User $record) => $record->hasPaidSubscription()
                ? "L'accès offert s'arrête maintenant. Le membre garde l'accès car il a aussi un abonnement payant."
                : "L'accès offert s'arrête maintenant. Le membre ne verra plus les vidéos ; son compte et sa progression sont conservés.")
            ->action(function (User $record) {
                $record->accessGrants()->active()->update(['revoked_at' => now()]);
                Notification::make()->success()->title('Accès offert retiré')->send();
            });
    }
}
