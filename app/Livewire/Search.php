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

        $this->videos = Video::where('available', 1)
            ->where(function ($q) {
                $q->where('title', 'like', '%' . $this->query . '%')
                    ->orWhere('slug', 'like', '%' . $this->query . '%')
                    ->orWhereHas('category', function ($cat) {
                        $cat->where('name', 'like', '%' . $this->query . '%');
                    });
            })
            ->get();
    }

    public function render()
    {
        return view('livewire.search');
    }
}
