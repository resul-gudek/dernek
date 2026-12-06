import './bootstrap';

// Not: `js` sınıfı ve görsel/iframe yüklenme takibi (iskelet durumu) layout'un <head> bölümündeki
// küçük betikte yapılır; böylece bu dosya yüklenmeden önce biten görseller de yakalanır.

// Form gönderilirken düğmeyi meşgul göster (çift gönderimi de önler)
document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    (e.submitter ?? e.target.querySelector('button:not([type=button])'))?.classList.add('is-busy');
});
window.addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('.is-busy').forEach((el) => el.classList.remove('is-busy'));
});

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
