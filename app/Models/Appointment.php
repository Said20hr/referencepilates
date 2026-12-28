<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A message to Saïda and Cyrille: a member's question (support chat) or a
 * visitor's message from the contact form.
 */
class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject', 'user_id', 'question', 'coach_id', 'date', 'email', 'phone',
        'firstName', 'lastName', 'read',
        'answer', 'answered_at', 'answered_by', 'source', 'read_at',
        'answer_emailed_at', 'answer_email_error',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'read_at' => 'datetime',
        'answer_emailed_at' => 'datetime',
    ];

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

    /** Name of whoever wrote the message (member account first, then the form). */
    public function senderName(): string
    {
        $name = $this->user?->name
            ?: trim(($this->user?->firstName ?? '').' '.($this->user?->lastName ?? ''))
            ?: trim(($this->firstName ?? '').' '.($this->lastName ?? ''));

        return $name !== '' ? $name : 'Visiteur';
    }

    public function senderFirstName(): string
    {
        return trim((string) ($this->user?->firstName ?: $this->firstName ?: $this->senderName()));
    }

    public function senderEmail(): ?string
    {
        return $this->user?->email ?: $this->email;
    }

    public function senderPhone(): ?string
    {
        return $this->phone ?: $this->user?->phone;
    }

    public function sourceLabel(): string
    {
        return match (true) {
            $this->source === 'contact' => 'Formulaire de contact',
            $this->source === 'chat' => 'Espace membre (assistance)',
            (bool) $this->user_id => 'Espace membre',
            default => 'Formulaire de contact',
        };
    }
}
