/**
 * Scroll-linked motion, all driven by one passive scroll listener and requestAnimationFrame.
 *
 *   data-parallax="0.3"   background layer of a first-screen section: drifts down at a fraction of the
 *                         scroll speed as the section scrolls away (needs overflow-hidden on the parent)
 *   data-scroll-fade      fades and lifts the element as its section scrolls out of view (hero copy)
 *   data-scroll-fill      scaleY 0 to 1 as its parent list scrolls through the viewport (timeline line)
 *
 * Nothing runs for visitors who prefer reduced motion.
 */
export default function initMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const parallax = [...document.querySelectorAll('[data-parallax]')];
    const fades = [...document.querySelectorAll('[data-scroll-fade]')];
    const fills = [...document.querySelectorAll('[data-scroll-fill]')];

    if (! parallax.length && ! fades.length && ! fills.length) return;

    let ticking = false;

    const update = () => {
        ticking = false;
        const vh = window.innerHeight;

        parallax.forEach((el) => {
            const box = el.parentElement.getBoundingClientRect();
            if (box.bottom < 0 || box.top > vh) return;
            const speed = parseFloat(el.dataset.parallax) || 0.3;
            // Only once the section starts leaving the top, so the layer never opens a gap at the bottom.
            el.style.transform = `translate3d(0, ${(Math.max(-box.top, 0) * speed).toFixed(1)}px, 0)`;
        });

        fades.forEach((el) => {
            const box = el.closest('section').getBoundingClientRect();
            const p = Math.min(Math.max(-box.top / (box.height * 0.65), 0), 1);
            el.style.opacity = (1 - p).toFixed(3);
            el.style.transform = `translate3d(0, ${(p * 60).toFixed(1)}px, 0)`;
        });

        fills.forEach((el) => {
            const box = el.parentElement.getBoundingClientRect();
            const p = Math.min(Math.max((vh * 0.65 - box.top) / box.height, 0), 1);
            el.style.transform = `scaleY(${p.toFixed(4)})`;
        });
    };

    const request = () => {
        if (! ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request, { passive: true });
    update();
}
