import './bootstrap';

document.documentElement.classList.add('js');

const revealItems = document.querySelectorAll('[data-reveal]');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    revealItems.forEach((el) => observer.observe(el));
} else {
    revealItems.forEach((el) => el.classList.add('is-visible'));
}

// Üst çubuk: kaydırma ilerlemesi, gölge, yukarı çık düğmesi
const progress = document.getElementById('scroll-progress');
const header = document.getElementById('site-header');
const toTop = document.getElementById('to-top');
const onScroll = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
    header?.classList.toggle('is-scrolled', window.scrollY > 8);
    toTop?.classList.toggle('is-visible', window.scrollY > 600);
};
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();
toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// Mobil menü
const toggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
toggle?.addEventListener('click', () => {
    const open = mobileMenu.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', open);
});

// Spotlight kartları: fare konumunu CSS değişkenine yaz
document.querySelectorAll('.spot').forEach((el) => {
    el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', `${e.clientX - r.left}px`);
        el.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
});

// Sayaçlar
document.querySelectorAll('[data-count]').forEach((el) => {
    const target = parseInt(el.dataset.count, 10);
    const run = () => {
        const start = performance.now();
        const tick = (now) => {
            const t = Math.min((now - start) / 1400, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) { run(); io.disconnect(); }
        }, { threshold: 0.6 });
        io.observe(el);
    } else {
        el.textContent = target;
    }
});

// Sekmeler
document.querySelectorAll('[data-tabs]').forEach((root) => {
    const buttons = [...root.querySelectorAll('.tab-btn')];
    const panels = [...root.querySelectorAll('.tab-panel')];
    const select = (i) => {
        buttons.forEach((b, n) => b.setAttribute('aria-selected', n === i));
        panels.forEach((p, n) => p.classList.toggle('is-active', n === i));
    };
    buttons.forEach((b, i) => {
        b.addEventListener('click', () => select(i));
        b.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') { select((i + 1) % buttons.length); buttons[(i + 1) % buttons.length].focus(); }
            if (e.key === 'ArrowLeft') { select((i - 1 + buttons.length) % buttons.length); buttons[(i - 1 + buttons.length) % buttons.length].focus(); }
        });
    });
    select(0);
});
