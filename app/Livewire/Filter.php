<?php

namespace App\Livewire;

use App\Models\Video;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class Filter extends Component
{
    use WithPagination;

    public ?string $data = null;
    public $category        = null;
    public $subCategory     = null;
    public $subSubCategory  = null;
    public $allTypesOfCategories = [];

    public function filterByCategory($category = null)
    {
        if ($category) {
            $categoryFather      = Category::findOrFail($category);
            $subCategories       = $categoryFather->children;
            $categoriesFatherArr = [$categoryFather->toArray()];
            $subCategoriesArr    = $subCategories->toArray();
            $allSubSubCategories = [];

            foreach ($subCategories as $subCat) {
                $allSubSubCategories = array_merge(
                    $allSubSubCategories,
                    $subCat->children->toArray()
                );
            }

            $this->allTypesOfCategories = array_merge(
                $categoriesFatherArr,
                $subCategoriesArr,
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
            $categoryFather   = Category::findOrFail($subCategory);
            $subCategories    = $categoryFather->children;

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
            $categoryFather = Category::findOrFail($subSubCategory);

            $this->allTypesOfCategories = [$categoryFather->toArray()];
            $this->subSubCategory       = Category::find($subSubCategory);
            $this->gotoPage(1);
        }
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
        $categories = Category::whereNull('parent_id')
            ->orderBy('order')
            ->get();

        if (empty($this->allTypesOfCategories)) {
            $videos = Video::query()
                ->leftJoin('categories', 'videos.category_id', '=', 'categories.id')
                ->where('videos.available', 1)
                ->orderBy('videos.order')
                ->orderByDesc('videos.created_at')
                ->select('videos.*')
                ->paginate(12);
        } else {
            $categoryIds = array_column($this->allTypesOfCategories, 'id');

            $videos = Video::query()
                ->leftJoin('categories', 'videos.category_id', '=', 'categories.id')
                ->where('videos.available', 1)
                ->whereIn('videos.category_id', $categoryIds)
                ->orderBy('videos.order')
                ->orderByDesc('videos.created_at')
                ->select('videos.*')
                ->paginate(12);
        }

        return view('livewire.filter', compact('videos', 'categories'));
    }
}
