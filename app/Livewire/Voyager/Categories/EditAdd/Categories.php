<?php

namespace App\Livewire\Voyager\Categories\EditAdd;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Arr;

class Categories extends Component
{

    public $categories = [];
    public $subCategories = [];
    public $allCategories;
    public $selectedCategory;
    public $selectedGrandCategory;
    public $type;
    public $mode;

    public function render()
    {
        if (!$this->type) {
            $this->categories = Category::whereNull('parent_id')->get()->toArray();
            $this->allCategories = array_merge($this->categories);
            usort($this->allCategories, fn ($a, $b) => $a['order'] <=> $b['order']);
            if (!$this->mode) {
                if ($this->categories) {
                    $this->allCategories = array_merge($this->categories);
                    usort($this->allCategories, fn ($a, $b) => $a['order'] <=> $b['order']);
                    if ($this->selectedGrandCategory) {
                        $this->subCategories = Category::where('parent_id', $this->selectedGrandCategory)->get()->toArray();
                    }
                }
            } else {

                if ($this->categories) {
                    $this->subCategories = Category::whereIn('parent_id', Arr::pluck($this->categories, 'id'))->get()->toArray();
                    $this->allCategories = array_merge($this->categories, $this->subCategories);
                    usort($this->allCategories, fn ($a, $b) => $a['order'] <=> $b['order']);
                }
            }
        } else {
            if ($this->type == 1) {
                $this->categories = Category::whereNull('parent_id')->get()->toArray();
                $this->allCategories = array_merge($this->categories);
                usort($this->allCategories, fn ($a, $b) => $a['order'] <=> $b['order']);
            } elseif ($this->type == 2) {
                $this->categories = Category::whereNull('parent_id')->get()->toArray();
                if ($this->categories) {
                    $this->allCategories = array_merge($this->categories);
                    usort($this->allCategories, fn ($a, $b) => $a['order'] <=> $b['order']);
                }

                if ($this->selectedGrandCategory) {
                    $this->subCategories = Category::where('parent_id', $this->selectedGrandCategory)->get()->toArray();
                }
            }
        }




        return view('livewire.voyager.categories.edit-add.categories');
    }

    public function mount($parent_id, $type, $mode)
    {
        $this->selectedCategory = $parent_id;
        $category = NULL;
        if ($parent_id) {
            $category = Category::where('id', $parent_id)->first();
        }
        if ($category) {
            $parentCategory = Category::where('parent_id', $category['parent_id'])->first();
            $this->selectedGrandCategory = $parentCategory['parent_id'];
        }
        $this->type = $type;

        $this->mode = $mode;
    }

    public function updatedSelectedGrandCategory($id)
    {
        $this->subCategories = Category::where('parent_id', $id)->get()->toArray();
        $this->subCategories = array_merge($this->subCategories);
        $this->selectedCategory = Null;
    }
}
