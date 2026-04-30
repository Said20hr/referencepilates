<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       /* $plan = Plan::firstOrNew(['name' => 'Annuel']);
        if (!$plan->exists) {
            Plan::create([
                'name' => 'Annuel',
                'slug' => 'Annuel',
                'stripe_name' => 'yearly',
                'stripe_id' => 'price_1LMV1PCSfcITnPE3JzEzRv07',
                'price' => 130,
                'Abbreviation' => '/yearly',
            ]);
        }*/
        $plan = Plan::firstOrNew(['name' => 'Mensuel']);
        if (!$plan->exists) {
            Plan::create([
                'name' => 'Plan mensuel',
                'slug' => 'Mensuel',
                'stripe_name' => 'Monthly',
                'stripe_id' => 'price_1LMKhXCSfcITnPE3mLIbzxNF',
                'price' => 14.90,
                'Abbreviation' => '/monthly',
            ]);
        }
    }
}
