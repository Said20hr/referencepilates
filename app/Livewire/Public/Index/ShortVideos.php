<?php

namespace App\Livewire\Public\Index;

use JetBrains\PhpStorm\NoReturn;
use function Psy\debug;
use Livewire\Component;

use App\Models\ShortVideo;
use Illuminate\Support\Facades\Log;

class ShortVideos extends Component
{
    public $currentVideo;
    public $otherVideos;
    private $nb = 4;

    public $firstVideo;
    public $lastVideo;


     public function changeCurrentVideo($id)
    {
        $this->currentVideo = ShortVideo::find($id);

    }

    private function checkExistence($id)
    {
        return ShortVideo::find($id);
    }

    private function adjacentVideosUp($id, $max, $nb, $arr, $category)
    {
        for ($i = $id + 1; $i <= $max && count($arr) < $nb; $i++) {
            if ($this->checkExistence($i, \App\Models\ShortVideo::class::where('category',$category))) {
                $arr[] = $i;
            }
        }

        return $arr;
    }

    private function adjacentVideosDown($id, $min, $nb, $arr, $category)
    {
        for ($i = $id - 1; $i >= $min && count($arr) < $nb; $i--) {
            if ($this->checkExistence($i, \App\Models\ShortVideo::class::where('category',$category))) {
                $arr[] = $i;
            }
        }

        return $arr;
    }

    private function adjacentVideos($id, $min, $max, $nb, $category)
    {
        $arr = [];
        $arr = $this->adjacentVideosUp($id, $max, $nb, $arr, $category);
        return $this->adjacentVideosDown($id, $min, $nb, $arr, $category);
    }

    public function mount()
    {
        $this->firstVideo = ShortVideo::where('category','homePage')->first();
        $this->currentVideo = $this->firstVideo;
        $this->lastVideo = ShortVideo::where('category','homePage')->latest()->first();
    }

    public function render()
    {
        if ($this->currentVideo) {
            $this->otherVideos = ShortVideo::whereIn('id', $this->adjacentVideos($this->currentVideo['id'],
                $this->firstVideo['id'], $this->lastVideo['id'], $this->nb,'homePage'))->get();
        }
        return view('livewire.public.index.short-videos');
    }
}
