import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('mobileNav', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
        document.body.classList.toggle('overflow-hidden', this.open);
    },
    close() {
        this.open = false;
        document.body.classList.remove('overflow-hidden');
    },
}));

Alpine.data('counter', (target, suffix = '') => ({
    current: 0,
    target,
    suffix,
    started: false,
    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    this.animate();
                    observer.unobserve(this.$el);
                }
            });
        }, { threshold: 0.3 });
        observer.observe(this.$el);
    },
    animate() {
        if (this.started) return;
        this.started = true;
        const duration = 2000;
        const start = performance.now();
        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            this.current = Math.floor(this.target * eased);
            if (progress < 1) requestAnimationFrame(tick);
            else this.current = this.target;
        };
        requestAnimationFrame(tick);
    },
}));

Alpine.data('faq', () => ({
    active: null,
    toggle(index) {
        this.active = this.active === index ? null : index;
    },
}));

Alpine.data('portfolioFilter', () => ({
    active: 'all',
    setFilter(filter) {
        this.active = filter;
    },
    matches(categoryId) {
        return this.active === 'all' || String(this.active) === String(categoryId);
    },
}));

Alpine.data('heroSlides', (count) => ({
    active: 0,
    count,
    timer: null,
    paused: false,
    init() {
        if (this.count < 2) {
            return;
        }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        this.resume();
    },
    next() {
        this.active = (this.active + 1) % this.count;
    },
    go(index) {
        this.active = index;
        this.resume();
    },
    pause() {
        this.paused = true;
        this.stop();
    },
    resume() {
        this.paused = false;
        this.stop();
        if (this.count < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        this.timer = setInterval(() => this.next(), 6000);
    },
    stop() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },
}));

Alpine.data('scrollHeader', () => ({
    scrolled: false,
    init() {
        this.scrolled = window.scrollY > 20;
        window.addEventListener('scroll', () => {
            this.scrolled = window.scrollY > 20;
        }, { passive: true });
    },
}));

function initScrollMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        return;
    }

    const sections = [...document.querySelectorAll('#content > section')];
    if (!sections.length) {
        return;
    }

    prepareZoomImages();

    const pieceObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            entry.target.classList.add('is-in');
            pieceObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -2% 0px',
    });

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }
            entry.target.classList.add('is-in');
            sectionObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.14,
        rootMargin: '0px 0px -4% 0px',
    });

    sections.forEach((section) => {
        const rect = section.getBoundingClientRect();
        const onScreen = rect.top < window.innerHeight * 0.82 && rect.bottom > 48;
        if (!onScreen) {
            section.classList.add('reveal');
            sectionObserver.observe(section);
        }

        const pieces = collectPieces(section);
        pieces.forEach((piece, index) => {
            const box = piece.getBoundingClientRect();
            const visible = box.top < window.innerHeight * 0.88 && box.bottom > 24;
            if (visible) {
                return;
            }

            const hasImage = piece.tagName === 'IMG' || !!piece.querySelector('img');
            piece.classList.add('motion-piece');
            if (!hasImage) {
                piece.classList.add('motion-zoom');
            }
            piece.style.setProperty('--motion-delay', `${(index % 4) * 75}ms`);
            pieceObserver.observe(piece);
        });
    });

    void document.body.offsetWidth;
    bindImageZoom();
}

function collectPieces(section) {
    const roots = [...section.querySelectorAll('h1, h2, article, figure, li, a.group, aside, p')];
    const tops = roots.filter((el) => !roots.some((other) => other !== el && other.contains(el)));
    const pieces = [];
    tops.forEach((el) => registerPiece(el, pieces));
    return pieces;
}

