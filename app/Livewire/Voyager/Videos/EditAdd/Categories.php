<?php

namespace App\Livewire\Voyager\Videos\EditAdd;

use Livewire\Component;
use App\Models\Category;
use phpDocumentor\Reflection\Types\Null_;

class Categories extends Component
{
    public $categories;
    public $subCategories;
    public $subSubCategories;
    public $selectedCategory;
    public $selectedSubCategory;
    public $selectedSubSubCategory;
    public $category_id;

    public function render()
    {
        $this->categories = Category::whereNull('parent_id')->orderBy('order')->get()->toArray();

        return view('livewire.voyager.videos.edit-add.categories');
    }

    // public function getSubcategories($id)
    // {
    //     $this->subCategories = Category::where('parent_id', $id);
    // }

    // public function getSubSubcategories($id)
    // {
    //     $this->subSubCategories = Category::where('parent_id', $id);
    // }

    public function mount($category_id)
    {
        $this->category_id = $category_id;
        $category = Category::find($this->category_id);
        $fatherCategory = Null;
        $grandFatherCategory = Null;
        if ($category && $category->parent) {
            $fatherCategory = Category::find($category->parent->id);
        }
        if ($category && $category->parent && $fatherCategory->parent) {
            $grandFatherCategory = Category::find($fatherCategory->parent->id);
        }
        if ($grandFatherCategory) {
            $this->selectedSubSubCategory = $this->category_id;
            $this->selectedSubCategory = $fatherCategory->id;
            $this->selectedCategory = $grandFatherCategory->id;
            $this->subSubCategories = Category::where('parent_id', $this->selectedSubCategory)->orderBy('order')->get()->toArray();
            $this->subCategories = Category::where('parent_id', $this->selectedCategory)->orderBy('order')->get()->toArray();
        } elseif ($fatherCategory) {
            $this->selectedSubCategory = $this->category_id;
            $this->selectedCategory = $fatherCategory->id;
            $this->subSubCategories = Category::where('parent_id', $this->selectedSubCategory)->orderBy('order')->get()->toArray();
            $this->subCategories = Category::where('parent_id', $this->selectedCategory)->orderBy('order')->get()->toArray();
        } elseif ($category) {
            $this->selectedCategory = $this->category_id;
            $this->subCategories = Category::where('parent_id', $this->selectedCategory)->orderBy('order')->get()->toArray();
        }
    }


    public function updatedSelectedCategory($id)
    {
        $this->subCategories = Category::where('parent_id', $id)->orderBy('order')->get()->toArray();
        $this->subSubCategories = Null;
        $this->selectedSubCategory = Null;
        $this->selectedSubSubCategory = Null;
    }

    public function updatedSelectedSubCategory($id)
    {
        $this->subSubCategories = Category::where('parent_id', $id)->orderBy('order')->get()->toArray();
        $this->selectedSubSubCategory = Null;
    }
}
