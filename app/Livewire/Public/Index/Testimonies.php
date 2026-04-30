<?php

namespace App\Livewire\Public\Index;

use Livewire\Component;
use App\Models\Testimony;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

class Testimonies extends Component
{

    use WithPagination;

    private $nb_pages = 3;

    public function paginationView()
    {
        return 'pagination-links';
    }
    public function render()
    {
        return view('livewire.public.index.testimonies', [
            'testimonies' => Testimony::paginate($this->nb_pages),
        ]);
    }
}
