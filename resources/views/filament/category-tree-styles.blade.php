{{-- Brighter, airier category tree (admin > Catégories). Scoped to that page by the render hook. --}}
<style>
    .filament-tree-component { --ct-teal:#3f7d74; --ct-teal-l:#90cdc5; --ct-gold:#c8a96a; --ct-ink:#2a2420; --ct-sand:#f7f2ec; }
    .filament-tree-component .dd-list { display:flex; flex-direction:column; gap:.7rem; }
    .filament-tree-component .dd-list .dd-list { margin-top:.7rem; padding-left:1.6rem; position:relative; }
    .filament-tree-component .dd-list .dd-list::before { content:""; position:absolute; left:.7rem; top:0; bottom:1.2rem; width:2px; border-radius:2px; background:linear-gradient(var(--ct-teal-l), rgba(144,205,197,.15)); }
    .filament-tree-component .dd-item { margin:0 !important; }
    .filament-tree-component .dd-collapsed > .dd-list, .filament-tree-component .dd-list.hidden { display:none !important; }
    .filament-tree-component .dd-handle {
        min-height:68px; padding:.7rem 1rem .7rem .6rem !important; border-radius:16px !important;
        background:#fff !important; border:1px solid rgba(42,36,32,.08) !important;
        box-shadow:0 1px 2px rgba(42,36,32,.04), 0 10px 24px -18px rgba(42,36,32,.35);
        transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        position:relative; overflow:hidden;
    }
    .filament-tree-component .dd-handle:hover { transform:translateY(-1px); border-color:rgba(63,125,116,.35) !important; box-shadow:0 16px 30px -18px rgba(63,125,116,.45); }
    /* Top-level rows get a colored accent bar */
    .filament-tree-component > div > .dd > .dd-list > .dd-item > .dd-handle::before,
    .filament-tree-component .dd > .dd-list > .dd-item > .dd-handle::before { content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:linear-gradient(180deg, var(--ct-teal), var(--ct-teal-l)); }
    .filament-tree-component .dd > .dd-list > .dd-item:nth-child(3n+2) > .dd-handle::before { background:linear-gradient(180deg, var(--ct-gold), #e6d3a8); }
    .filament-tree-component .dd > .dd-list > .dd-item:nth-child(3n+3) > .dd-handle::before { background:linear-gradient(180deg, #b8735a, #e3b6a2); }
    .filament-tree-component .dd-list .dd-list .dd-handle { min-height:56px; background:var(--ct-sand) !important; box-shadow:none; }
    .filament-tree .dd-item .dd-handle { height:auto !important; margin-bottom:0 !important; }
    .filament-tree .dd-item .dd-content { flex:1; min-width:0; align-items:center; gap:.5rem; }
    .filament-tree .dd-item .dd-content > .tree-item-display { max-width:none !important; flex:1; min-width:0; margin-left:.4rem; }
    .filament-tree .dd-item .dd-content > .tree-item-display .item-content-ctn { max-width:none !important; }
    .filament-tree .dd-item .dd-handle > button { height:auto !important; align-self:stretch; border:0 !important; background:transparent !important; }
    .filament-tree-component .dd-handle > button { color:#b3a89f; border-radius:10px; padding:.35rem; }
    .filament-tree-component .dd-handle > button:hover { color:var(--ct-teal); background:rgba(63,125,116,.08); }
    .filament-tree-component .tree-item-display { gap:.9rem; align-items:center; }
    .filament-tree-component .tree-item-display .icon-ctn { width:40px; height:40px; flex:none; border-radius:12px; display:grid; place-items:center; background:rgba(63,125,116,.1); color:var(--ct-teal); }
    .filament-tree-component .tree-item-display .icon-ctn svg { width:20px; height:20px; }
    .filament-tree-component .item-content-ctn { display:flex; flex-direction:column; gap:.35rem; }
    .filament-tree-component .item-title { font-size:.98rem !important; font-weight:600 !important; color:var(--ct-ink); letter-spacing:-.005em; }
    .filament-tree-component .dd-list .dd-list .item-title { font-size:.9rem !important; font-weight:500 !important; }
    .rp-chips { display:flex; flex-wrap:wrap; gap:.35rem; }
    .rp-chip { display:inline-flex; align-items:center; padding:.18rem .6rem; border-radius:999px; font-size:.72rem; font-weight:600; line-height:1.4; }
    .rp-chip--teal { background:rgba(63,125,116,.12); color:#2f6a62; }
    .rp-chip--gold { background:rgba(200,169,106,.18); color:#8a6d33; }
    .rp-chip--muted { background:rgba(42,36,32,.06); color:#8a7f77; }
    .filament-tree-component .dd-item-btns button { width:30px; height:30px; border-radius:50%; display:grid; place-items:center; color:#8a7f77; transition:background .2s ease; }
    .filament-tree-component .dd-item-btns button.hidden { display:none; }
    .filament-tree-component .dd-item-btns button:hover { background:rgba(63,125,116,.1); color:var(--ct-teal); }
    .filament-tree-component .fi-tree-actions-ctn { gap:.25rem; display:flex; align-items:center; }
    .filament-tree-component .fi-tree-actions-ctn .fi-icon-btn { width:36px; height:36px; border-radius:12px; transition:background .2s ease; }
    .filament-tree-component .fi-tree-actions-ctn .fi-icon-btn:hover { background:rgba(63,125,116,.1); }
    .filament-tree-component .nestable-menu { padding-bottom:1rem; margin-bottom:.5rem; border-bottom:1px dashed rgba(42,36,32,.1); }
    .filament-tree-component .dd-placeholder { border-radius:16px !important; border:2px dashed var(--ct-teal-l) !important; background:rgba(144,205,197,.12) !important; min-height:60px; }

    /* Dark mode */
    .dark .filament-tree-component .dd-handle { background:#1f1c1a !important; border-color:rgba(255,255,255,.08) !important; box-shadow:0 10px 24px -18px rgba(0,0,0,.8); }
    .dark .filament-tree-component .dd-handle:hover { border-color:rgba(144,205,197,.4) !important; }
    .dark .filament-tree-component .dd-list .dd-list .dd-handle { background:#272320 !important; }
    .dark .filament-tree-component .item-title { color:#f3ede6; }
    .dark .filament-tree-component .tree-item-display .icon-ctn { background:rgba(144,205,197,.12); color:var(--ct-teal-l); }
    .dark .rp-chip--teal { background:rgba(144,205,197,.14); color:#a9ddd6; }
    .dark .rp-chip--gold { background:rgba(200,169,106,.16); color:#e0c78f; }
    .dark .rp-chip--muted { background:rgba(255,255,255,.06); color:#a89e95; }
    .dark .filament-tree-component .nestable-menu { border-color:rgba(255,255,255,.1); }
</style>
