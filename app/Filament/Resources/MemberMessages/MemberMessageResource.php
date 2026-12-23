<?php

namespace App\Filament\Resources\MemberMessages;

use App\Filament\Resources\MemberMessages\Pages\ListMemberMessages;
use App\Models\Appointment;
use App\Notifications\MessageAnswered;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Text;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MemberMessageResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Clients';

    protected static ?string $navigationLabel = 'Questions des membres';

    protected static ?string $modelLabel = 'question';

    protected static ?string $pluralModelLabel = 'questions des membres';

    protected static ?string $slug = 'member-messages';

    public static function getNavigationBadge(): ?string
    {
        $count = Appointment::unanswered()->whereNotNull('user_id')->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'answeredBy']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Reçue')->since()->sortable()
                    ->description(fn (Appointment $r) => $r->created_at?->format('d/m/Y H:i')),
                TextColumn::make('user.name')
                    ->label('Membre')
                    ->description(fn (Appointment $r) => $r->user?->email ?? $r->email)
                    ->searchable(['name', 'email'])
                    ->weight('semibold')
                    ->placeholder('Visiteur'),
                TextColumn::make('subject')->label('Sujet')->limit(50)->searchable(),
                TextColumn::make('question')->label('Question')->limit(80)->wrap()->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->state(fn (Appointment $r) => $r->answer ? 'Répondu' : ($r->read_at ? 'Lu' : 'Nouveau'))
                    ->color(fn (string $state) => match ($state) { 'Répondu' => 'success', 'Lu' => 'info', default => 'warning' })
                    ->description(fn (Appointment $r) => $r->answeredBy ? 'par '.$r->answeredBy->name : null),
            ])
            ->filters([
                SelectFilter::make('state')
                    ->label('Statut')
                    ->default('waiting')
                    ->options(['waiting' => 'En attente de réponse', 'unread' => 'Non lus', 'answered' => 'Répondu'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'waiting'  => $query->whereNull('answer'),
                        'unread'   => $query->whereNull('answer')->whereNull('read_at'),
                        'answered' => $query->whereNotNull('answer'),
                        default    => $query,
                    }),
            ])
            ->recordActions([
                Action::make('answer')
                    ->label(fn (Appointment $r) => $r->answer ? 'Modifier la réponse' : 'Répondre')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->color(fn (Appointment $r) => $r->answer ? 'gray' : 'primary')
                    ->slideOver()
                    ->modalHeading(fn (Appointment $r) => 'Réponse à '.($r->user?->name ?? 'ce membre'))
                    ->fillForm(function (Appointment $r) {
                        // Opening the message marks it as read.
                        if (! $r->read_at) {
                            $r->forceFill(['read_at' => now()])->saveQuietly();
                        }

                        return ['answer' => $r->answer];
                    })
                    ->schema(fn (Appointment $r) => [
                        Text::make('Sujet : '.$r->subject),
                        Text::make((string) $r->question),
                        Textarea::make('answer')
                            ->label('Votre réponse')
                            ->required()
                            ->rows(8)
                            ->maxLength(5000)
                            ->helperText('Le membre la reçoit par email et dans son espace (Support & Contact).'),
                    ])
                    ->modalSubmitActionLabel('Envoyer la réponse')
                    ->action(function (Appointment $record, array $data) {
                        // Save first: the reply is kept and the message is marked
                        // read and answered even if the email cannot be sent.
                        $record->forceFill([
                            'answer'      => $data['answer'],
                            'answered_at' => now(),
                            'answered_by' => auth()->id(),
                            'read_at'     => $record->read_at ?? now(),
                        ])->save();

                        $record = $record->fresh(['user', 'answeredBy']);
                        $recipient = $record->user;

                        if (! $recipient) {
                            Notification::make()->title('Réponse enregistrée')
                                ->body('Ce message n\'est lié à aucun compte membre : répondez-lui directement à '.($record->email ?: 'son adresse email').'.')
                                ->warning()->send();

                            return;
                        }

                        // In-app notification (Support & Contact + bell).
                        try {
                            $recipient->notifyNow(new MessageAnswered($record, ['database']));
                        } catch (\Throwable $e) {
                            report($e);
                        }

                        // Email, sent separately so a mail error never blocks the reply.
                        try {
                            $recipient->notifyNow(new MessageAnswered($record, ['mail']));
                        } catch (\Throwable $e) {
                            report($e);
                            Notification::make()->title('Réponse enregistrée, email non envoyé')
                                ->body('Le membre voit la réponse dans son espace, mais l\'email n\'a pas pu partir. Vérifiez les réglages d\'envoi d\'emails.')
                                ->warning()->persistent()->send();

                            return;
                        }

                        Notification::make()->title('Réponse envoyée au membre')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListMemberMessages::route('/')];
    }
}
