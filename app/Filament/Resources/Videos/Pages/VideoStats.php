<?php

namespace App\Filament\Resources\Videos\Pages;

use App\Filament\Resources\Videos\VideoResource;
use App\Models\UserVideo;
use Filament\Actions\Action;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/** Per-video analytics: reach, completion and who watched it. */
class VideoStats extends Page implements HasTable
{
    use InteractsWithRecord;
    use InteractsWithTable;

    protected static string $resource = VideoResource::class;

    protected string $view = 'filament.pages.video-stats';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return 'Statistiques : '.$this->record->title;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->label('Modifier la vidéo')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->url(VideoResource::getUrl('edit', ['record' => $this->record])),
            Action::make('watch')
                ->label('Voir côté membre')
                ->color('gray')
                ->icon(Heroicon::OutlinedPlay)
                ->url(route('dashboard.courses.show', $this->record->vimeo_link), shouldOpenInNewTab: true),
        ];
    }

    /** One row per member: their best row for this video. */
    protected function watchRows(): Builder
    {
        $latest = UserVideo::query()
            ->selectRaw('max(id) as id')
            ->where('video_id', $this->record->id)
            ->groupBy('user_id');

        return UserVideo::query()->whereIn('user_video.id', $latest);
    }

    public function getStats(): array
    {
        $rows = DB::table('user_video')
            ->where('video_id', $this->record->id)
            ->selectRaw('user_id, max(seen) as seen, max(completed) as completed, max(progress) as progress, max(coalesce(last_watched_at, created_at)) as last_at, min(created_at) as first_at')
            ->groupBy('user_id')
            ->get();

        $viewers   = $rows->count();
        $seen      = $rows->filter(fn ($r) => $r->seen || $r->completed)->count();
        $tracked   = $rows->filter(fn ($r) => $r->progress > 0);
        $inProgress = $tracked->filter(fn ($r) => ! $r->seen && ! $r->completed)->count();

        $last30 = $rows->filter(fn ($r) => $r->last_at && $r->last_at >= now()->subDays(30)->toDateTimeString())->count();

        // Members who opened the video per week, last 12 weeks.
        $weeks = collect(range(11, 0))->mapWithKeys(fn ($w) => [now()->startOfWeek()->subWeeks($w)->format('Y-m-d') => 0])->all();
        foreach ($rows as $r) {
            if (! $r->first_at) {
                continue;
            }
            $week = \Carbon\Carbon::parse($r->first_at)->startOfWeek()->format('Y-m-d');
            if (array_key_exists($week, $weeks)) {
                $weeks[$week]++;
            }
        }

        return [
            'viewers'      => $viewers,
            'seen'         => $seen,
            'in_progress'  => $inProgress,
            'completion'   => $viewers ? round($seen / $viewers * 100) : 0,
            'avg_progress' => $tracked->count() ? round($tracked->avg('progress')) : null,
            'last30'       => $last30,
            'weeks'        => $weeks,
            'rank'         => DB::table('user_video')
                ->selectRaw('video_id, count(distinct user_id) as c')
                ->groupBy('video_id')
                ->havingRaw('count(distinct user_id) > ?', [$viewers])
                ->get()->count() + 1,
            'total_videos' => DB::table('videos')->count(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->watchRows()->with('user'))
            ->defaultSort('updated_at', 'desc')
            ->heading('Membres qui ont ouvert cette vidéo')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Membre')
                    ->description(fn (UserVideo $r) => $r->user?->email)
                    ->searchable(query: fn (Builder $query, string $search) => $query->whereHas('user', fn ($u) => $u
                        ->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
                    ->weight('semibold'),
                TextColumn::make('state')
                    ->label('Statut')
                    ->badge()
                    ->state(fn (UserVideo $r) => match ($r->state()) {
                        'seen'     => 'Vue',
                        'progress' => 'En cours',
                        default    => 'Ouverte',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Vue'      => 'success',
                        'En cours' => 'warning',
                        default    => 'gray',
                    }),
                TextColumn::make('progress')
                    ->label('Progression')
                    ->formatStateUsing(fn ($state, UserVideo $r) => $r->isSeen() ? '100 %' : ($state ? $state.' %' : '—'))
                    ->sortable(),
                TextColumn::make('created_at')->label('Première fois')->dateTime('d/m/Y')->sortable(),
                TextColumn::make('updated_at')->label('Dernière fois')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(['seen' => 'Vue', 'progress' => 'En cours', 'opened' => 'Ouverte seulement'])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'seen'     => $query->where(fn ($w) => $w->where('seen', 1)->orWhere('completed', 1)),
                        'progress' => $query->where('seen', 0)->where('completed', 0)->where('progress', '>', 0),
                        'opened'   => $query->where('seen', 0)->where('completed', 0)->where('progress', 0),
                        default    => $query,
                    }),
            ]);
    }
}
