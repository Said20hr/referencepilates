<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Video;
class Search extends Component
{

    public $query;
    public $videos;

    public function mount()
    {
        $this->resetData();
    }

    public function resetData()
    {
        $this->query = '';
        $this->videos =null;
    }



    public function updatedQuery()
    {
        $this->videos = Video::where('title', 'like', '%' . $this->query . '%')
            ->orwhere('slug', 'like', '%' . $this->query . '%')
            ->whereHas('category', function($query) {
            $query->where('name', 'like', '%' . $this->query . '%');
       })->get();


    }


    public function render()
    {
        return view('livewire.search');
    }
}
