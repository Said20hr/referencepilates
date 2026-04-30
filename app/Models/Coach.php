<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasFactory;

    protected $translatable = ['slug', 'name'];
    protected $table = 'coaches';

    protected $fillable =[
        'lastName', 'firstName', 'instagram', 'facebook', 'youtube', 'description', 'job', 'picture', 'video'];

}
