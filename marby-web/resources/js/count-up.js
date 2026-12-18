/**
 * Numbers marked [data-count-up] count from 0 to their value when scrolled into view.
 * The real number stays in the HTML, so no-JS visitors and search engines see it.
 */
export default function initCountUp() {
    const items = document.querySelectorAll('[data-count-up]');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (! items.length || reduced || ! ('IntersectionObserver' in window)) return;

    const run = (el) => {
        const target = parseInt(el.textContent.replace(/\D/g, ''), 10) || 0;
        const duration = 1600;
        const start = performance.now();

        const tick = (now) => {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(target * eased);
            if (t < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                run(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.6 });

    items.forEach((el) => observer.observe(el));
}
