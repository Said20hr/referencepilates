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
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use UnitEnum;

/** Inbox for messages from members (support) and visitors (contact form). */
class MemberMessageResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Clients';

    protected static ?string $navigationLabel = 'Messages reçus';

    protected static ?string $modelLabel = 'message';

    protected static ?string $pluralModelLabel = 'messages reçus';

    protected static ?string $slug = 'member-messages';

    public static function getNavigationBadge(): ?string
    {
        $count = Appointment::unanswered()->count();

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
            ->recordAction('answer')
            ->columns([
                TextColumn::make('created_at')->label('Reçu')->since()->sortable()
                    ->description(fn (Appointment $r) => $r->created_at?->timezone('Europe/Paris')->format('d/m/Y H:i')),
                TextColumn::make('sender')
                    ->label('Expéditeur')
                    ->state(fn (Appointment $r) => $r->senderName())
                    ->description(fn (Appointment $r) => $r->senderEmail() ?: 'email inconnu')
                    ->weight('semibold')
                    ->searchable(query: fn (Builder $query, string $search) => $query->where(fn (Builder $q) => $q
                        ->where('firstName', 'like', "%{$search}%")
                        ->orWhere('lastName', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))),
                TextColumn::make('origin')
                    ->label('Origine')
                    ->badge()
                    ->state(fn (Appointment $r) => $r->user_id ? 'Membre' : 'Visiteur')
                    ->color(fn (string $state) => $state === 'Membre' ? 'info' : 'gray')
                    ->description(fn (Appointment $r) => $r->sourceLabel()),
                TextColumn::make('subject')->label('Sujet')->limit(50)->searchable()->placeholder('—'),
                TextColumn::make('question')->label('Message')->limit(80)->wrap()->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->state(fn (Appointment $r) => match (true) {
                        $r->answer && $r->answer_email_error => 'Répondu · email non envoyé',
                        (bool) $r->answer => 'Répondu',
                        (bool) $r->read_at => 'Lu',
                        default => 'Nouveau',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Répondu' => 'success',
                        'Répondu · email non envoyé' => 'danger',
                        'Lu' => 'info',
                        default => 'warning',
                    })
                    ->description(fn (Appointment $r) => $r->answer
                        ? trim(($r->answeredBy ? 'par '.$r->answeredBy->name : '').($r->answer_emailed_at ? ' · email envoyé le '.$r->answer_emailed_at->timezone('Europe/Paris')->format('d/m H:i') : ''), ' ·')
                        : null),
            ])
            ->filters([
                SelectFilter::make('state')
                    ->label('Statut')
                    ->default('waiting')
                    ->options([
                        'waiting'  => 'En attente de réponse',
                        'unread'   => 'Non lus',
                        'answered' => 'Répondu',
                        'failed'   => 'Email de réponse non envoyé',
                    ])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'waiting'  => $query->whereNull('answer'),
                        'unread'   => $query->whereNull('answer')->whereNull('read_at'),
                        'answered' => $query->whereNotNull('answer'),
                        'failed'   => $query->whereNotNull('answer')->whereNotNull('answer_email_error'),
                        default    => $query,
                    }),
                SelectFilter::make('origin')
                    ->label('Origine')
                    ->options(['member' => 'Membres', 'visitor' => 'Visiteurs (formulaire de contact)'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'member'  => $query->whereNotNull('user_id'),
                        'visitor' => $query->whereNull('user_id'),
                        default   => $query,
                    }),
            ])
            ->recordActions([
                Action::make('answer')
                    ->label(fn (Appointment $r) => $r->answer ? 'Voir / modifier la réponse' : 'Répondre')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->color(fn (Appointment $r) => $r->answer ? 'gray' : 'primary')
                    ->slideOver()
                    ->modalWidth('2xl')
                    ->modalHeading(fn (Appointment $r) => 'Message de '.$r->senderName())
                    ->modalDescription(fn (Appointment $r) => $r->senderEmail())
                    ->fillForm(function (Appointment $r) {
                        // Opening the message marks it as read.
                        if (! $r->read_at) {
                            $r->forceFill(['read_at' => now(), 'read' => 1])->saveQuietly();
                        }

                        return ['answer' => $r->answer];
                    })
                    ->schema(fn (Appointment $r) => [
                        View::make('filament.messages.details')->viewData(['message' => $r]),
                        Textarea::make('answer')
                            ->label('Votre réponse')
                            ->required()
                            ->rows(8)
                            ->maxLength(5000)
                            ->helperText($r->senderEmail()
                                ? 'Envoyée par email à '.$r->senderEmail().($r->user_id ? ', et visible dans son espace (Support & Contact).' : ', avec son message d’origine.')
                                : 'Aucune adresse email : la réponse sera seulement enregistrée.'),
                    ])
                    ->modalSubmitActionLabel(fn (Appointment $r) => $r->answer ? 'Enregistrer et renvoyer' : 'Envoyer la réponse')
                    ->action(function (Appointment $record, array $data) {
                        // Save first: the reply is kept and the message is marked
                        // read and answered even if the email cannot be sent.
                        $record->forceFill([
                            'answer'      => $data['answer'],
                            'answered_at' => now(),
                            'answered_by' => auth()->id(),
                            'read_at'     => $record->read_at ?? now(),
                            'read'        => 1,
                        ])->save();

                        static::sendAnswer($record->fresh(['user', 'answeredBy']));
                    }),
                Action::make('resend')
                    ->label('Renvoyer l’email')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('danger')
                    ->visible(fn (Appointment $r) => $r->answer && $r->answer_email_error)
                    ->requiresConfirmation()
                    ->modalDescription(fn (Appointment $r) => 'Dernière erreur : '.$r->answer_email_error)
                    ->action(fn (Appointment $record) => static::sendAnswer($record->fresh(['user', 'answeredBy']), inApp: false)),
            ]);
    }

    /** Emails the reply (and notifies the member in their space), recording the result. */
    public static function sendAnswer(Appointment $record, bool $inApp = true): void
    {
        $member = $record->user;
        $email = $record->senderEmail();

        if ($member && $inApp) {
            try {
                $member->notifyNow(new MessageAnswered($record, ['database']));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (! $email) {
            $record->forceFill(['answer_email_error' => 'Aucune adresse email', 'answer_emailed_at' => null])->saveQuietly();
            Notification::make()->title('Réponse enregistrée, sans email')
                ->body('Ce message n’a pas d’adresse email.')->warning()->send();

            return;
        }

        try {
            $mail = new MessageAnswered($record, ['mail']);
            $member
                ? $member->notifyNow($mail)
                : NotificationFacade::route('mail', $email)->notifyNow($mail);
        } catch (\Throwable $e) {
            report($e);
            $record->forceFill([
                'answer_emailed_at'  => null,
                'answer_email_error' => \Illuminate\Support\Str::limit($e->getMessage(), 480),
            ])->saveQuietly();

            Notification::make()->title('Réponse enregistrée, mais l’email n’est pas parti')
                ->body(($member ? 'Le membre la voit dans son espace. ' : '').'Erreur d’envoi : '.\Illuminate\Support\Str::limit($e->getMessage(), 160).' Vérifiez les réglages MAIL_ du serveur puis cliquez sur « Renvoyer l’email ».')
                ->danger()->persistent()->send();

            return;
        }

        $record->forceFill(['answer_emailed_at' => now(), 'answer_email_error' => null])->saveQuietly();

        Notification::make()->title('Réponse envoyée à '.$email)->success()->send();
    }

    public static function getPages(): array
    {
        return ['index' => ListMemberMessages::route('/')];
    }
}
