<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = [
        'subject', 'user_id', 'question', 'coach_id', 'date', 'email', 'phone'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
