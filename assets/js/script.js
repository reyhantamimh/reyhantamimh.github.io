/**
 * script.js
 * Seluruh perilaku sisi klien ditulis sebagai class (OOP), satu class per
 * fitur. Semua bersifat progressive enhancement: jika JavaScript mati atau
 * gagal, konten tetap bisa diakses lewat CSS/HTML biasa.
 */

/**
 * MobileNav
 * Mengatur buka/tutup menu navigasi pada layar sempit (hamburger button).
 * Sebelumnya tombol ini ada di HTML/CSS tapi tidak pernah disambungkan ke
 * JavaScript apa pun, sehingga menu tidak bisa dibuka di HP.
 */
class MobileNav {
    constructor(toggleSelector, navSelector) {
        this.toggle = document.querySelector(toggleSelector);
        this.nav = document.querySelector(navSelector);
        this.isOpen = false;

        if (!this.toggle || !this.nav) return;

        this.onToggleClick = this.onToggleClick.bind(this);
        this.onDocumentClick = this.onDocumentClick.bind(this);
        this.onKeydown = this.onKeydown.bind(this);
        this.onNavLinkClick = this.onNavLinkClick.bind(this);
        this.onResize = this.onResize.bind(this);

        this.init();
    }

    init() {
        this.toggle.addEventListener('click', this.onToggleClick);
        this.nav.addEventListener('click', this.onNavLinkClick);
        document.addEventListener('click', this.onDocumentClick);
        document.addEventListener('keydown', this.onKeydown);
        window.addEventListener('resize', this.onResize);
    }

    open() {
        this.isOpen = true;
        this.nav.classList.add('is-open');
        this.toggle.setAttribute('aria-expanded', 'true');
    }

    close() {
        this.isOpen = false;
        this.nav.classList.remove('is-open');
        this.toggle.setAttribute('aria-expanded', 'false');
    }

    onToggleClick(event) {
        event.stopPropagation();
        this.isOpen ? this.close() : this.open();
    }

    onNavLinkClick(event) {
        if (event.target.closest('a')) this.close();
    }

    onDocumentClick(event) {
        if (!this.isOpen) return;
        const clickedInside = this.nav.contains(event.target) || this.toggle.contains(event.target);
        if (!clickedInside) this.close();
    }

    onKeydown(event) {
        if (event.key === 'Escape' && this.isOpen) {
            this.close();
            this.toggle.focus();
        }
    }

    onResize() {
        // Menu desktop tampil lewat CSS di atas breakpoint tablet kecil (720px);
        // pastikan status "terbuka" tidak nyangkut saat layar dilebarkan lagi.
        if (this.isOpen && window.innerWidth > 720) this.close();
    }
}

/**
 * CardCatalog
 * Menggabungkan dua hal untuk seksi "Karya":
 * 1. Filter kartu berdasarkan kategori yang dipilih.
 * 2. Paginasi: jika karya (yang sesuai filter aktif) lebih dari
 *    PAGE_SIZE, hanya sejumlah PAGE_SIZE yang ditampilkan sekaligus,
 *    dan sisanya dapat dilihat lewat tombol panah.
 *    Ada dua set tombol panah dalam DOM (panah "samping" untuk layar
 *    lebar, dan panah "inline" di sebelah indikator halaman untuk layar
 *    HP) — keduanya dikontrol bersamaan oleh class, bukan id, karena
 *    CSS-lah yang menentukan set mana yang tampil di breakpoint mana.
 */
class CardCatalog {
    static PAGE_SIZE = 3;

    constructor({ buttonSelector, cardSelector, prevSelector, nextSelector, pageInfoSelector }) {
        this.buttons = document.querySelectorAll(buttonSelector);
        this.cards = Array.from(document.querySelectorAll(cardSelector));
        this.prevButtons = document.querySelectorAll(prevSelector);
        this.nextButtons = document.querySelectorAll(nextSelector);
        this.pageInfo = document.querySelector(pageInfoSelector);

        if (!this.cards.length) return;

        this.activeCategory = 'Semua';
        this.currentPage = 0;

        this.buttons.forEach((button) => {
            button.addEventListener('click', () => this.onFilterClick(button));
        });

        this.prevButtons.forEach((button) => {
            button.addEventListener('click', () => this.goToPage(this.currentPage - 1));
        });
        this.nextButtons.forEach((button) => {
            button.addEventListener('click', () => this.goToPage(this.currentPage + 1));
        });

        this.render();
    }

    onFilterClick(activeButton) {
        this.activeCategory = activeButton.dataset.filter;
        this.currentPage = 0;

        this.buttons.forEach((btn) => {
            btn.classList.toggle('is-active', btn === activeButton);
            btn.setAttribute('aria-selected', btn === activeButton ? 'true' : 'false');
        });

        this.render();
    }

    goToPage(page) {
        this.currentPage = page;
        this.render();
    }

    getMatchingCards() {
        return this.cards.filter((card) => (
            this.activeCategory === 'Semua' || card.dataset.category === this.activeCategory
        ));
    }

