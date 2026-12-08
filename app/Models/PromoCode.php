<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A promo code lowers the monthly price for some months, then the normal price
 * comes back. Each code is mirrored by a Stripe coupon + promotion code.
 */
class PromoCode extends Model
{
    public const FIXED_PRICE = 'fixed_price';
    public const PERCENT = 'percent';

    protected $fillable = [
        'code', 'name', 'type', 'value', 'regular_price', 'duration', 'duration_months',
        'max_redemptions', 'expires_at', 'active', 'times_redeemed',
        'stripe_coupon_id', 'stripe_promotion_code_id', 'created_by',
    ];

    protected $casts = [
        'value'         => 'decimal:2',
        'regular_price' => 'decimal:2',
        'expires_at'    => 'datetime',
        'active'        => 'boolean',
    ];

    public function setCodeAttribute(string $value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    /** Monthly price while the code applies. */
    public function discountedPrice(): float
    {
        return $this->type === self::FIXED_PRICE
            ? (float) $this->value
            : round((float) $this->regular_price * (1 - (float) $this->value / 100), 2);
    }

    public function isUsable(): bool
    {
        return $this->active
            && ($this->expires_at === null || $this->expires_at->isFuture())
            && ($this->max_redemptions === null || $this->times_redeemed < $this->max_redemptions);
    }

    /** e.g. "7,00 €/mois pendant 3 mois, puis 14,90 €/mois" */
    public function summary(): string
    {
        $eur = fn ($n) => number_format((float) $n, 2, ',', ' ').' €';
        $price = $eur($this->discountedPrice()).'/mois';

        if ($this->type === self::PERCENT) {
            $price = '−'.rtrim(rtrim(number_format((float) $this->value, 2, ',', ''), '0'), ',').'% ('.$price.')';
        }

        return $this->duration === 'forever'
            ? $price.' sans limite de durée'
            : $price.' pendant '.$this->duration_months.' mois, puis '.$eur($this->regular_price).'/mois';
    }
}
