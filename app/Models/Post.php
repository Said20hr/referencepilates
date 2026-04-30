<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use TCG\Voyager\Models\Post as PM;

class Post extends PM
{
    use HasFactory;

    protected $fillable = [       
        'author_id',         
        'category_id', 
        'title',  
        'seo_title',  
        'excerpt', 
        'body', 
        'image',
        'slug',         
        'meta_description', 
        'meta_keywords',
        'status', 
        'featured'
    ];
    
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    
    public function category()
    {
        return $this->belongsTo(BlogCategory::class);
    }
    
    public function reviewsBlogs()
    {
        return $this->hasMany(reviewsBlog::class);
    }

}
