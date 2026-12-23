import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('sthCounter', (target = 0) => ({
    current: 0,
    target: Number(target) || 0,
    started: false,
    init() {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion || this.target <= 0) {
            this.current = this.target;
            return;
        }

        const startCounting = () => {
            if (this.started) return;
            this.started = true;
            const duration = 700;
            const startTime = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                this.current = Math.round(eased * this.target);
                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            };

            requestAnimationFrame(tick);
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        startCounting();
                        observer.disconnect();
                    }
                },
                { threshold: 0.2 }
            );
            observer.observe(this.$el);
        } else {
            startCounting();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();

function initScrollReveal() {
    const elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    document.documentElement.classList.add('sth-js-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = Number(el.getAttribute('data-reveal-delay') || 0);
                if (delay > 0) {
                    el.style.transitionDelay = `${delay}ms`;
                }
                el.classList.add('is-visible');
                observer.unobserve(el);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -32px 0px',
        }
    );

    elements.forEach((el) => observer.observe(el));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollReveal);
} else {
    initScrollReveal();
}
