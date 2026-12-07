<?php

namespace App\Livewire\Article;
use App\Models\Category;
use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\reviewsBlog;

class Index extends Component
{
    public string $data;
    public $tag = null;
    public  $video;
    public $category = null;
    public $amount=3;

    public function filterBycategory($category){

        if ($category == 'all')
        {
            $this->category = null;
        }
        else
        {
            $this->category= BlogCategory::findOrFail($category);        
        }

    }
    public function filterBytag($tag = null){
        $this->tag=$tag;
    }
    public function load(){
        $this->amount +=2;
    }
    public function mount()
    {
        Carbon::setLocale('fr');
    }
    public function render()
    {
        return view('livewire.article.index' , [
            'blogs' => Post::with('category')->where('status', 'PUBLISHED')->latest()->when($this->category, function ($query,$category) {
                // dd($category);
                return $query->where('category_id', $this->category->id);
            })->with('tags')->when($this->tag, function ($query,$tag) {
                return $query->where('id', $this->tag);
            })
            ->take($this->amount)->get(),
            'categories'=> BlogCategory::whereNull('parent_id')->get(),
             'tags'=>Tag::all(),
             'recents'=> Post::where('status', 'PUBLISHED')->latest()->take(5)->get(),
        ]);
    }
}
