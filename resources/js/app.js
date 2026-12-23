import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Count-up for headline balances. The server-rendered number is the source of
// truth: it is restored after the animation and by a safety timer.
(() => {
    const els = document.querySelectorAll('[data-countup]');
    if (!els.length) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    els.forEach((el) => {
        const finalText = el.textContent.trim();
        const target = parseFloat(finalText.replace(/,/g, ''));
        if (!isFinite(target) || reduce) return;
        const fmt = (n) => n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const start = performance.now();
        const dur = 1100;
        const done = () => { el.textContent = finalText; };
        const tick = (t) => {
            const p = Math.min(1, (t - start) / dur);
            if (p >= 1) return done();
            el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        setTimeout(done, dur + 400);
    });
})();
