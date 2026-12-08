<?php

namespace Tests\Unit;

use App\Models\PromoCode;
use PHPUnit\Framework\TestCase;

class PromoCodeTest extends TestCase
{
    public function test_fixed_price_code_for_three_months(): void
    {
        $promo = new PromoCode([
            'code' => ' printemps7 ', 'type' => PromoCode::FIXED_PRICE, 'value' => '7',
            'regular_price' => '14.90', 'duration' => 'repeating', 'duration_months' => 3, 'active' => true,
        ]);

        $this->assertSame('PRINTEMPS7', $promo->code);
        $this->assertSame(7.0, $promo->discountedPrice());
        $this->assertSame('7,00 €/mois pendant 3 mois, puis 14,90 €/mois', $promo->summary());
    }

    public function test_percent_code_forever(): void
    {
        $promo = new PromoCode([
            'code' => 'HALF', 'type' => PromoCode::PERCENT, 'value' => '50',
            'regular_price' => '14.90', 'duration' => 'forever', 'active' => true,
        ]);

        $this->assertSame(7.45, $promo->discountedPrice());
        $this->assertSame('−50% (7,45 €/mois) sans limite de durée', $promo->summary());
    }

    public function test_usable_rules(): void
    {
        $promo = new PromoCode(['code' => 'X', 'active' => true, 'max_redemptions' => 2, 'times_redeemed' => 2]);
        $this->assertFalse($promo->isUsable());

        $promo->times_redeemed = 1;
        $this->assertTrue($promo->isUsable());

        $promo->active = false;
        $this->assertFalse($promo->isUsable());
    }
}
