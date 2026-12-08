<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\PlannedSession;
use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** "Mon programme": planned sessions plus the member's watch history. */
class Calendar extends Controller
{
    public const REMINDER_CHOICES = [0 => 'Pas de rappel', 15 => '15 min avant', 30 => '30 min avant', 60 => '1 h avant', 120 => '2 h avant'];

    public function index(Request $request)
    {
        $user = $request->user();

        $videos = Video::where('available', 1)
            ->with('category:id,name')
            ->orderBy('title')
            ->get(['id', 'title', 'image', 'duration', 'category_id', 'vimeo_link'])
            ->map(fn (Video $v) => [
                'id'       => $v->id,
                'title'    => $v->title,
                'duration' => $v->duration,
                'category' => $v->category?->name,
                'image'    => $v->image ? asset('storage/'.$v->image) : null,
            ]);

        $planned = PlannedSession::where('user_id', $user->id)
            ->with('video:id,title,image,duration,vimeo_link')
            ->get();

        $history = UserVideo::where('user_id', $user->id)
            ->where(fn ($q) => $q->where('seen', 1)->orWhere('completed', 1))
            ->whereNotNull('date')
            ->with('video:id,title,image,vimeo_link')
            ->get();

        $events = $planned->map(fn (PlannedSession $p) => [
            'id'        => 'p'.$p->id,
            'sessionId' => $p->id,
            'title'     => $p->video?->title ?? 'Vidéo',
            'start'     => $p->scheduled_on->format('Y-m-d').($p->scheduled_at ? 'T'.substr($p->scheduled_at, 0, 5) : ''),
            'allDay'    => ! $p->scheduled_at,
            'kind'      => $p->completed_at ? 'done' : ($p->scheduled_on->format('Y-m-d') < PlannedSession::localNow()->format('Y-m-d') ? 'missed' : 'planned'),
            'time'      => $p->scheduled_at ? substr($p->scheduled_at, 0, 5) : null,
            'reminder'  => $p->reminder_minutes,
            'image'     => $p->video?->image ? asset('storage/'.$p->video->image) : null,
            'url'       => $p->video ? route('dashboard.courses.show', $p->video->vimeo_link) : null,
            'editable'  => ! $p->completed_at,
        ])->concat($history->map(fn (UserVideo $h) => [
            'id'       => 'h'.$h->id,
            'title'    => $h->video?->title ?? $h->video_name,
            'start'    => $h->date,
            'allDay'   => true,
            'kind'     => 'history',
            'image'    => $h->video?->image ? asset('storage/'.$h->video->image) : null,
            'url'      => $h->video ? route('dashboard.courses.show', $h->video->vimeo_link) : null,
            'editable' => false,
        ]))->values();

        $monthStart = now()->startOfMonth();
        $stats = [
            'planned'  => $planned->filter(fn ($p) => $p->scheduled_on->gte($monthStart) && $p->scheduled_on->lte(now()->endOfMonth()))->count(),
            'done'     => $planned->filter(fn ($p) => $p->completed_at && $p->scheduled_on->gte($monthStart))->count()
                + $history->filter(fn ($h) => $h->date && $h->date >= $monthStart->toDateString())->count(),
            'upcoming' => $planned->filter(fn ($p) => ! $p->completed_at && $p->scheduled_on->format('Y-m-d') >= PlannedSession::localNow()->format('Y-m-d'))->count(),
            'streak'   => $this->weekStreak($user->id),
        ];

        $localToday = PlannedSession::localNow()->format('Y-m-d');
        $today = $planned->filter(fn ($p) => $p->isToday())->sortBy('scheduled_at')->values();
        $next  = $planned->filter(fn ($p) => ! $p->completed_at && $p->scheduled_on->format('Y-m-d') > $localToday)->sortBy(fn ($p) => $p->scheduled_on->format('Y-m-d').$p->scheduled_at)->take(4)->values();

        return view('client.calendar', [
            'videos'          => $videos,
            'events'          => $events,
            'stats'           => $stats,
            'today'           => $today,
            'next'            => $next,
            'reminderChoices' => self::REMINDER_CHOICES,
            'defaultReminder' => (int) $user->preference('reminder_minutes', config('planner.default_reminder')),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'video'    => ['required', 'exists:videos,id'],
            'date'     => ['required', 'date', 'after_or_equal:'.PlannedSession::localNow()->subDay()->toDateString()],
            'time'     => ['nullable', 'date_format:H:i'],
            'reminder' => ['nullable', 'in:'.implode(',', array_keys(self::REMINDER_CHOICES))],
        ]);

        $reminder = (int) ($data['reminder'] ?? config('planner.default_reminder'));
        $request->user()->setPreference('reminder_minutes', $reminder);

        $session = PlannedSession::create([
            'user_id'          => $request->user()->id,
            'video_id'         => $data['video'],
            'scheduled_on'     => $data['date'],
            'scheduled_at'     => $data['time'] ?? null,
            'reminder_minutes' => $reminder ?: null,
        ]);

        // Planned for today after the morning email already went out: no morning email.
        if ($session->isToday() && PlannedSession::localNow()->format('H:i') >= config('planner.morning_at')) {
            $session->update(['morning_sent_at' => now()]);
        }

        return $request->expectsJson()
            ? response()->json(['id' => $session->id])
            : redirect()->route('dashboard.calendar')->with('success', 'Séance ajoutée à votre programme.');
    }

    /** Drag & drop (date) or edit (time, reminder). */
    public function update(Request $request, $id): JsonResponse
    {
        $data = $request->validate([
            'date'     => ['sometimes', 'date'],
            'time'     => ['sometimes', 'nullable', 'date_format:H:i'],
            'reminder' => ['sometimes', 'nullable', 'in:'.implode(',', array_keys(self::REMINDER_CHOICES))],
        ]);

        $session = PlannedSession::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        $changes = [];
        if (array_key_exists('date', $data)) {
            $changes['scheduled_on'] = $data['date'];
        }
        if (array_key_exists('time', $data)) {
            $changes['scheduled_at'] = $data['time'];
        }
        if (array_key_exists('reminder', $data)) {
            $changes['reminder_minutes'] = ((int) $data['reminder']) ?: null;
        }

        // A moved session gets its emails again on its new day.
        $changes['morning_sent_at']  = null;
        $changes['reminder_sent_at'] = null;
        $session->update($changes);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, $id)
    {
        PlannedSession::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail()->delete();

        return $request->expectsJson()
            ? response()->json(['success' => true])
            : redirect()->route('dashboard.calendar')->with('success', 'Séance retirée du programme.');
    }

    /** Consecutive weeks (up to now) with at least one finished video. */
    private function weekStreak(int $userId): int
    {
        $dates = UserVideo::where('user_id', $userId)
            ->where(fn ($q) => $q->where('seen', 1)->orWhere('completed', 1))
            ->where('date', '>=', now()->subWeeks(52)->toDateString())
            ->pluck('date')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->startOfWeek()->format('Y-m-d'))
            ->unique()->flip();

        $streak = 0;
        $week = now()->startOfWeek();
        if (! $dates->has($week->format('Y-m-d'))) {
            $week->subWeek(); // the current week isn't over yet
        }
        while ($dates->has($week->format('Y-m-d'))) {
            $streak++;
            $week->subWeek();
        }

        return $streak;
    }
}
