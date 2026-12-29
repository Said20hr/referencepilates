{{-- An image an admin can replace on the page. "web" names the light copies of the default photo
     (public/guest/img/web/<name>-<width>.webp); they are not used once the image has been replaced. --}}
@props(['key', 'src', 'web' => null, 'widths' => [800, 1600]])
@php
    $stored = \App\Models\SiteContent::valueFor($key);
    $url = $stored ? asset('storage/'.$stored) : ($web ? asset("guest/img/web/{$web}-".end($widths).'.webp') : $src);
    $srcset = ! $stored && $web ? collect($widths)->map(fn ($w) => asset("guest/img/web/{$web}-{$w}.webp")." {$w}w")->implode(', ') : null;
@endphp
<img src="{{ $url }}" @if($srcset) srcset="{{ $srcset }}" @endif @if(\App\Support\SiteEditor::canEdit()) data-rp-edit-img="{{ $key }}" @endif {{ $attributes->except($srcset ? [] : ['sizes'])->merge(['decoding' => 'async']) }}>
