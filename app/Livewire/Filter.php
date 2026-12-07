<?php

namespace App\Livewire;

use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class Filter extends Component
{
    use WithPagination;

    public ?string $data            = null;
    public $category                = null;
    public $subCategory             = null;
    public $subSubCategory          = null;
    public $allTypesOfCategories    = [];

    public ?string $seenFilter      = null;
    public ?string $durationFilter  = null;
    public bool    $newOnly         = false;
    public string  $sort            = 'order';
    public bool    $filtersOpen     = true;

    public function mount()
    {
        // ── Pick up ?category= and ?subcategory= from the URL ──
        $categoryId    = request()->query('category');
        $subCategoryId = request()->query('subcategory');

        if ($categoryId) {
            $this->filterByCategory($categoryId);
        }

        if ($subCategoryId && $this->category) {
            $this->filterBySubCategory($subCategoryId);
        }
    }

    public function filterByCategory($category = null)
    {
        if ($category) {
            $categoryFather      = Category::findOrFail($category);
            $subCategories       = $categoryFather->children;
            $allSubSubCategories = [];

            foreach ($subCategories as $subCat) {
                $allSubSubCategories = array_merge($allSubSubCategories, $subCat->children->toArray());
            }

            $this->allTypesOfCategories = array_merge(
                [$categoryFather->toArray()],
                $subCategories->toArray(),
                $allSubSubCategories
            );

            $this->category = Category::find($category);
            $this->gotoPage(1);
            $this->reset('subCategory', 'subSubCategory');
        } else {
            $this->reset('allTypesOfCategories', 'category', 'subCategory', 'subSubCategory');
        }
    }

    public function filterBySubCategory($subCategory = null)
    {
        if ($subCategory) {
            $categoryFather = Category::findOrFail($subCategory);
            $subCategories  = $categoryFather->children;

            $this->allTypesOfCategories = array_merge(
                [$categoryFather->toArray()],
                $subCategories->toArray()
            );

            $this->subCategory = Category::find($subCategory);
            $this->gotoPage(1);
            $this->reset('subSubCategory');
        }
    }

    public function filterBySubSubCategory($subSubCategory = null)
    {
        if ($subSubCategory) {
            $categoryFather             = Category::findOrFail($subSubCategory);
            $this->allTypesOfCategories = [$categoryFather->toArray()];
            $this->subSubCategory       = Category::find($subSubCategory);
            $this->gotoPage(1);
        }
    }

    public function setSeenFilter(?string $value): void
    {
        $this->seenFilter = ($this->seenFilter === $value) ? null : $value;
        $this->gotoPage(1);
    }

    public function setDurationFilter(?string $value): void
    {
        $this->durationFilter = ($this->durationFilter === $value) ? null : $value;
        $this->gotoPage(1);
    }

    public function toggleNewOnly(): void
    {
        $this->newOnly = ! $this->newOnly;
        $this->gotoPage(1);
    }

    public function setSort(string $value): void
    {
        $this->sort = in_array($value, ['order', 'recent', 'popular', 'short'], true) ? $value : 'order';
        $this->gotoPage(1);
    }

    public function toggleFilters(): void
    {
        $this->filtersOpen = ! $this->filtersOpen;
    }

    public function resetAllFilters(): void
    {
        $this->reset('allTypesOfCategories', 'category', 'subCategory', 'subSubCategory',
            'seenFilter', 'durationFilter', 'newOnly', 'sort');
        $this->gotoPage(1);
    }

    public function paginationView()
    {
        return 'pagination-links';
    }

    public function loadCourse()
    {
        sleep(1);
        $this->data = 'loaded';
    }

    public function render()
    {
        $categories = Category::whereNull('parent_id')->orderBy('order')->get();
        $userId     = auth()->id();

        $query = Video::query()
            ->leftJoin('categories', 'videos.category_id', '=', 'categories.id')
            ->where('videos.available', 1)
            ->select('videos.*');

        if (! empty($this->allTypesOfCategories)) {
            $categoryIds = array_column($this->allTypesOfCategories, 'id');
            $query->whereIn('videos.category_id', $categoryIds);
        }

        $seen = fn ($q) => $q->where('user_video.user_id', $userId)
            ->where(fn ($w) => $w->where('user_video.seen', 1)->orWhere('user_video.completed', 1));
        $started = fn ($q) => $q->where('user_video.user_id', $userId)
            ->where('user_video.progress', '>', 0);

        if ($this->seenFilter === 'seen') {
            $query->whereHas('users', $seen);
        } elseif ($this->seenFilter === 'progress') {
            $query->whereHas('users', $started)->whereDoesntHave('users', $seen);
        } elseif ($this->seenFilter === 'unseen') {
            $query->whereDoesntHave('users', $seen)->whereDoesntHave('users', $started);
        }

        if ($this->newOnly) {
            $query->where('videos.new', 1);
        }

        if ($this->durationFilter === 'short') {
            $query->whereRaw("CAST(SUBSTRING_INDEX(videos.duration, ':', 1) AS UNSIGNED) < 15");
        } elseif ($this->durationFilter === 'medium') {
            $query->whereRaw("CAST(SUBSTRING_INDEX(videos.duration, ':', 1) AS UNSIGNED) BETWEEN 15 AND 30");
        } elseif ($this->durationFilter === 'long') {
            $query->whereRaw("CAST(SUBSTRING_INDEX(videos.duration, ':', 1) AS UNSIGNED) > 30");
        }

        $minutes = "CAST(SUBSTRING_INDEX(videos.duration, ':', 1) AS UNSIGNED)";

        match ($this->sort) {
            'recent'  => $query->orderByDesc('videos.created_at'),
            'popular' => $query->orderByDesc(
                DB::table('user_video')->selectRaw('count(distinct user_id)')->whereColumn('user_video.video_id', 'videos.id')
            ),
            'short'   => $query->orderByRaw("$minutes asc"),
            default   => $query->orderBy('videos.order')->orderByDesc('videos.created_at'),
        };

        $videos = $query->paginate(12);

        // Per-member state and view counts for the videos on this page only.
        $ids = $videos->pluck('id');

        $watches = UserVideo::where('user_id', $userId)
            ->whereIn('video_id', $ids)
            ->get()
            ->groupBy('video_id')
            ->map(fn ($rows) => $rows->sortByDesc(fn ($r) => [$r->isSeen(), $r->progress])->first());

        $views = DB::table('user_video')
            ->whereIn('video_id', $ids)
            ->groupBy('video_id')
            ->selectRaw('video_id, count(distinct user_id) as total')
            ->pluck('total', 'video_id');

        $activeFilterCount = collect([
            $this->category,
            $this->seenFilter,
            $this->durationFilter,
            $this->newOnly ?: null,
        ])->filter()->count();

        $counts = [
            'seen'     => UserVideo::where('user_id', $userId)->where(fn ($w) => $w->where('seen', 1)->orWhere('completed', 1))->distinct('video_id')->count('video_id'),
            'progress' => UserVideo::where('user_id', $userId)->where('seen', 0)->where('completed', 0)->where('progress', '>', 0)->distinct('video_id')->count('video_id'),
        ];

        return view('livewire.filter', compact('videos', 'categories', 'activeFilterCount', 'watches', 'views', 'counts'));
    }
}
