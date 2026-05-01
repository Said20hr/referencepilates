@php
    $isExpanded  = in_array($category->id, $this->expanded);
    $hasChildren = $category->children->isNotEmpty();
    $indent      = $depth * 24; // px left padding per level
@endphp

<div data-node-id="{{ $category->id }}"
     class="rounded-xl border transition-colors duration-150
            {{ $depth === 0 ? 'border-gray-200 bg-white shadow-sm' : 'border-gray-100 bg-gray-50' }}">

    {{-- ── Node row ─────────────────────────────────────────── --}}
    <div class="flex items-center gap-3 px-4 py-3"
         style="padding-left: calc(1rem + {{ $indent }}px)">

        {{-- Drag handle --}}
        <span class="drag-handle shrink-0 cursor-grab text-gray-300 hover:text-gray-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"/>
            </svg>
        </span>

        {{-- Expand toggle --}}
        @if($hasChildren)
            <button wire:click="toggle({{ $category->id }})"
                    class="shrink-0 w-6 h-6 rounded-md bg-gray-100 hover:bg-teal-50
                           flex items-center justify-center transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-3.5 h-3.5 text-gray-500 transition-transform duration-200
                            {{ $isExpanded ? 'rotate-90' : '' }}"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        @else
            <span class="shrink-0 w-6 h-6"></span>
        @endif

        {{-- Icon --}}
        <span class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center
                     {{ $depth === 0 ? 'bg-teal-50 border border-teal-100' : 'bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4 {{ $depth === 0 ? 'text-teal-600' : 'text-gray-400' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
        </span>

        {{-- Name + badges --}}
        <div class="flex-1 min-w-0 flex items-center gap-2 flex-wrap">
            <span class="text-sm font-bold text-gray-900">{{ $category->name }}</span>

            @if($hasChildren)
                <span class="text-xs font-bold bg-teal-50 border border-teal-100 text-teal-700 px-2 py-0.5 rounded-full">
                    {{ $category->children->count() }} sous-catégorie{{ $category->children->count() > 1 ? 's' : '' }}
                </span>
            @endif

            @if($category->hidden)
                <span class="text-xs font-bold bg-amber-50 border border-amber-100 text-amber-600 px-2 py-0.5 rounded-full">
                    Masquée
                </span>
            @endif

            @if($category->closed)
                <span class="text-xs font-bold bg-red-50 border border-red-100 text-red-500 px-2 py-0.5 rounded-full">
                    Fermée
                </span>
            @endif

            <span class="text-xs text-gray-400">·</span>
            <span class="text-xs text-gray-400 font-semibold">ordre {{ $category->order }}</span>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1 shrink-0">
            {{-- Edit --}}
            <a href="{{ \App\Filament\Resources\Categories\CategoryResource::getUrl('edit', ['record' => $category]) }}"
               class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400
                      hover:text-teal-600 hover:bg-teal-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </a>

            {{-- Move --}}
            <button wire:click="openMoveModal({{ $category->id }})"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400
                           hover:text-blue-600 hover:bg-blue-50 transition-colors"
                    title="Déplacer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </button>

            {{-- Delete --}}
            <button wire:click="delete({{ $category->id }})"
                    wire:confirm="Supprimer cette catégorie ? Ses enfants seront rattachés à son parent."
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400
                           hover:text-red-600 hover:bg-red-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ── Children ──────────────────────────────────────────── --}}
    @if($hasChildren && $isExpanded)
        <div class="border-t border-gray-100"
             id="sortable-{{ $category->id }}-{{ $this->getId() }}"
             x-init="initSortable($el, '{{ $this->getId() }}')"
             class="space-y-0">
            @foreach($category->children->sortBy('order') as $child)
                @include('livewire.admin.category-node', [
                    'category' => $child,
                    'depth'    => $depth + 1,
                ])
            @endforeach
        </div>
    @endif
</div>
