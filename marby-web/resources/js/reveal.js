/**
 * Scroll reveal: elements with [data-reveal] fade/slide in when they enter the viewport.
 * Children of [data-reveal-stagger] reveal one after another.
 * Visitors who prefer reduced motion (or old browsers) see everything immediately.
 */
export default function initReveal() {
    window.__revealReady = true;

    const root = document.documentElement;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Stagger: give each child a delay based on its position (wraps every 6 so long lists stay snappy).
    document.querySelectorAll('[data-reveal-stagger]').forEach((parent) => {
        const step = Number(parent.dataset.revealStagger) || 90;
        [...parent.children].forEach((child, i) => {
            if (! child.hasAttribute('data-reveal')) child.setAttribute('data-reveal', '');
            child.style.setProperty('--reveal-delay', `${(i % 6) * step}ms`);
        });
    });

    const items = document.querySelectorAll('[data-reveal]');

    if (reduced || ! ('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

    items.forEach((el) => observer.observe(el));
    root.classList.add('reveal-ready');
}
