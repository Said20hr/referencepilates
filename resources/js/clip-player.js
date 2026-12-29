/**
 * Player window of the free extracts (public/partials/clip-lightbox).
 * Any element with data-open-clip="group" data-index="n" opens it. A file is only
 * downloaded when a visitor asks to play it, and only one plays at a time.
 */
const STALL_MS = 20000; // no data at all for this long: offer to retry instead of waiting for ever

export function initClipPlayer() {
    const box = document.getElementById('rp-clipbox');
    const data = document.getElementById('rp-clipbox-data');
    if (!box || !data) return;

    const groups = JSON.parse(data.textContent);
    const video = box.querySelector('video');
    const $ = (name) => box.querySelector(`[data-player-${name}]`);
    const [closeBtn, prevBtn, nextBtn, retryBtn] = ['close', 'prev', 'next', 'retry'].map($);

    let group = null;
    let index = 0;
    let opener = null;
    let paused = []; // background videos to resume afterwards
    let stall = null;
    let received = 0; // seconds of film downloaded so far
    let closing = null;

    const isOpen = () => box.classList.contains('is-open');

    function setState(state, restart = false) { // loading | ready | error
        if (!isOpen()) return;
        // Already waiting: keep the running timer, or a dead connection would load for ever.
        if (state === 'loading' && !restart && box.dataset.state === 'loading') return;
        clearTimeout(stall);
        box.dataset.state = state;
        $('status').textContent = state === 'loading' ? 'Chargement de la vidéo…' : '';
        if (state === 'loading') stall = setTimeout(() => setState('error'), STALL_MS);
        if (state === 'error') { video.pause(); retryBtn.focus(); }
    }

    /** Drop the current file: stops playback and cancels its download. */
    function unload() {
        clearTimeout(stall);
        video.pause();
        video.removeAttribute('src');
        video.load();
    }

    function load() {
        const clip = groups[group]?.clips[index];
        if (!clip) return;
        const last = groups[group].clips.length - 1;

        unload();
        $('kicker').textContent = `${groups[group].name} · extrait ${index + 1}/${last + 1}`;
        $('title').textContent = clip.title;
        $('meta').textContent = [clip.coach && `Avec ${clip.coach}`, clip.level && `Niveau ${clip.level.toLowerCase()}`, clip.duration].filter(Boolean).join(' · ');
        prevBtn.disabled = index === 0;
        nextBtn.disabled = index >= last;
        if (document.activeElement?.disabled || document.activeElement === document.body) closeBtn.focus();

        received = 0;
        setState('loading', true);
        if (!clip.src) { setState('error'); return; }
        if (clip.poster) video.poster = clip.poster; else video.removeAttribute('poster');
        video.muted = !clip.sound;
        video.src = clip.src;
        video.play().catch((e) => {
            // Autoplay refused by the browser: the file is fine, the visitor presses play.
            // AbortError only means that another extract was chosen. Real failures arrive as "error".
            if (e.name === 'NotAllowedError') setState('ready');
        });
    }

    function step(by) {
        const next = index + by;
        if (next < 0 || next >= groups[group].clips.length) return;
        index = next;
        load();
    }

    function open(id, i) {
        if (!groups[id]?.clips[i]) return;
        clearTimeout(closing);
        group = id; index = i; opener = document.activeElement;

        paused = [...document.querySelectorAll('video')].filter((v) => v !== video && !v.paused);
        paused.forEach((v) => v.pause());

        const root = document.documentElement;
        const bar = window.innerWidth - root.clientWidth;
        root.style.overflow = 'hidden';
        root.style.paddingRight = bar ? `${bar}px` : '';

        box.hidden = false;
        box.classList.add('is-open');
        requestAnimationFrame(() => box.classList.add('is-visible'));
        closeBtn.focus();
        load();
    }

    function close() {
        if (!isOpen()) return;
        if (document.fullscreenElement) document.exitFullscreen().catch(() => {});
        unload();
        box.classList.remove('is-open', 'is-visible');
        document.documentElement.style.overflow = '';
        document.documentElement.style.paddingRight = '';
        closing = setTimeout(() => { box.hidden = true; }, 250);
        paused.forEach((v) => v.play().catch(() => {}));
        opener?.focus?.({ preventScroll: true });
    }

    /* Media events */
    ['playing', 'canplay', 'loadeddata'].forEach((name) => video.addEventListener(name, () => setState('ready')));
    ['waiting', 'stalled'].forEach((name) => video.addEventListener(name, () => {
        if (video.src && box.dataset.state !== 'error' && video.readyState < 3) setState('loading');
    }));
    // Data is still arriving: a slow connection is not an error.
    video.addEventListener('progress', () => {
        const end = video.buffered.length ? video.buffered.end(video.buffered.length - 1) : 0;
        if (box.dataset.state === 'loading' && end > received) { received = end; setState('loading', true); }
    });
    video.addEventListener('error', () => { if (video.getAttribute('src')) setState('error'); });
    video.addEventListener('contextmenu', (e) => e.preventDefault());

    /* Controls */
    document.addEventListener('click', (e) => {
        const card = e.target.closest?.('[data-open-clip]');
        if (card) open(card.dataset.openClip, parseInt(card.dataset.index, 10) || 0);
    });
    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', () => step(-1));
    nextBtn.addEventListener('click', () => step(1));
    retryBtn.addEventListener('click', () => { closeBtn.focus(); load(); });
    box.addEventListener('click', (e) => { if (e.target === box) close(); });

    document.addEventListener('keydown', (e) => {
        if (!isOpen()) return;
        if (e.key === 'Escape') { e.preventDefault(); close(); return; }

        // On the video itself the arrows move inside the film, as visitors expect.
        if (e.target !== video && e.key === 'ArrowRight') step(1);
        if (e.target !== video && e.key === 'ArrowLeft') step(-1);

        if (e.key === 'Tab') {
            const stops = [...box.querySelectorAll('a[href], button:not(:disabled), video')].filter((el) => el.offsetParent !== null);
            const first = stops[0], last = stops[stops.length - 1];
            if (!box.contains(document.activeElement)) { e.preventDefault(); first.focus(); }
            else if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
}