    render() {
        const matching = this.getMatchingCards();
        const totalPages = Math.max(1, Math.ceil(matching.length / CardCatalog.PAGE_SIZE));

        if (this.currentPage >= totalPages) this.currentPage = totalPages - 1;
        if (this.currentPage < 0) this.currentPage = 0;

        const start = this.currentPage * CardCatalog.PAGE_SIZE;
        const end = start + CardCatalog.PAGE_SIZE;

        this.cards.forEach((card) => {
            const isMatch = matching.includes(card);
            const isOnPage = isMatch && matching.indexOf(card) >= start && matching.indexOf(card) < end;
            card.style.display = isOnPage ? '' : 'none';
        });

        const needsPaging = matching.length > CardCatalog.PAGE_SIZE;
        const isFirstPage = this.currentPage === 0;
        const isLastPage = this.currentPage >= totalPages - 1;

        this.prevButtons.forEach((button) => {
            button.hidden = !needsPaging;
            button.disabled = isFirstPage;
        });
        this.nextButtons.forEach((button) => {
            button.hidden = !needsPaging;
            button.disabled = isLastPage;
        });
        if (this.pageInfo) {
            this.pageInfo.hidden = !needsPaging;
            this.pageInfo.textContent = needsPaging ? `${this.currentPage + 1} / ${totalPages}` : '';
        }
    }
}

/**
 * ScrollReveal
 * Menambahkan class .is-visible saat elemen .reveal masuk viewport.
 */
class ScrollReveal {
    constructor(selector) {
        this.elements = document.querySelectorAll(selector);
        this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!this.elements.length) return;

        if (this.prefersReducedMotion || !('IntersectionObserver' in window)) {
            this.elements.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        this.observer = new IntersectionObserver(
            (entries) => entries.forEach((entry) => {
                entry.target.classList.toggle('is-visible', entry.isIntersecting);
            }),
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        this.elements.forEach((el) => this.observer.observe(el));
    }
}

/**
 * ScrollFade
 * Efek memudar pada section ber-class .scroll-fade saat digulir ke atas.
 */
class ScrollFade {
    constructor(selector) {
        this.elements = document.querySelectorAll(selector);
        this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.ticking = false;

        if (!this.elements.length || this.prefersReducedMotion) return;

        this.update = this.update.bind(this);
        this.onScroll = this.onScroll.bind(this);

        this.update();
        window.addEventListener('scroll', this.onScroll, { passive: true });
        window.addEventListener('resize', this.onScroll);
    }

    update() {
        const viewportHeight = window.innerHeight;
        const fadeStart = viewportHeight * 0.1;
        const fadeDistance = viewportHeight * 0.55;

        this.elements.forEach((el) => {
            const rect = el.getBoundingClientRect();
            const scrolledPast = -rect.top - fadeStart;
            const fade = Math.min(1, Math.max(0, scrolledPast / fadeDistance));
            el.style.setProperty('--fade', fade.toFixed(3));
        });

        this.ticking = false;
    }

    onScroll() {
        if (!this.ticking) {
            window.requestAnimationFrame(this.update);
            this.ticking = true;
        }
    }
}

/**
 * RailNavigator
 * Menyorot tautan index-rail sesuai section yang sedang terlihat.
 */
class RailNavigator {
    constructor(railLinkSelector, sectionSelector) {
        this.railLinks = document.querySelectorAll(railLinkSelector);
        this.sections = document.querySelectorAll(sectionSelector);

        if (!this.railLinks.length || !this.sections.length || !('IntersectionObserver' in window)) return;

        this.observer = new IntersectionObserver(
            (entries) => entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                this.railLinks.forEach((link) => {
                    link.classList.toggle('is-active', link.dataset.rail === entry.target.id);
                });
            }),
            { rootMargin: '-45% 0px -45% 0px' }
        );

        this.sections.forEach((section) => this.observer.observe(section));
    }
}

/**
 * CardImageCycler
 * Tombol "foto berikutnya" pada kartu karya yang punya lebih dari satu foto.
 */
class CardImageCycler {
    constructor(buttonSelector) {
        this.buttons = document.querySelectorAll(buttonSelector);
        if (!this.buttons.length) return;

        this.buttons.forEach((button) => {
            button.addEventListener('click', () => this.next(button));
        });
    }

    next(button) {
        const container = button.closest('.card-image');
        if (!container) return;

        const slides = Array.from(container.querySelectorAll('img'));
        const currentIndex = slides.findIndex((img) => img.classList.contains('is-active'));
        const nextIndex = (currentIndex + 1) % slides.length;

        slides[currentIndex]?.classList.remove('is-active');
        slides[nextIndex]?.classList.add('is-active');
    }
}

/**
 * App
 * Titik masuk tunggal: menginisialisasi semua fitur setelah DOM siap.
 */
class App {
    static init() {
        new MobileNav('#navToggle', '#siteNav');
        new CardCatalog({
            buttonSelector: '.filter-btn',
            cardSelector: '.card',
            prevSelector: '.catalog-arrow-prev',
            nextSelector: '.catalog-arrow-next',
            pageInfoSelector: '#catalogPageInfo',
        });
        new ScrollReveal('.reveal');
        new ScrollFade('.scroll-fade');
        new RailNavigator('.index-rail a[data-rail]', '#profil, #karya, #kontak');
        new CardImageCycler('.card-image-next');
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => App.init());
} else {
    App.init();
}
