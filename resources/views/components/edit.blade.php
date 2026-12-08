@props(['key'])
@php
    $stored = \App\Models\SiteContent::valueFor($key);
    $html = $stored !== null ? $stored : trim($slot);
@endphp
@if(\App\Support\SiteEditor::canEdit())<span data-rp-edit="{{ $key }}">{!! $html !!}</span>@else{!! $html !!}@endif