function registerPiece(el, pieces) {
    if (!el || el.tagName === 'IMG' || el.tagName === 'SCRIPT') {
        return;
    }
    if (el.getAttribute('aria-hidden') === 'true' || el.closest('label')) {
        return;
    }
    if (isScrim(el)) {
        return;
    }

    const kids = [...el.children].filter((kid) => !isScrim(kid) && kid.getAttribute('aria-hidden') !== 'true');
    const hasImage = !!el.querySelector('img');
    const textKids = kids.filter((kid) => kid.tagName !== 'IMG' && !kid.querySelector('img'));
    const mediaKids = kids.filter((kid) => kid.tagName === 'IMG' || !!kid.querySelector('img'));

    if (hasImage && textKids.length && mediaKids.length) {
        mediaKids.forEach((kid) => registerPiece(kid, pieces));
        textKids.forEach((kid) => registerPiece(kid, pieces));
        return;
    }

    pieces.push(el);
}

function isScrim(el) {
    return el.classList.contains('photo-scrim')
        || el.classList.contains('photo-scrim-side')
        || el.classList.contains('photo-caption-scrim')
        || el.classList.contains('photo-veil');
}

function isSmallPhone() {
    return window.matchMedia('(max-width: 767px)').matches;
}

function prepareZoomImages() {
    document.querySelectorAll('#content img').forEach((img) => {
        const parent = img.parentElement;
        if (!parent || img.classList.contains('hero-photo') || (isSmallPhone() && img.closest('.service-list'))) {
            return;
        }

        const positioned = getComputedStyle(img).position === 'absolute';
        if (positioned) {
            if (getComputedStyle(parent).overflow === 'visible') {
                parent.classList.add('overflow-hidden');
            }
            img.classList.add('scroll-zoom');
            return;
        }

        const siblings = [...parent.children].filter((node) => node !== img);
        if (siblings.length === 0) {
            parent.classList.add('overflow-hidden');
        } else if (!parent.classList.contains('scroll-zoom-frame')) {
            const frame = document.createElement('span');
            frame.className = 'scroll-zoom-frame';
            parent.insertBefore(frame, img);
            frame.appendChild(img);
        }

        img.classList.add('scroll-zoom');
    });
}

function bindImageZoom() {
    const images = [...document.querySelectorAll('#content img.scroll-zoom')];
    if (!images.length) {
        return;
    }

    const viewHeight = window.innerHeight || 1;
    images.forEach((img) => {
        const frame = img.parentElement;
        if (!frame) {
            return;
        }
        const rect = frame.getBoundingClientRect();
        if (rect.top < viewHeight * 0.92 && rect.bottom > 0) {
            img.classList.add('is-settling');
            img.addEventListener('animationend', () => {
                img.classList.remove('is-settling');
                updateImageZoom();
            }, { once: true });
        }
    });

    let ticking = false;
    const request = () => {
        if (ticking) {
            return;
        }
        ticking = true;
        requestAnimationFrame(() => {
            updateImageZoom();
            ticking = false;
        });
    };

    updateImageZoom();
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', () => {
        syncServiceListZoom();
        request();
    });
}

function syncServiceListZoom() {
    const small = isSmallPhone();
    document.querySelectorAll('.service-list img').forEach((img) => {
        if (small) {
            img.classList.remove('scroll-zoom', 'is-settling');
            img.style.removeProperty('--zoom');
            return;
        }
        if (!img.classList.contains('scroll-zoom')) {
            img.classList.add('scroll-zoom');
        }
    });
}

function updateImageZoom() {
    const viewHeight = window.innerHeight || 1;
    syncServiceListZoom();
    document.querySelectorAll('#content img.scroll-zoom:not(.is-settling)').forEach((img) => {
        const frame = img.parentElement;
        if (!frame) {
            return;
        }
        const rect = frame.getBoundingClientRect();
        const start = viewHeight * 1.05;
        const end = viewHeight * 0.32;
        let progress = (start - rect.top) / (start - end);
        progress = Math.min(1, Math.max(0, progress));
        const eased = 1 - Math.pow(1 - progress, 2);
        const scale = 1.16 - eased * 0.16;
        img.style.setProperty('--zoom', scale.toFixed(4));
    });
}

initScrollMotion();
Alpine.start();
