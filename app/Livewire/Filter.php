<?php

namespace App\Livewire;

use App\Models\Video;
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

    public function toggleFilters(): void
    {
        $this->filtersOpen = ! $this->filtersOpen;
    }

    public function resetAllFilters(): void
    {
        $this->reset('allTypesOfCategories', 'category', 'subCategory', 'subSubCategory',
            'seenFilter', 'durationFilter', 'newOnly');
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

        if ($this->seenFilter === 'seen') {
            $query->whereHas('users', fn ($q) =>
            $q->where('user_id', $userId)->where('seen', 1)
            );
        } elseif ($this->seenFilter === 'unseen') {
            $query->whereDoesntHave('users', fn ($q) =>
            $q->where('user_id', $userId)->where('seen', 1)
            );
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

        $query->orderBy('videos.order')->orderByDesc('videos.created_at');

        $videos = $query->paginate(12);

        $activeFilterCount = collect([
            $this->category,
            $this->seenFilter,
            $this->durationFilter,
            $this->newOnly ?: null,
        ])->filter()->count();

        return view('livewire.filter', compact('videos', 'categories', 'activeFilterCount'));
    }
}
