/**
 * FAQ chat box: greeting, quick-reply buttons, canned answers with optional link buttons.
 * No live chat and no AI. Data comes from the page (#faq-chat-data).
 * The conversation is kept in sessionStorage so it survives moving between pages.
 */
const STORE = 'marby-faq-chat';
const TEASER_SEEN = 'marby-faq-chat-teaser';

export default () => ({
    open: false,
    typing: false,
    greeting: '',
    faqs: [],
    messages: [],
    teaser: false,
    nextId: 1,
    reducedMotion: false,

    init() {
        const el = document.getElementById('faq-chat-data');
        const data = el ? JSON.parse(el.textContent) : {};
        this.greeting = data.greeting || 'Hi! How can we help you today?';
        this.faqs = data.faqs || [];
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        try {
            const saved = JSON.parse(sessionStorage.getItem(STORE) || 'null');
            if (saved?.messages?.length) {
                this.messages = saved.messages;
                this.nextId = Math.max(...this.messages.map((m) => m.id)) + 1;
            }
        } catch {
            // storage blocked or corrupt: start fresh
        }

        // A small "Need help?" bubble, once per visit.
        if (! sessionStorage.getItem(TEASER_SEEN) && this.messages.length === 0) {
            setTimeout(() => {
                if (! this.open) this.teaser = true;
            }, 6000);
        }

        this.$watch('messages', () => this.save());
    },

    get idle() {
        return ! this.typing && this.messages.length > 0;
    },

    toggle() {
        this.open ? this.close() : this.show();
    },

    show() {
        this.open = true;
        this.dismissTeaser();

        if (this.messages.length === 0) {
            this.botSay({ text: this.greeting });
        }

        this.$nextTick(() => {
            this.scrollDown();
            this.$refs.panel?.focus({ preventScroll: true });
        });
    },

    close() {
        this.open = false;
        this.$nextTick(() => this.$refs.launcher?.focus({ preventScroll: true }));
    },

    dismissTeaser() {
        this.teaser = false;
        try {
            sessionStorage.setItem(TEASER_SEEN, '1');
        } catch {}
    },

    ask(faq) {
        if (this.typing) return;

        this.push({ from: 'user', text: faq.question });
        this.botSay({ text: faq.answer, link: faq.link });
    },

    restart() {
        this.messages = [];
        this.botSay({ text: this.greeting });
    },

    botSay({ text, link = null }) {
        this.typing = true;
        this.scrollDown();

        const delay = this.reducedMotion ? 200 : Math.min(500 + text.length * 10, 1500);

        setTimeout(() => {
            this.typing = false;
            this.push({ from: 'bot', text, link });
        }, delay);
    },

    push(message) {
        this.messages.push({ id: this.nextId++, ...message });
        this.scrollDown();
    },

    /**
     * Keep the latest exchange in view. The quick replies reappear after an answer and shrink
     * the log, so wait a frame for layout, then show the last question at the top
     * (or simply the bottom when everything fits).
     */
    scrollDown() {
        this.$nextTick(() => requestAnimationFrame(() => {
            const log = this.$refs.log;
            if (! log) return;

            const users = log.querySelectorAll('[data-from="user"]');
            const lastUser = users[users.length - 1];
            const bottom = log.scrollHeight - log.clientHeight;
            const top = lastUser ? Math.min(bottom, lastUser.offsetTop - 12) : bottom;

            log.scrollTo({ top, behavior: this.reducedMotion ? 'auto' : 'smooth' });
        }));
    },

    save() {
        try {
            sessionStorage.setItem(STORE, JSON.stringify({ messages: this.messages.slice(-40) }));
        } catch {}
    },
});
