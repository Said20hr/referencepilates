<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortVideo extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'vimeo_link','video','thumbnail','available','son'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
