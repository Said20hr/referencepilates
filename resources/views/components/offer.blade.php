{{-- Price, trial and card conditions in the same words everywhere (Plan::offer). --}}
@props(['dark' => false])
<div {{ $attributes->class(['rp-offer', 'rp-offer--dark' => $dark]) }}>
    <p class="rp-offer__main">{{ \App\Models\Plan::offer(auth()->user()) }}</p>
    <p class="rp-offer__note">{{ \App\Models\Plan::cardNotice(auth()->user()) }}</p>
</div>
