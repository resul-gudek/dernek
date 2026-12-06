<x-layouts.site title="Gönüllü Ol" description="Gönüllü başvuru formu. Formu doldurun, ekibimiz sizinle iletişime geçsin.">
    <x-page-header title="Gönüllü olun" subtitle="Sevgi ve kardeşlik davasında yerinizi alın. Formu doldurun, ekibimiz sizinle iletişime geçsin." />
    <div class="container-site grid gap-8 py-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
        <div>
            <h2 class="mb-4 border-l-4 border-brand pl-3 text-2xl font-extrabold tracking-tight text-brand-dark">Başvuru formu</h2>
            <form method="POST" action="{{ route('volunteer.submit') }}" class="card space-y-5 p-6 md:p-8">
                @csrf
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Lütfen işaretli alanları kontrol edin.</div>
                @endif

                @php($field = fn ($name) => $errors->has($name) ? 'input border-red-400' : 'input')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Ad soyad *</label>
                        <input id="name" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" class="{{ $field('name') }}" required>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="phone">Cep telefonu *</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="05xx xxx xx xx" maxlength="20" autocomplete="tel" class="{{ $field('phone') }}" required>
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="email">E-posta</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" class="{{ $field('email') }}">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="level">Kademe *</label>
                        <select id="level" name="level" class="{{ $field('level') }}" required>
                            @foreach (\App\Models\VolunteerApplication::LEVELS as $level)
                                <option @selected(old('level') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        @error('level')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="city">İl *</label>
                        <input id="city" name="city" value="{{ old('city') }}" maxlength="60" autocomplete="address-level1" class="{{ $field('city') }}" required>
                        @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="district">İlçe</label>
                        <input id="district" name="district" value="{{ old('district') }}" maxlength="60" autocomplete="address-level2" class="input">
                    </div>
                </div>
                <div>
                    <label class="label" for="interest">İlgi alanınız</label>
                    <input id="interest" name="interest" value="{{ old('interest') }}" maxlength="120" placeholder="Örneğin eğitim, organizasyon, medya, sosyal yardım" class="input">
                </div>
                <div>
                    <label class="label" for="message">Eklemek istedikleriniz</label>
                    <textarea id="message" name="message" rows="4" maxlength="2000" class="input">{{ old('message') }}</textarea>
                </div>

                <label class="flex items-start gap-2 text-sm">
                    <input type="checkbox" name="kvkk" value="1" class="mt-1" @checked(old('kvkk')) required>
                    <span>Kişisel verilerimin gönüllülük başvurumun değerlendirilmesi amacıyla işlenmesini kabul ediyorum. <a href="{{ route('kvkk') }}" target="_blank" rel="noopener" class="font-semibold text-brand underline">Aydınlatma metni</a></span>
                </label>
                @error('kvkk')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                <button class="btn w-full"><i class="fa-solid fa-hand-holding-heart mr-2"></i>Başvurumu gönder</button>
            </form>
        </div>

        <div>
            <h2 class="mb-4 border-l-4 border-brand pl-3 text-2xl font-extrabold tracking-tight text-brand-dark">Gönüllü olunca</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                @foreach ([
                    ['fa-solid fa-graduation-cap', 'Eğitim', 'Ortaokul, lise ve üniversite kademelerinde gençlerimize rehberlik edersiniz.'],
                    ['fa-solid fa-people-group', 'Kardeşlik', '81 ile yayılan teşkilatımızda yeni dostluklar kurarsınız.'],
                    ['fa-solid fa-hand-holding-heart', 'Hayır', 'Sosyal sorumluluk ve hayır projelerinde görev alırsınız.'],
                    ['fa-solid fa-phone', 'İletişim', 'Başvurunuzun ardından ekibimiz sizi arar ve size uygun çalışmayı birlikte belirleriz.'],
                ] as [$icon, $title, $text])
                    <div class="card flex items-start gap-4 p-5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand/10 text-lg text-brand"><i class="{{ $icon }}"></i></span>
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.site>
