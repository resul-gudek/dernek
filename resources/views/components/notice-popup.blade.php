{{--
    Siteye ilk girişte (tarayıcı oturumu başına bir kez) açılan duyuru penceresi.
    Gösterim son günün bitimine kadar sürer; sonrasında hiç çıkmaz, sunucu tarafında karar verilir.
    Başka bir duyuru için metni, anahtarı (data-key) ve $until tarihini değiştirmek yeterlidir.
--}}
@php($until = \Illuminate\Support\Carbon::create(2026, 12, 27)->endOfDay())
@if (now()->lte($until))
    <div id="notice-popup" data-key="siyer-sinav-corlu-2026" role="dialog" aria-modal="true" aria-labelledby="notice-popup-title"
         class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
        <div data-popup-close class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm"></div>

        <div class="relative w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="bg-brand-dark px-6 pb-5 pt-6 text-white">
                <span class="inline-flex items-center gap-2 rounded-full bg-accent px-3 py-1 text-xs font-bold uppercase tracking-widest text-brand-dark">
                    <i class="fa-solid fa-bullhorn text-[0.7rem]"></i>Duyuru
                </span>
                <h2 id="notice-popup-title" class="mt-3 text-2xl font-extrabold leading-tight">Siyer-i Nebi Sınavı Çorlu’da</h2>
                <button type="button" data-popup-close aria-label="Kapat"
                        class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-lg text-white transition hover:bg-white/25">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="px-6 py-5">
                <p class="leading-relaxed text-slate-700">
                    Siyer-i Nebi Yarışması sınavı, Çorlu sınav merkezimiz olan
                    <strong class="text-brand-dark">Çorlu Ortaokulu</strong>’nda yapılacaktır.
                </p>

                <dl class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-slate-100 px-4 py-3">
                        <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">Tarih</dt>
                        <dd class="mt-1 font-bold text-slate-900">26 Aralık 2026<br><span class="text-sm font-semibold text-slate-600">Cumartesi</span></dd>
                    </div>
                    <div class="rounded-2xl bg-slate-100 px-4 py-3">
                        <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">Saat</dt>
                        <dd class="mt-1 text-2xl font-extrabold text-slate-900">11.00</dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-col gap-2">
                    <a href="{{ asset('images/siyer-i-nebi-sinav-merkezleri.jpg') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-accent px-5 py-3 text-sm font-bold text-brand-dark transition hover:-translate-y-0.5 hover:shadow-lg">
                        Tüm sınav merkezleri <span aria-hidden="true">→</span>
                    </a>
                    <button type="button" data-popup-close
                            class="inline-flex items-center justify-center rounded-full border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-100">
                        Kapat
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var el = document.getElementById('notice-popup');
            if (!el) return;
            var key = 'notice-popup:' + el.getAttribute('data-key');
            try { if (sessionStorage.getItem(key)) return; } catch (e) {}

            var opener = null;
            function focusables() { return el.querySelectorAll('a[href], button'); }
            function open() {
                opener = document.activeElement;
                el.classList.remove('hidden');
                el.classList.add('flex');
                document.body.style.overflow = 'hidden';
                var items = focusables();
                if (items.length) items[items.length - 1].focus(); // "Kapat" düğmesi
            }
            function close() {
                el.classList.add('hidden');
                el.classList.remove('flex');
                document.body.style.overflow = '';
                document.removeEventListener('keydown', onKey);
                try { sessionStorage.setItem(key, '1'); } catch (e) {}
                if (opener && opener.focus) opener.focus();
            }
            function onKey(e) {
                if (e.key === 'Escape') return close();
                if (e.key !== 'Tab') return;
                var items = focusables(), first = items[0], last = items[items.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }

            el.querySelectorAll('[data-popup-close]').forEach(function (b) { b.addEventListener('click', close); });
            // Sayfa yüklenip kısa bir an görüldükten sonra açılır
            window.setTimeout(function () { open(); document.addEventListener('keydown', onKey); }, 700);
        })();
    </script>
@endif
