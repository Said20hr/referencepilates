<?php

namespace App\Services;

use App\Models\PromoCode;
use Laravel\Cashier\Cashier;
use RuntimeException;

/** Creates and switches the Stripe coupon + promotion code behind a PromoCode. */
class StripePromoCodes
{
    public function create(PromoCode $promo): void
    {
        $stripe = Cashier::stripe();

        $coupon = [
            'name'     => mb_substr($promo->name, 0, 40),
            'duration' => $promo->duration,
            'metadata' => ['promo_code' => $promo->code, 'source' => 'admin'],
        ];

        if ($promo->duration === 'repeating') {
            $coupon['duration_in_months'] = $promo->duration_months;
        }

        if ($promo->type === PromoCode::PERCENT) {
            $coupon['percent_off'] = (float) $promo->value;
        } else {
            $off = (int) round(((float) $promo->regular_price - (float) $promo->value) * 100);

            if ($off <= 0) {
                throw new RuntimeException('Le prix réduit doit être inférieur au prix normal.');
            }

            $coupon['amount_off'] = $off;
            $coupon['currency'] = config('cashier.currency', 'eur');
        }

        $stripeCoupon = $stripe->coupons->create($coupon);

        $promotion = array_filter([
            'coupon'          => $stripeCoupon->id,
            'code'            => $promo->code,
            'max_redemptions' => $promo->max_redemptions,
            'expires_at'      => $promo->expires_at?->timestamp,
            'metadata'        => ['promo_code_id' => (string) $promo->id],
        ], fn ($v) => $v !== null);

        try {
            $promotionCode = $stripe->promotionCodes->create($promotion);
        } catch (\Throwable $e) {
            $stripe->coupons->delete($stripeCoupon->id);
            throw $e;
        }

        $promo->forceFill([
            'stripe_coupon_id'         => $stripeCoupon->id,
            'stripe_promotion_code_id' => $promotionCode->id,
        ])->save();
    }

    public function setActive(PromoCode $promo, bool $active): void
    {
        if ($promo->stripe_promotion_code_id) {
            Cashier::stripe()->promotionCodes->update($promo->stripe_promotion_code_id, ['active' => $active]);
        }

        $promo->update(['active' => $active]);
    }

    /** Pulls usage counts from Stripe. */
    public function refreshUsage(PromoCode $promo): void
    {
        if (! $promo->stripe_promotion_code_id) {
            return;
        }

        $remote = Cashier::stripe()->promotionCodes->retrieve($promo->stripe_promotion_code_id);
        $promo->update(['times_redeemed' => $remote->times_redeemed, 'active' => $remote->active]);
    }
}
