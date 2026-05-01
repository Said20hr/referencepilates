{{-- SortableJS (Filament ships Sortable globally via Alpine — use the CDN as fallback) --}}
@once
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
        <script>
            function initSortable(el, wireId) {
                if (!el || el._sortable) return;
                el._sortable = Sortable.create(el, {
                    animation: 150,
                    handle: '.drag-handle',
                    group: { name: 'categories', pull: false, put: false },
                    onEnd(evt) {
                        const ids = [...evt.to.querySelectorAll(':scope > [data-node-id]')]
                            .map(n => parseInt(n.dataset.nodeId));
                        Livewire.find(wireId).call('reorder', ids);
                    },
                });
            }
        </script>
    @endpush
@endonce

<div class="space-y-4" x-data>

    {{-- ── Toolbar ─────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-500 font-semibold">
            {{ $roots->count() }} catégorie{{ $roots->count() > 1 ? 's' : '' }} racine{{ $roots->count() > 1 ? 's' : '' }}
        </p>
        <div class="flex items-center gap-2">
            <button wire:click="expandAll"
                    class="text-xs font-bold text-teal-600 hover:text-teal-800 transition-colors px-3 py-1.5
                           rounded-lg border border-teal-200 bg-teal-50 hover:bg-teal-100">
                Tout développer
            </button>
            <button wire:click="collapseAll"
                    class="text-xs font-bold text-gray-500 hover:text-gray-700 transition-colors px-3 py-1.5
                           rounded-lg border border-gray-200 bg-gray-50 hover:bg-gray-100">
                Tout réduire
            </button>
        </div>
    </div>

    {{-- ── Root list ───────────────────────────────────────────── --}}
    <div id="sortable-root-{{ $this->getId() }}"
         x-init="initSortable($el, '{{ $this->getId() }}')"
         class="space-y-2">
        @foreach($roots as $category)
            @include('livewire.admin.category-node', [
                'category' => $category,
                'depth'    => 0,
            ])
        @endforeach
    </div>

    {{-- ── Empty state ─────────────────────────────────────────── --}}
    @if($roots->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18"/>
                </svg>
            </div>
            <p class="text-sm font-bold text-gray-600">Aucune catégorie</p>
            <p class="text-xs text-gray-400 mt-1">Créez votre première catégorie pour commencer.</p>
        </div>
    @endif

    {{-- ── Move modal ──────────────────────────────────────────── --}}
    @if($showMoveModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center"
             style="background:rgba(0,0,0,0.4); backdrop-filter:blur(4px)">
            <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 w-full max-w-md p-6">
                <p class="text-sm font-black text-gray-800 mb-5">Déplacer vers…</p>

                <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">
                    Catégorie parente
                </label>
                <select wire:model="moveTargetParentId"
                        class="w-full text-sm py-2.5 px-4 border border-gray-200 rounded-xl
                               text-gray-700 bg-white focus:outline-none focus:ring-2
                               focus:ring-teal-400 focus:border-transparent">
                    <option value="">— Racine (aucun parent) —</option>
                    @foreach($moveOptions as $id => $label)
                        <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <button wire:click="closeMoveModal"
                            class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100
                                   hover:bg-gray-200 rounded-xl transition-colors">
                        Annuler
                    </button>
                    <button wire:click="confirmMove"
                            class="px-4 py-2 text-sm font-bold text-white bg-teal-600
                                   hover:bg-teal-700 rounded-xl transition-colors">
                        Confirmer
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
