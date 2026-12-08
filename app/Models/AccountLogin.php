<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountLogin extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'ip', 'device', 'user_agent', 'replaced_other_device'];

    protected $casts = ['replaced_other_device' => 'boolean', 'created_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** "Chrome · macOS" style label from a user agent. */
    public static function deviceLabel(?string $ua): string
    {
        $ua = (string) $ua;
        $browser = match (true) {
            str_contains($ua, 'Edg/')     => 'Edge',
            str_contains($ua, 'OPR/')     => 'Opera',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/')  => 'Chrome',
            str_contains($ua, 'Safari/')  => 'Safari',
            default                       => 'Navigateur',
        };
        $os = match (true) {
            str_contains($ua, 'iPhone')    => 'iPhone',
            str_contains($ua, 'iPad')      => 'iPad',
            str_contains($ua, 'Android')   => 'Android',
            str_contains($ua, 'Mac OS X')  => 'Mac',
            str_contains($ua, 'Windows')   => 'Windows',
            str_contains($ua, 'Linux')     => 'Linux',
            default                        => 'appareil inconnu',
        };

        return "$browser · $os";
    }
}
