{{-- In-place editor for admins on the public pages. Loaded only for role 1. --}}
<style>
    .rpe-fab { position:fixed; right:22px; bottom:22px; z-index:9998; display:flex; align-items:center; gap:.55rem; padding:.85rem 1.25rem; border-radius:999px; background:#2a2420; color:#fff; font:600 14px/1 Manrope, system-ui, sans-serif; box-shadow:0 14px 34px -12px rgba(0,0,0,.55); cursor:pointer; border:0; transition:transform .2s ease; }
    .rpe-fab:hover { transform:translateY(-2px); }
    .rpe-fab svg { width:16px; height:16px; }
    .rpe-bar { position:fixed; left:50%; bottom:22px; transform:translate(-50%, 140%); z-index:9999; display:flex; align-items:center; gap:.6rem; padding:.55rem .6rem .55rem 1.1rem; border-radius:999px; background:#2a2420; color:#fff; font:500 13px/1.2 Manrope, system-ui, sans-serif; box-shadow:0 18px 40px -14px rgba(0,0,0,.6); transition:transform .35s cubic-bezier(.16,1,.3,1); white-space:nowrap; max-width:calc(100vw - 24px); }
    body.rp-editing .rpe-bar { transform:translate(-50%, 0); }
    body.rp-editing .rpe-fab { display:none; }
    .rpe-bar b { font-weight:700; }
    .rpe-bar small { color:rgba(255,255,255,.6); }
    .rpe-btn { border:0; border-radius:999px; padding:.6rem 1rem; font:600 13px/1 Manrope, system-ui, sans-serif; cursor:pointer; }
    .rpe-btn--save { background:#c8a96a; color:#1f1a16; }
    .rpe-btn--save:disabled { opacity:.45; cursor:default; }
    .rpe-btn--ghost { background:rgba(255,255,255,.1); color:#fff; }
    .rpe-btn--ghost:disabled { opacity:.35; cursor:default; }
    body.rp-editing [data-rp-edit] { outline:1.5px dashed rgba(200,169,106,.9); outline-offset:3px; border-radius:3px; cursor:text; transition:outline-color .2s ease, background .2s ease; }
    body.rp-editing [data-rp-edit]:hover { outline-color:#3f7d74; background:rgba(144,205,197,.12); }
    body.rp-editing [data-rp-edit]:focus { outline:2px solid #3f7d74; background:rgba(144,205,197,.18); }
    body.rp-editing [data-rp-edit].rpe-dirty { outline-color:#c8a96a; }
    body.rp-editing [data-rp-edit-img] { outline:2px dashed rgba(63,125,116,.8); outline-offset:-2px; cursor:pointer; }
    body.rp-editing [data-rp-edit-img]:hover { filter:brightness(.85); }
    body.rp-editing [data-rp-edit-img].rpe-dirty { outline-color:#c8a96a; }
    /* Decorative layers over images must let clicks through while editing. */
    body.rp-editing .rp-grain, body.rp-editing .rpv-hero__shade, body.rp-editing .rpv-reel__shade, body.rp-editing [class*="overlay"], body.rp-editing .bg-black\/55 { pointer-events:none; }
    body.rp-editing .sr, body.rp-editing .rpv-reveal { opacity:1 !important; transform:none !important; }
    .rpe-tip { position:fixed; z-index:9999; pointer-events:none; padding:.4rem .65rem; border-radius:8px; background:#2a2420; color:#fff; font:600 12px/1 Manrope, system-ui, sans-serif; opacity:0; transition:opacity .15s ease; }
    .rpe-toast { position:fixed; left:50%; top:24px; transform:translate(-50%, -150%); z-index:10000; padding:.8rem 1.2rem; border-radius:12px; background:#3f7d74; color:#fff; font:600 14px/1.2 Manrope, system-ui, sans-serif; box-shadow:0 14px 30px -12px rgba(0,0,0,.45); transition:transform .35s cubic-bezier(.16,1,.3,1); }
    .rpe-toast.is-error { background:#b4442f; }
    .rpe-toast.is-on { transform:translate(-50%, 0); }
    @media (max-width:640px){ .rpe-bar small { display:none; } }
</style>

<button type="button" class="rpe-fab" id="rpe-fab" title="Vous pouvez aussi double-cliquer sur un texte">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>
    Modifier la page
</button>

<div class="rpe-bar" id="rpe-bar" role="toolbar" aria-label="Modification de la page">
    <span><b id="rpe-count">0</b> modification(s) <small>· cliquez sur un texte ou une image</small></span>
    <button type="button" class="rpe-btn rpe-btn--ghost" id="rpe-reset" disabled title="Remettre le texte ou l'image d'origine pour l'élément sélectionné">Texte d'origine</button>
    <button type="button" class="rpe-btn rpe-btn--ghost" id="rpe-cancel">Annuler</button>
    <button type="button" class="rpe-btn rpe-btn--save" id="rpe-save" disabled>Enregistrer</button>
</div>
<div class="rpe-tip" id="rpe-tip"></div>
<div class="rpe-toast" id="rpe-toast"></div>
<input type="file" id="rpe-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>

<script>
(function () {
    'use strict';
    const body = document.body;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const fab = document.getElementById('rpe-fab'), count = document.getElementById('rpe-count');
    const btnSave = document.getElementById('rpe-save'), btnCancel = document.getElementById('rpe-cancel'), btnReset = document.getElementById('rpe-reset');
    const tip = document.getElementById('rpe-tip'), toast = document.getElementById('rpe-toast'), file = document.getElementById('rpe-file');
    const texts = () => [...document.querySelectorAll('[data-rp-edit]')];
    const imgs = () => [...document.querySelectorAll('[data-rp-edit-img]')];

    const original = new Map();   // element -> html or src at page load
    const changes = { texts: {}, images: {}, reset: new Set() };
    let editing = false, current = null, imgTarget = null;

    texts().forEach(el => original.set(el, el.innerHTML));
    imgs().forEach(el => original.set(el, el.getAttribute('src')));

    function say(msg, error) {
        toast.textContent = msg; toast.classList.toggle('is-error', !!error); toast.classList.add('is-on');
        clearTimeout(say.t); say.t = setTimeout(() => toast.classList.remove('is-on'), 2600);
    }
    function refresh() {
        const n = Object.keys(changes.texts).length + Object.keys(changes.images).length + changes.reset.size;
        count.textContent = n; btnSave.disabled = n === 0;
        btnReset.disabled = !current;
    }
    function start(focusEl) {
        if (editing) { focusEl?.focus(); return; }
        editing = true; body.classList.add('rp-editing');
        texts().forEach(el => { el.contentEditable = 'true'; el.spellcheck = true; });
        if (focusEl) { focusEl.focus(); }
        refresh();
    }
    function stop() {
        editing = false; body.classList.remove('rp-editing'); current = null;
        texts().forEach(el => { el.removeAttribute('contenteditable'); el.classList.remove('rpe-dirty'); });
        imgs().forEach(el => el.classList.remove('rpe-dirty'));
        tip.style.opacity = 0;
    }
    function cancel() {
        texts().forEach(el => { if (original.has(el)) el.innerHTML = original.get(el); });
        imgs().forEach(el => { if (original.has(el)) el.setAttribute('src', original.get(el)); });
        changes.texts = {}; changes.images = {}; changes.reset.clear();
        stop(); refresh();
    }

    fab.addEventListener('click', () => start());
    btnCancel.addEventListener('click', cancel);

    // Double-click any editable text to start right there.
    document.addEventListener('dblclick', e => {
        const el = e.target.closest('[data-rp-edit]');
        if (el && !editing) { e.preventDefault(); start(el); }
    });

    // While editing, links and buttons around texts must not navigate.
    document.addEventListener('click', e => {
        if (!editing) return;
        if (e.target.closest('.rpe-bar, .rpe-fab')) return;
        const img = e.target.closest('[data-rp-edit-img]');
        if (img) { e.preventDefault(); e.stopPropagation(); imgTarget = img; file.value = ''; file.click(); return; }
        if (e.target.closest('[data-rp-edit]') || e.target.closest('a, button')) { e.preventDefault(); }
    }, true);

    document.addEventListener('focusin', e => {
        const el = e.target.closest?.('[data-rp-edit]');
        if (el && editing) { current = el; refresh(); }
    });

    document.addEventListener('input', e => {
        const el = e.target.closest?.('[data-rp-edit]');
        if (!el || !editing) return;
        const key = el.dataset.rpEdit;
        changes.texts[key] = el.innerHTML; changes.reset.delete(key);
        el.classList.add('rpe-dirty');
        // Same block shown twice on the page: keep both in step.
        texts().forEach(o => { if (o !== el && o.dataset.rpEdit === key) o.innerHTML = el.innerHTML; });
        refresh();
    });

    document.addEventListener('keydown', e => {
        const el = e.target.closest?.('[data-rp-edit]');
        if (!el || !editing) return;
        if (e.key === 'Enter') { e.preventDefault(); document.execCommand('insertLineBreak'); }
        if (e.key === 'Escape') { el.blur(); }
    });

    // Paste as plain text so no outside styles come in.
    document.addEventListener('paste', e => {
        if (!editing || !e.target.closest?.('[data-rp-edit]')) return;
        e.preventDefault();
        document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
    });

    btnReset.addEventListener('click', () => {
        if (!current) return;
        const key = current.dataset.rpEdit;
        delete changes.texts[key]; changes.reset.add(key);
        current.classList.add('rpe-dirty');
        say("Le texte d'origine reviendra après l'enregistrement");
        refresh();
    });

    // Images: pick a file, upload it right away, save the choice with the rest.
    file.addEventListener('change', async () => {
        if (!file.files[0] || !imgTarget) return;
        const fd = new FormData(); fd.append('image', file.files[0]);
        say('Envoi de l\'image…');
        try {
            const r = await fetch(@json(route('site-content.upload')), { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: fd });
            if (!r.ok) throw new Error(r.status === 422 ? 'Image refusée (jpg, png, webp, 8 Mo max)' : 'Envoi impossible');
            const data = await r.json();
            const key = imgTarget.dataset.rpEditImg;
            imgs().forEach(o => { if (o.dataset.rpEditImg === key) { o.setAttribute('src', data.url); o.removeAttribute('srcset'); o.classList.add('rpe-dirty'); } });
            changes.images[key] = data.path; changes.reset.delete(key);
            say('Image prête, pensez à enregistrer');
            refresh();
        } catch (err) { say(err.message, true); }
    });

    // Tooltip on images while editing.
    document.addEventListener('mousemove', e => {
        if (!editing) return;
        const img = e.target.closest?.('[data-rp-edit-img]');
        tip.style.opacity = img ? 1 : 0;
        if (img) { tip.textContent = "Cliquer pour changer l'image"; tip.style.left = (e.clientX + 14) + 'px'; tip.style.top = (e.clientY + 14) + 'px'; }
    });

    btnSave.addEventListener('click', async () => {
        btnSave.disabled = true; btnSave.textContent = 'Enregistrement…';
        try {
            const r = await fetch(@json(route('site-content.save')), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({ texts: changes.texts, images: changes.images, reset: [...changes.reset] }),
            });
            if (!r.ok) throw new Error('Enregistrement impossible (' + r.status + ')');
            const hadReset = changes.reset.size > 0;
            texts().forEach(el => original.set(el, el.innerHTML));
            imgs().forEach(el => original.set(el, el.getAttribute('src')));
            changes.texts = {}; changes.images = {}; changes.reset.clear();
            stop(); say('Modifications enregistrées');
            if (hadReset) setTimeout(() => location.reload(), 700);
        } catch (err) { say(err.message, true); }
        btnSave.textContent = 'Enregistrer'; refresh();
    });

    window.addEventListener('beforeunload', e => {
        if (!btnSave.disabled) { e.preventDefault(); e.returnValue = ''; }
    });
})();
</script>
