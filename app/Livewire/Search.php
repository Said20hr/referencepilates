<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Video;
use App\Models\Plan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Search extends Component
{
    public $query;
    public $videos;
    public bool $hasAccess = false;

    public function mount()
    {
        $this->checkAccess();
        $this->resetData();
    }

    public function resetData()
    {
        $this->query  = '';
        $this->videos = null;
    }

    protected function checkAccess(): void
    {
        $user = Auth::user();

        if (! $user) {
            $this->hasAccess = false;
            return;
        }

        $isAdmin = $user->role_id === 1;

        $hasVip = $user->vip > 0
            && $user->vip > Carbon::parse($user->created_at)->diffInDays(now());

        $plan = Plan::first();
        $isSubscribed = $plan && \Illuminate\Support\Facades\Blade::check('StripeSubscribe', $plan);

        $this->hasAccess = $isAdmin || $hasVip || $isSubscribed;
    }

    public function updatedQuery()
    {
        if (! $this->hasAccess) {
            $this->videos = null;
            return;
        }

        $term = trim((string) $this->query);
        if (mb_strlen($term) < 2) {
            $this->videos = collect();

            return;
        }
        $like = '%'.addcslashes($term, '%_\\').'%';

        // Title matches first, then category, then the text of the video; newest order kept inside each group.
        $this->videos = Video::where('available', 1)
            ->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('slug', 'like', '%'.\Illuminate\Support\Str::slug($this->query).'%')
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', $like));
            })
            ->orderByRaw('CASE WHEN title LIKE ? THEN 0 WHEN title LIKE ? THEN 1 ELSE 2 END', [addcslashes($term, '%_\\').'%', $like])
            ->orderBy('order')
            ->orderBy('title')
            ->limit(30)
            ->get();
    }

    public function render()
    {
        return view('livewire.search');
    }
}
