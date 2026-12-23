<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A member's question to Saïda and Cyrille (from the support chat). */
class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject', 'user_id', 'question', 'coach_id', 'date', 'email', 'phone',
        'answer', 'answered_at', 'answered_by', 'source', 'read_at',
    ];

    protected $casts = ['answered_at' => 'datetime', 'read_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answeredBy()
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    public function scopeUnanswered($query)
    {
        return $query->whereNull('answer');
    }
}
