/**
 * Category modal with a paged product grid and a product detail view.
 *
 * State lives in the URL hash so links can be shared and the phone back button works:
 *   #category/bread              grid of a category
 *   #category/bread/pan-de-sal   product detail
 */
const PREFIX = '#category/';

export default (perSlide = 6) => ({
    catalog: [],
    category: null,
    product: null,
    page: 0,
    depth: 0, // history entries we pushed while the modal is open
    touchX: null,
    opener: null, // element to refocus when the modal closes

    init() {
        const el = document.getElementById('product-catalog');
        this.catalog = el ? JSON.parse(el.textContent) : [];

        this.applyHash();
        window.addEventListener('popstate', () => {
            this.depth = Math.max(0, this.depth - 1);
            this.applyHash();
        });
    },

    get open() {
        return this.category !== null;
    },

    get pages() {
        if (! this.category) return [];
        const items = this.category.products;
        const pages = [];
        for (let i = 0; i < items.length; i += perSlide) {
            pages.push(items.slice(i, i + perSlide));
        }
        return pages;
    },

    // Navigation

    openCategory(slug) {
        this.page = 0;
        this.navigate(PREFIX + slug);
    },

    openProduct(slug) {
        this.navigate(PREFIX + this.category.slug + '/' + slug);
    },

    back() {
        if (this.depth >= 2) {
            history.back();
        } else {
            this.navigate(PREFIX + this.category.slug, true);
        }
    },

    close() {
        if (this.depth > 0) {
            history.go(-this.depth);
        } else {
            history.replaceState(null, '', location.pathname + location.search);
            this.applyHash();
        }
    },

    navigate(hash, replace = false) {
        if (location.hash !== hash) {
            if (replace) {
                history.replaceState(null, '', hash);
            } else {
                history.pushState(null, '', hash);
                this.depth++;
            }
        }
        this.applyHash();
    },

    applyHash() {
        const hash = decodeURIComponent(location.hash);
        const wasOpen = this.open;
        const hadProduct = this.product !== null;

        if (! hash.startsWith(PREFIX)) {
            this.category = null;
            this.product = null;
            this.depth = 0;
            if (wasOpen) this.restoreFocus();
            return;
        }

        const [catSlug, productSlug] = hash.slice(PREFIX.length).split('/');
        const category = this.catalog.find((c) => c.slug === catSlug) ?? null;
        const product = category && productSlug
            ? category.products.find((p) => p.slug === productSlug) ?? null
            : null;

        if (! category) {
            this.category = null;
            this.product = null;
            if (wasOpen) this.restoreFocus();
            return;
        }

        if (! wasOpen) {
            this.opener = document.activeElement;
        }

        // When returning from a product, show the page that product is on.
        if (! product && hadProduct) {
            const index = category.products.findIndex((p) => p.slug === this.product.slug);
            if (index >= 0) this.page = Math.floor(index / perSlide);
        }

        this.category = category;
        this.product = product;
        this.page = Math.min(this.page, Math.max(0, this.pages.length - 1));

        this.$nextTick(() => {
            const target = this.product ? this.$refs.productHeading : this.$refs.categoryHeading;
            target?.focus({ preventScroll: true });
            if (this.$refs.scroller) this.$refs.scroller.scrollTop = 0;
        });
    },

    restoreFocus() {
        this.$nextTick(() => this.opener?.focus?.({ preventScroll: true }));
    },

    // Paging

    prevPage() {
        if (this.page > 0) this.page--;
    },

    nextPage() {
        if (this.page < this.pages.length - 1) this.page++;
    },

    touchStart(event) {
        this.touchX = event.changedTouches[0].clientX;
    },

    touchEnd(event) {
        if (this.touchX === null) return;
        const dx = event.changedTouches[0].clientX - this.touchX;
        this.touchX = null;
        if (Math.abs(dx) > 40) {
            dx < 0 ? this.nextPage() : this.prevPage();
        }
    },
});
