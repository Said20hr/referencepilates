{{-- Admin top bar: shortcut back to the member area. --}}
<a href="{{ route('dashboard.courses.index') }}"
   class="fi-btn"
   title="Espace client"
   style="display:inline-flex;align-items:center;gap:.4rem;height:2.25rem;padding:0 .85rem;border-radius:.6rem;font-size:.8rem;font-weight:600;color:#fff;background:#3f7d74;margin-inline-end:.5rem;white-space:nowrap;">
    <svg xmlns="http://www.w3.org/2000/svg" style="width:1rem;height:1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <span>Espace client</span>
</a>
