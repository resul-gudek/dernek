<x-layouts.site title="İletişim" description="{{ $general->site_name }} iletişim bilgileri: {{ $phone['display'] }}">
    <x-page-header title="İletişim" subtitle="Soru, öneri ve üyelik için bize ulaşın; en kısa sürede dönüş yapalım." />
    @php
        $socials = collect(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube', 'nsosyal' => 'NSosyal'])
            ->filter(fn ($label, $key) => $contact->$key);
    @endphp
    <div class="container-site py-12">
        {{-- Hızlı iletişim kartları --}}
        <div class="grid gap-4 md:grid-cols-3">
            <a href="{{ $phone['tel'] }}" data-reveal class="spot group relative overflow-hidden rounded-3xl bg-brand-dark p-7 text-white transition hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand/20 md:col-span-2">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-brand/50 blur-3xl"></div>
                <div class="relative">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-xl"><i class="fa-solid fa-phone"></i></span>
                    <div class="mt-5 text-sm font-semibold uppercase tracking-widest text-accent">Bizi Arayın</div>
                    <div class="mt-1 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $phone['display'] }}</div>
                    <div class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-white/80 transition group-hover:text-white">Hemen ara <span class="transition group-hover:translate-x-1">→</span></div>
                </div>
            </a>
            <a href="{{ $phone['whatsapp'] }}" target="_blank" rel="noopener" data-reveal style="--d:90ms" class="group flex flex-col justify-between rounded-3xl bg-[#25d366] p-7 text-white transition hover:-translate-y-1 hover:shadow-2xl hover:shadow-emerald-500/30">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-xl"><i class="fa-brands fa-whatsapp text-2xl"></i></span>
                <div class="mt-8">
                    <div class="font-display text-2xl font-extrabold">WhatsApp</div>
                    <div class="mt-1 text-sm text-white/90">Mesaj gönderin, hızlıca yanıtlayalım <span class="inline-block transition group-hover:translate-x-1">→</span></div>
                </div>
            </a>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            @if ($contact->address)
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact->address) }}" target="_blank" rel="noopener" data-reveal class="group flex gap-4 rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand"><i class="fa-solid fa-location-dot"></i></span>
                    <span>
                        <span class="block font-bold text-slate-900">Adres</span>
                        <span class="mt-1 block text-sm leading-relaxed text-slate-600">{{ $contact->address }}</span>
                        <span class="mt-2 inline-block text-sm font-semibold text-brand">Yol tarifi al →</span>
                    </span>
                </a>
            @endif
            @if ($contact->email)
                <div data-reveal style="--d:90ms" class="group flex gap-4 rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-brand/40 hover:shadow-xl hover:shadow-slate-900/5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand"><i class="fa-solid fa-envelope"></i></span>
                    <span class="min-w-0">
                        <span class="block font-bold text-slate-900">E-posta</span>
                        <a href="mailto:{{ $contact->email }}" class="mt-1 block break-all text-sm text-slate-600 hover:text-brand">{{ $contact->email }}</a>
                        @if ($socials->isNotEmpty())
                            <span class="mt-3 flex gap-2">
                                @foreach ($socials as $key => $label)
                                    <a href="{{ $contact->$key }}" target="_blank" rel="noopener" aria-label="{{ $label }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-white transition hover:scale-110"><x-social-icon :name="$key" /></a>
                                @endforeach
                            </span>
                        @endif
                    </span>
                </div>
            @endif
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-2">
            <form method="POST" action="{{ route('contact.send') }}" class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8">
                @csrf
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight">Bize yazın</h2>
                    <p class="mt-1 text-sm text-slate-500">Formu doldurun, size dönüş yapalım.</p>
                </div>
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Lütfen işaretli alanları kontrol edin.</div>
                @endif
                @php($field = fn ($name) => $errors->has($name) ? 'input border-red-400' : 'input')
                <div>
                    <label class="label" for="name">Ad soyad *</label>
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" class="{{ $field('name') }}" required>
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="email">E-posta</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" class="{{ $field('email') }}">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="phone">Telefon</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="05xx xxx xx xx" maxlength="20" autocomplete="tel" class="{{ $field('phone') }}">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="subject">Konu</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" class="input">
                </div>
                <div>
                    <label class="label" for="message">Mesajınız *</label>
                    <textarea id="message" name="message" rows="5" maxlength="5000" class="{{ $field('message') }}" required>{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <p class="text-xs text-slate-500">Formu göndererek <a href="{{ route('kvkk') }}" class="text-brand underline">KVKK Aydınlatma Metni</a>'ni okuduğunuzu kabul etmiş olursunuz.</p>
                <button class="btn w-full py-3.5">Gönder</button>
            </form>

            <div class="flex flex-col">
                <h2 class="mb-3 text-2xl font-extrabold tracking-tight">Ulaşım Haritası</h2>
                @if ($contact->map_embed_url && str_starts_with($contact->map_embed_url, 'https://www.google.com/maps/embed'))
                    <div class="skel flex min-h-[420px] flex-1 overflow-hidden rounded-3xl border border-slate-200 shadow-sm"><iframe src="{{ $contact->map_embed_url }}" title="Ulaşım haritası" class="w-full flex-1 border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
                @elseif ($contact->address)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact->address) }}" target="_blank" rel="noopener" class="btn">Haritada Aç</a>
                @endif
            </div>
        </div>
    </div>
</x-layouts.site>
