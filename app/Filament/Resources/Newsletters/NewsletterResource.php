<?php

namespace App\Filament\Resources\Newsletters;

use App\Filament\Resources\Newsletters\Pages\ListNewsletters;
use App\Models\Newsletter;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Newsletter sign-ups from the site footer, with a CSV export. */
class NewsletterResource extends Resource
{
    protected static ?string $model = Newsletter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Clients';

    protected static ?string $navigationLabel = 'Newsletter';

    protected static ?string $modelLabel = 'abonné';

    protected static ?string $pluralModelLabel = 'abonnés newsletter';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Newsletter::count();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->label('Email')->searchable()->copyable()->weight('semibold'),
                TextColumn::make('member')->label('Membre')
                    ->state(fn (Newsletter $r) => \App\Models\User::where('email', $r->email)->exists() ? 'Oui' : 'Non')
                    ->badge()->color(fn ($state) => $state === 'Oui' ? 'success' : 'gray'),
                TextColumn::make('created_at')->label('Inscrit le')->dateTime('d/m/Y')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Action::make('export')->label('Exporter en CSV')->icon(Heroicon::OutlinedArrowDownTray)
                    ->action(fn () => response()->streamDownload(function () {
                        $out = fopen('php://output', 'w');
                        fwrite($out, "\xEF\xBB\xBF");
                        fputcsv($out, ['email', 'inscrit_le'], ';');
                        Newsletter::orderBy('created_at')->each(fn ($n) => fputcsv($out, [$n->email, optional($n->created_at)->format('Y-m-d')], ';'));
                        fclose($out);
                    }, 'newsletter-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8'])),
            ])
            ->recordActions([
                DeleteAction::make()->label('Désinscrire')->modalHeading('Désinscrire cet email ?')
                    ->modalDescription('Il ne recevra plus la newsletter.'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListNewsletters::route('/')];
    }
}
