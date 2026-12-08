<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Concerns\GrantsAccess;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Filament\Resources\Users\UserResource;
use App\Models\AccessGrant;
use App\Models\AccountLogin;
use App\Models\Appointment;
use App\Models\PlannedSession;
use App\Models\UserVideo;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\DB;

/** « Fiche client » : everything about one member on one page. */
class ViewUser extends Page
{
    use GrantsAccess;
    use InteractsWithRecord;

    protected static string $resource = UserResource::class;

    protected string $view = 'filament.users.view-user';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return 'Fiche client';
    }

    protected function getHeaderActions(): array
    {
        return [
            self::grantAccessAction()->record($this->record),
            self::revokeAccessAction()->record($this->record),
            EditAction::make()->label('Modifier')->record($this->record)->url(UserResource::getUrl('edit', ['record' => $this->record])),
        ];
    }

    public function getViewData(): array
    {
        $user = $this->record->load(['subscriptions', 'accessGrants' => fn ($q) => $q->active()]);
        $id = $user->id;

        $watches = UserVideo::with('video:id,title,duration,category_id,vimeo_link')->where('user_id', $id);
        $seen = (clone $watches)->where(fn ($q) => $q->where('seen', 1)->orWhere('completed', 1))->count();
        $inProgress = (clone $watches)->where('seen', 0)->where('completed', 0)->where('progress', '>', 0)->count();
        $recent = (clone $watches)->orderByDesc(DB::raw('coalesce(last_watched_at, updated_at)'))->limit(8)->get();

        $topCategories = DB::table('user_video')
            ->join('videos', 'videos.id', '=', 'user_video.video_id')
            ->join('categories', 'categories.id', '=', 'videos.category_id')
            ->where('user_video.user_id', $id)
            ->groupBy('categories.name')
            ->selectRaw('categories.name, count(*) as total')
            ->orderByDesc('total')->limit(3)->pluck('total', 'name');

        $activeDays = DB::table('user_video')->where('user_id', $id)
            ->where('updated_at', '>=', now()->subDays(30))
            ->selectRaw('count(distinct date(updated_at)) as d')->value('d');

        $planned = PlannedSession::with('video:id,title')->where('user_id', $id)
            ->orderByDesc('scheduled_on')->orderByDesc('scheduled_at')->limit(10)->get();

        $logins = AccountLogin::where('user_id', $id)->latest('created_at')->limit(6)->get();
        $lastSession = DB::table('sessions')->where('user_id', $id)->max('last_activity');

        return [
            'user' => $user,
            'access' => UsersTable::access($user),
            'photo' => UsersTable::photoUrl($user),
            'history' => $user->subscriptions->sortByDesc('created_at'),
            'grants' => AccessGrant::where('user_id', $id)->latest('starts_at')->limit(5)->get(),
            'stats' => [
                'seen' => $seen,
                'progress' => $inProgress,
                'planned' => PlannedSession::where('user_id', $id)->count(),
                'plannedDone' => PlannedSession::where('user_id', $id)->whereNotNull('completed_at')->count(),
                'activeDays' => (int) $activeDays,
            ],
            'recent' => $recent,
            'topCategories' => $topCategories,
            'planned' => $planned,
            'logins' => $logins,
            'lastSeen' => collect([$logins->first()?->created_at, $lastSession ? \Illuminate\Support\Carbon::createFromTimestamp($lastSession) : null])->filter()->max(),
            'questions' => Appointment::where('user_id', $id)->latest()->limit(5)->get(),
        ];
    }
}
