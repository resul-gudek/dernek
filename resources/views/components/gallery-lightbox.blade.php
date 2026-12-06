@props(['photos', 'alt' => ''])

<div data-gallery {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-3 md:grid-cols-3']) }}>
    @foreach ($photos as $photo)
        <a href="{{ $photo->getUrl() }}" data-gallery-item aria-label="Fotoğrafı büyüt" class="skel block aspect-square overflow-hidden rounded-lg">
            <img src="{{ $photo->getAvailableUrl(['thumb']) }}" alt="{{ $alt }}" loading="lazy" decoding="async" class="h-full w-full object-cover hover:scale-105">
        </a>
    @endforeach
</div>

<div id="lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4" role="dialog" aria-modal="true" aria-label="Fotoğraf görüntüleyici">
    <span id="lightbox-spin" role="status" aria-label="Yükleniyor"></span>
    <button type="button" data-lb="close" aria-label="Kapat" class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20">&times;</button>
    <button type="button" data-lb="prev" aria-label="Önceki" class="absolute left-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-3xl text-white hover:bg-white/20">&lsaquo;</button>
    <button type="button" data-lb="next" aria-label="Sonraki" class="absolute right-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-3xl text-white hover:bg-white/20">&rsaquo;</button>
    <img id="lightbox-img" alt="{{ $alt }}" class="max-h-[88vh] max-w-full rounded object-contain shadow-2xl">
    <span id="lightbox-count" class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-white/10 px-3 py-1 text-sm text-white"></span>
</div>

<script>
    (() => {
        const items = [...document.querySelectorAll('[data-gallery-item]')];
        const box = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');
        const count = document.getElementById('lightbox-count');
        if (!items.length || !box) return;
        let i = 0;
        let startX = null;

        const show = (n) => {
            i = (n + items.length) % items.length;
            img.classList.remove('is-loaded');
            img.src = items[i].href;
            count.textContent = `${i + 1} / ${items.length}`;
            count.hidden = items.length < 2;
            box.querySelectorAll('[data-lb=prev],[data-lb=next]').forEach((b) => b.hidden = items.length < 2);
        };
        const open = (n) => {
            show(n);
            box.classList.replace('hidden', 'flex');
            document.body.style.overflow = 'hidden';
        };
        const close = () => {
            box.classList.replace('flex', 'hidden');
            document.body.style.overflow = '';
            img.removeAttribute('src');
        };

        items.forEach((a, n) => a.addEventListener('click', (e) => { e.preventDefault(); open(n); }));
        box.addEventListener('click', (e) => {
            const act = e.target.closest('[data-lb]')?.dataset.lb;
            if (act === 'prev') show(i - 1);
            else if (act === 'next') show(i + 1);
            else if (act === 'close' || e.target === box) close();
        });
        document.addEventListener('keydown', (e) => {
            if (box.classList.contains('hidden')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(i - 1);
            if (e.key === 'ArrowRight') show(i + 1);
        });
        box.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(dx < 0 ? i + 1 : i - 1);
            startX = null;
        });
    })();
</script>
