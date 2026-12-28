<?php

namespace Tests;

use Stripe\ApiRequestor;
use Stripe\Exception\ApiConnectionException;
use Stripe\HttpClient\ClientInterface;

/** A small Stripe that lives in memory: no test ever reaches the real one. */
class FakeStripe implements ClientInterface
{
    /** @var array<string, array> subscriptions by id */
    public array $subscriptions = [];

    /** @var array<string, mixed> "METHOD path" => answer, for everything else */
    public array $answers = [];

    /** @var string[] "METHOD path" of every call */
    public array $calls = [];

    public array $lastParams = [];

    public bool $offline = false;

    public static function install(string $key = 'sk_live_fake'): self
    {
        config(['cashier.secret' => $key]);
        ApiRequestor::setHttpClient($fake = new self);

        return $fake;
    }

    public function subscription(string $id, array $attributes = []): void
    {
        $this->subscriptions[$id] = $attributes + [
            'id' => $id, 'object' => 'subscription', 'status' => 'active', 'customer' => 'cus_1', 'trial_end' => null,
            'cancel_at' => null, 'cancel_at_period_end' => false, 'canceled_at' => null, 'ended_at' => null,
            'current_period_end' => now()->addDays(20)->timestamp, 'latest_invoice' => null,
            'items' => ['object' => 'list', 'data' => [[
                'id' => 'si_'.$id, 'object' => 'subscription_item', 'quantity' => 1,
                'price' => ['id' => 'price_1', 'object' => 'price', 'product' => 'prod_1'],
            ]]],
        ];
    }

    public function called(string $call): bool
    {
        return in_array($call, $this->calls, true);
    }

    public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1')
    {
        $path = trim(str_replace('/v1/', '', parse_url($absUrl, PHP_URL_PATH)), '/');
        $this->calls[] = $call = strtoupper($method).' '.$path;
        $this->lastParams[$call] = $params;

        if ($this->offline) {
            throw new ApiConnectionException('offline');
        }
        if (array_key_exists($call, $this->answers)) {
            $answer = $this->answers[$call];

            return $this->reply(is_callable($answer) ? $answer($params) : $answer);
        }
        if ($path === 'subscriptions' && strtoupper($method) === 'GET') {
            $open = array_filter($this->subscriptions, fn ($s) => $s['customer'] === $params['customer'] && $s['status'] !== 'canceled');

            return $this->reply(['object' => 'list', 'has_more' => false, 'data' => array_values($open)]);
        }
        if ($path === 'subscriptions') {
            $trial = $params['trial_end'] ?? null;
            $this->subscription('sub_new', ['status' => $trial ? 'trialing' : 'active', 'trial_end' => $trial, 'customer' => $params['customer']]);

            return $this->reply($this->subscriptions['sub_new']);
        }
        if (preg_match('#^subscriptions/(\w+)$#', $path, $m)) {
            return $this->reply($this->oneSubscription(strtoupper($method), $m[1], $params));
        }
        if (preg_match('#^customers/(\w+)$#', $path, $m)) {
            return $this->reply(['id' => $m[1], 'object' => 'customer', 'invoice_settings' => ['default_payment_method' => null], 'default_source' => null]);
        }
        if (preg_match('#^payment_methods/(\w+)#', $path, $m)) {
            return $this->reply(['id' => $m[1], 'object' => 'payment_method', 'type' => 'card', 'customer' => 'cus_1',
                'card' => ['brand' => 'visa', 'last4' => '4242', 'exp_month' => 12, 'exp_year' => 2040]]);
        }
        if ($path === 'setup_intents') {
            return $this->reply(['id' => 'seti_1', 'object' => 'setup_intent', 'client_secret' => 'seti_1_secret_1']);
        }
        if ($path === 'invoices') {
            return $this->reply(['object' => 'list', 'has_more' => false, 'data' => []]);
        }

        return $this->reply(404);
    }

    private function oneSubscription(string $method, string $id, array $params): array|int
    {
        $sub = $this->subscriptions[$id] ?? null;

        // Like Stripe: a canceled subscription can be read but no longer canceled or changed.
        if (! $sub || ($method !== 'GET' && $sub['status'] === 'canceled')) {
            return 404;
        }
        if ($method === 'DELETE') {
            $sub = ['status' => 'canceled', 'ended_at' => now()->timestamp] + $sub;
        }
        if ($method === 'POST') {
            if (isset($params['cancel_at_period_end'])) {
                $sub['cancel_at_period_end'] = in_array($params['cancel_at_period_end'], [true, 'true'], true);
            }
            if (is_numeric($params['trial_end'] ?? null)) {
                $sub['trial_end'] = (int) $params['trial_end'];
            }
        }

        return $this->subscriptions[$id] = $sub;
    }

    private function reply(array|int $answer): array
    {
        return is_int($answer)
            ? [json_encode(['error' => ['message' => 'refused', 'type' => $answer === 402 ? 'card_error' : 'invalid_request_error', 'code' => $answer === 404 ? 'resource_missing' : null]]), $answer, []]
            : [json_encode($answer), 200, []];
    }
}
