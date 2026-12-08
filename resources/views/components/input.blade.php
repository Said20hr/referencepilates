@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => '
border border-[#F2F2F2] bg-[#fbf9f6] focus:ring-opacity-50 rounded-sm focus:ring-slate-200 rounded-[12px] py-2']) !!}>
