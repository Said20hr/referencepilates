<?php

namespace App\Livewire\Article;

use Livewire\Component;
use App\Models\reviewsBlog;

class BlogReviews extends Component
{
    public $rate;
    public $review;
    public $currentId;
    public $blog;
    public $hideForm;
    public $amount=2;   

    protected $rules = [
        'rate' => ['required', 'in:1,2,3,4,5'],
        'review' => 'required',

    ];

   

    public function mount()
    {
        if(auth()->user()){
            $rate = reviewsBlog::where('user_id', auth()->user()->id)->where('post_id', $this->blog->id)->first();
            if (!empty($rate)) {
                $this->rate  = $rate->rate;
                $this->review = $rate->review;
                $this->currentId = $rate->id;
            }
        }
        return view('livewire.article.blog-reviews');
    }

    public function delete($id)
    {
        $rate = reviewsBlog::where('id', $id)->first();
        if ($rate && ($rate->user_id == auth()->user()->id)) {
            $rate->delete();
        }
        if ($this->currentId) {
            $this->currentId = '';
            $this->rate  = '';
            $this->review = '';
        }
    }

    public function rate()
    {
        $review = reviewsBlog::where('user_id', auth()->user()->id)->where('post_id', $this->blog->id)->first();
        $this->validate();
        if (!empty($review)) {
            $review->user_id = auth()->user()->id;
            $review->post_id = $this->blog->id;
            $review->rate = $this->rate;
            $review->review = $this->review;
            $review->status = 1;
            $review->update();
            session()->flash('message', 'Votre commentaire a ete modifiee!');
        } else {
            $review = new reviewsBlog;
            $review->user_id = auth()->user()->id;
            $review->post_id = $this->blog->id;
            $review->rate = $this->rate;
            $review->review = $this->review;
            $review->status = 1;
            $review->save();
        }
    }

    public function load(){
        $this->amount +=2;
    }
    public function render()
    {
        $reviews = reviewsBlog::where('post_id', $this->blog->id)->with('user')->take($this->amount)->get();
        $reviewsCount= reviewsBlog::where('post_id', $this->blog->id)->count();
        return view('', compact('reviews','reviewsCount'));
    }
}
