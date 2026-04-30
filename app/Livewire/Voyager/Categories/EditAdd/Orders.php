<?php

namespace App\Livewire\Voyager\Categories\EditAdd;

use Livewire\Component;
use App\Models\Category;


class Orders extends Component
{
    public $allOrders;
    public $selectedOrder;

    public function render()
    {
        return view('livewire.voyager.categories.edit-add.orders');
    }

    public function mount($parent_id, $order)
    {
        $this->allOrders = Category::where('parent_id', $parent_id)->orderBy('order')->select('order')->get()->toArray();
        $this->selectedOrder = $order;
    }
}
