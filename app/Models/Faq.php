<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** A question and answer shown on the member help page and/or the home page. */
class Faq extends Model
{
    public const GROUPS = ['Pratique', 'Vidéos', 'Abonnement', 'Paiement', 'Compte', 'Général'];

    public const PLACEMENTS = ['member' => 'Espace membre', 'home' => 'Page d\'accueil', 'both' => 'Les deux'];

    protected $fillable = ['group', 'question', 'answer', 'link_label', 'link_url', 'placement', 'position', 'is_published'];

    protected $casts = ['is_published' => 'boolean', 'position' => 'integer'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('position')->orderBy('id');
    }

    public function scopeForMembers($q)
    {
        return $q->published()->whereIn('placement', ['member', 'both']);
    }

    public function scopeForHome($q)
    {
        return $q->published()->whereIn('placement', ['home', 'both']);
    }

    public static function tableReady(): bool
    {
        try {
            return Schema::hasTable('faqs');
        } catch (\Throwable) {
            return false;
        }
    }
}
