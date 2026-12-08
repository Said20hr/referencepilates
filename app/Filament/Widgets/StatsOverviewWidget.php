<?php

namespace App\Filament\Widgets;

use App\Models\AccessGrant;
use App\Models\Appointment;
use App\Models\Plan;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Laravel\Cashier\Subscription;

/** The numbers that matter for the business, at a glance. */
class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $lastStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $lastSameDay = $now->copy()->subMonthNoOverflow();

        $current = Subscription::query()
            ->where('stripe_status', '!=', 'manual')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', $now));

        $paying = (clone $current)->whereIn('stripe_status', ['active', 'past_due'])->where(fn ($q) => $q->whereNull('trial_ends_at')->orWhere('trial_ends_at', '<=', $now))->count();
        $trialing = (clone $current)->where('trial_ends_at', '>', $now)->count();
        $trialsEndingSoon = (clone $current)->whereBetween('trial_ends_at', [$now, $now->copy()->addDays(7)])->count();
        $pastDue = (clone $current)->where('stripe_status', 'past_due')->count();
        $cancelling = (clone $current)->whereNotNull('ends_at')->count();

        $price = (float) (Plan::first()?->getRawOriginal('price') ?? 1490) / 100;
        $mrr = $paying * $price;

        $grants = AccessGrant::active()->count();

        $signups = User::where('role_id', 2)->where('created_at', '>=', $monthStart)->count();
        $signupsLast = User::where('role_id', 2)->whereBetween('created_at', [$lastStart, $lastSameDay])->count();

        $cancelsThisMonth = Subscription::whereBetween('updated_at', [$monthStart, $now])->whereNotNull('ends_at')->count();

        $activeMembers = DB::table('user_video')->where('updated_at', '>=', $now->copy()->subDays(30))->distinct('user_id')->count('user_id');
        $sessions = DB::table('user_video')->where('seen', 1)->where('updated_at', '>=', $monthStart)->count();

        $waiting = Appointment::unanswered()->whereNotNull('user_id')->count();

        $signupSpark = $this->daily(fn ($from, $to) => User::where('role_id', 2)->whereBetween('created_at', [$from, $to])->count());
        $watchSpark = $this->daily(fn ($from, $to) => DB::table('user_video')->whereBetween('updated_at', [$from, $to])->count());

        $euro = fn (float $v) => number_format($v, 0, ',', ' ').' €';

        return [
            Stat::make('Abonnés payants', $paying)
                ->description($pastDue ? $pastDue.' paiement(s) en retard' : 'Tous les paiements sont à jour')
                ->descriptionIcon($pastDue ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($pastDue ? 'warning' : 'success')
                ->url(url('admin/subscriptions')),

            Stat::make('Revenu mensuel estimé', $euro($mrr))
                ->description('Abonnés payants × '.number_format($price, 2, ',', ' ').' €')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Essais gratuits en cours', $trialing)
                ->description($trialsEndingSoon.' se terminent dans les 7 jours')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Accès offerts', $grants)
                ->description('Membres sans carte, offerts par l’équipe')
                ->descriptionIcon('heroicon-m-gift')
                ->color('info')
                ->url(url('admin/access-grants')),

            Stat::make('Inscriptions ce mois-ci', $signups)
                ->description(($signups - $signupsLast >= 0 ? '+' : '').($signups - $signupsLast).' par rapport au mois dernier à la même date')
                ->descriptionIcon($signups >= $signupsLast ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($signupSpark)
                ->color($signups >= $signupsLast ? 'success' : 'danger'),

            Stat::make('Résiliations en cours', $cancelling)
                ->description($cancelsThisMonth.' demandée(s) ce mois-ci · accès jusqu’à la fin de la période')
                ->descriptionIcon('heroicon-m-arrow-right-start-on-rectangle')
                ->color($cancelling ? 'danger' : 'gray'),

            Stat::make('Membres actifs (30 jours)', $activeMembers)
                ->description($sessions.' séances regardées ce mois-ci')
                ->descriptionIcon('heroicon-m-play-circle')
                ->chart($watchSpark)
                ->color('primary'),

            Stat::make('Questions en attente', $waiting)
                ->description($waiting ? 'Des membres attendent une réponse' : 'Aucune question en attente')
                ->descriptionIcon($waiting ? 'heroicon-m-chat-bubble-left-ellipsis' : 'heroicon-m-check-circle')
                ->color($waiting ? 'warning' : 'success')
                ->url(url('admin/member-messages')),
        ];
    }

    /** Values for the last 14 days, oldest first. */
    private function daily(callable $count): array
    {
        return collect(range(13, 0))->map(function ($daysAgo) use ($count) {
            $day = Carbon::today()->subDays($daysAgo);

            return $count($day, $day->copy()->endOfDay());
        })->all();
    }
}
