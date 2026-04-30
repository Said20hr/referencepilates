<?php

namespace App\Livewire\Voyager\Videos\EditAdd;

use App\Models\Video;
use Livewire\Component;
use App\Models\Category;

class Orders extends Component
{
    public $withoutCategoriesOrders;
    public $categoriesOrders;
    public $parentCategoriesOrders;
    public $grandParentCategoriesOrders;
    public $allOrders;
    public $selectedOrder;
    public $category;
    public $parentCategory;
    public $grandParentCategory;
    public $typeElement;
    public $orders = [];

    public function render()
    {
        if ($this->typeElement == 'all') {
            $this->orders = $this->allOrders;
        } elseif ($this->typeElement == 'without') {
            $this->orders = $this->withoutCategoriesOrders;
        } elseif ($this->typeElement == 'category') {
            $this->orders = $this->categoriesOrders;
        } elseif ($this->typeElement == 'parentCategory') {
            $this->orders = $this->parentCategoriesOrders;
        } elseif ($this->typeElement == 'grandParentCategory') {
            $this->orders = $this->grandParentCategoriesOrders;
        } elseif ($this->typeElement == '') {
            if (!$this->categoriesOrders) {
                $this->typeElement = 'without';
                $this->orders = $this->withoutCategoriesOrders;
            } else {
                $this->typeElement = 'category';
                $this->orders = $this->categoriesOrders;
            }
        }
        return view('livewire.voyager.videos.edit-add.orders');
    }

    public function updatedTypeElement()
    {
        $this->selectedOrder = $this->saveOrder;
    }

    public function mount($category_id, $order)
    {
        $this->saveOrder = $order;
        $this->selectedOrder = $order;
        $this->category_id = $category_id;
        if ($category_id) {
            $this->category = Category::find($category_id);
            $this->parentCategory = Category::where('id', $this->category->parent_id)->first();
        }

        if ($this->parentCategory) {
            $this->grandParentCategory = Category::where('id', $this->parentCategory->parent_id)->first();
        }

        if (!$category_id) {
            $this->withoutCategoriesOrders = Video::where('category_id', $category_id)->orderBy('order')->select('order')->get()->toArray();
        }

        if ($category_id) {
            $this->categoriesOrders = Video::join('categories', 'videos.category_id', '=', 'categories.id')->where('category_id', $this->category['id'])->orderBy('videos.order')->select('videos.order')->get()->toArray();
        }

        if ($this->parentCategory) {
            $this->parentCategoriesOrders = Video::join('categories', 'videos.category_id', '=', 'categories.id')->where('category_id', $this->parentCategory['id'])->orderBy('videos.order')->select('videos.order')->get()->toArray();
            $this->parentCategoriesOrders = array_merge($this->categoriesOrders, $this->parentCategoriesOrders);
        }
        if ($this->grandParentCategory) {
            $this->grandParentCategoriesOrders = Video::join('categories', 'videos.category_id', '=', 'categories.id')->where('category_id', $this->grandParentCategory['id'])->orderBy('videos.order')->select('videos.order')->get()->toArray();
            $this->grandParentCategoriesOrders = array_merge($this->parentCategoriesOrders, $this->grandParentCategoriesOrders);
        }
        $this->allOrders = Video::orderBy('order')->select('order')->get()->toArray();
    }
}
