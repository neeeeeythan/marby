/**
 * Hero image carousel: crossfade, prev/next, dots with a timer bar, autoplay with pause.
 * Autoplay is off for visitors who prefer reduced motion.
 *
 * Only the first slide image is in the HTML (src). The others carry data-src and are
 * fetched after the page has loaded, so they never compete with the first paint.
 */
export default (count = 0, interval = 5000) => ({
    count,
    current: 0,
    playing: false,
    hovered: false,
    timer: null,
    interval,
    // Bumped whenever the countdown restarts, so the active dot's timer bar restarts with it.
    tick: 0,

    init() {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.playing = count > 1 && ! reduced;
        this.schedule();

        document.addEventListener('visibilitychange', () => this.schedule());

        const warm = () => (window.requestIdleCallback || setTimeout)(() => this.load(1));
        document.readyState === 'complete' ? warm() : window.addEventListener('load', warm, { once: true });
    },

    load(index) {
        const img = this.$root.querySelector(`img[data-slide="${(index + this.count) % this.count}"][data-src]`);
        if (img) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
        }
    },

    schedule() {
        clearInterval(this.timer);

        if (this.running()) {
            this.tick++;
            this.timer = setInterval(() => this.next(false), interval);
        }
    },

    running() {
        return this.playing && ! this.hovered && ! document.hidden;
    },

    go(index, userAction = true) {
        this.current = (index + this.count) % this.count;
        this.load(this.current);
        this.load(this.current + 1);
        this.tick++;

        if (userAction) {
            this.schedule();
        }
    },

    next(userAction = true) {
        this.go(this.current + 1, userAction);
    },

    prev() {
        this.go(this.current - 1);
    },

    toggle() {
        this.playing = ! this.playing;
        this.schedule();
    },

    hold(state) {
        this.hovered = state;
        this.schedule();
    },

    // Touch swipe
    touchX: null,
    touchStart(event) {
        this.touchX = event.changedTouches[0].clientX;
    },
    touchEnd(event) {
        if (this.touchX === null) return;
        const dx = event.changedTouches[0].clientX - this.touchX;
        this.touchX = null;
        if (Math.abs(dx) > 40) {
            dx < 0 ? this.next() : this.prev();
        }
    },
});
