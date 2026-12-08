<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\User;
use App\Notifications\MemberEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

/**
 * Warns paying members whose card (from their last successful payment)
 * expires at the end of this month or next month. Once per card and month.
 */
class RemindExpiringCards extends Command
{
    protected $signature = 'cards:remind {--dry-run}';

    protected $description = 'Email members whose saved card expires soon';

    public function handle(): int
    {
        $soon = [now()->format('Y-n'), now()->addMonthNoOverflow()->format('Y-n')];
        $sent = 0;

        User::whereHas('subscriptions', fn ($q) => $q->whereIn('stripe_status', ['active', 'trialing', 'past_due'])->whereNull('ends_at'))
            ->chunkById(200, function ($users) use ($soon, &$sent) {
                foreach ($users as $user) {
                    $payment = Payment::where('user_id', $user->id)->where('status', true)
                        ->where('exp_year', '>', 0)->latest()->first();

                    if (! $payment || ! in_array($payment->exp_year.'-'.$payment->exp_month, $soon, true)) {
                        continue;
                    }

                    $key = "card-expiring:{$user->id}:{$payment->last4}:{$payment->exp_year}-{$payment->exp_month}";
                    if ($this->option('dry-run')) {
                        $this->line("Would remind {$user->email}");
                        continue;
                    }
                    if (! Cache::add($key, true, now()->addDays(70))) {
                        continue;
                    }

                    rescue(fn () => $user->notify(new MemberEmail(MemberEmail::CARD_EXPIRING, [
                        'card'    => trim(($payment->brand ?: 'bancaire').' •••• '.str_pad((string) $payment->last4, 4, '0', STR_PAD_LEFT)),
                        'expires' => str_pad((string) $payment->exp_month, 2, '0', STR_PAD_LEFT).'/'.$payment->exp_year,
                    ])));
                    $sent++;
                }
            });

        $this->info("Card reminders sent: {$sent}");

        return self::SUCCESS;
    }
}
