<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'title', 'slug', 'vimeo_link', 'excerpt', 'body', 'available', 'new', 'duration', 'image', 'seo_title', 'meta_description', 'meta_keywords', 'order',];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    public function reviewsVideos()
    {
        return $this->hasMany(ReviewsVideo::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /** Number of different members who opened this video. */
    public function viewersCount(): int
    {
        return (int) \Illuminate\Support\Facades\DB::table('user_video')
            ->where('video_id', $this->id)->distinct()->count('user_id');
    }

    public function seen()
    {
        return $this->users()->newPivotStatementForId(auth()->user()->id)
            ->where('seen', 1)->exists();
    }

    public function hot()
    {
        return $this->new ;
    }


    public function rating()
    {
        if ($this->reviewsVideos()->count() > 0) {
            return ceil($this->reviewsVideos()->where('status', 1)->sum('rate') / $this->reviewsVideos()->count());
        }
    }
}
