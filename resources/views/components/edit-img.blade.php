@props(['key', 'src'])
@php
    $stored = \App\Models\SiteContent::valueFor($key);
    $url = $stored ? asset('storage/'.$stored) : $src;
@endphp
<img src="{{ $url }}" @if(\App\Support\SiteEditor::canEdit()) data-rp-edit-img="{{ $key }}" @endif {{ $attributes }}>
