<?php

namespace App\Livewire\Video;

use App\View\Components\layouts\auth;
use Livewire\Component;
use App\Models\ReviewsVideo;

class VideoReviews extends Component
{
    public $rate ;
    public $review ;
    public $currentId ;
    public $video ;
    public $hideForm ;
    public $amount = 2;

    protected $rules =
        [
        'rate' => ['required', 'in:1,2,3,4,5'],
        'review' => 'required',
            ];

    public function messages()
    {
        return [
            'rate.required' => "Veillez laisser votre point d'évaluation",
            'review.required' => 'Veillez laisser un commentaire',
        ];
    }

    public function mount()
    {
        $rate = ReviewsVideo::where('user_id', auth()->user()->id)->where('video_id', $this->video->id)->first();
            if (!empty($rate))
            {
                $this->rate  = $rate->rate;
                $this->review = $rate->review;
                $this->currentId = $rate->id;
            }

    }
    public function delete($id)
    {
        $rate = ReviewsVideo::findOrFail($id);
        if ($rate->user_id == auth()->user()->id)
        {
            $rate->delete();
        }
        // this stand for what ?
        if ($this->currentId)
        {
            $this->currentId = '';
            $this->rate  = '';
            $this->review = '';
        }
    }

    public function rate()
    {
        $this->validate();
        $review = ReviewsVideo::create([
            'user_id' => auth()->user()->id,
            'video_id' => $this->video['id'],
            'rate' => $this->rate,
            'review' => $this->review,
        ]);
        $this->review = $review;
        $this->dispatch('saved');
    }

    public function load()
    {
        $this->amount +=2 ;
    }
    public function render()
    {
        //$Myreviews = ReviewsVideo::where('video_id', $this->video->id)->with('user')->take($this->amount)->orderBy('id', 'desc')->get();
        $reviews = ReviewsVideo::where('video_id', $this->video->id)->get();
        $Myreviews = ReviewsVideo::where('video_id', $this->video['id'])->where('user_id', auth()->user()->id)->get();
        return view('livewire.video.video-reviews', compact('reviews','Myreviews'));
    }
}
