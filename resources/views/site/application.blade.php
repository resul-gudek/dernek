<x-layouts.site title="Üyelik Başvurusu">
    <x-page-header title="Üyelik Başvurusu" subtitle="Formu doldurun, yönetim kurulu onayından sonra sizinle iletişime geçelim." />
    <div class="container-site py-10">
        <form method="POST" action="{{ route('application.submit') }}" class="card mx-auto max-w-3xl space-y-5 p-6 md:p-8">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">Lütfen işaretli alanları kontrol edin.</div>
            @endif

            @php
                $field = fn ($name) => $errors->has($name) ? 'input border-red-400' : 'input';
            @endphp

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="first_name">Ad *</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="{{ $field('first_name') }}" required>
                    @error('first_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="last_name">Soyad *</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="{{ $field('last_name') }}" required>
                    @error('last_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="national_id">T.C. Kimlik No *</label>
                    <input id="national_id" name="national_id" value="{{ old('national_id') }}" inputmode="numeric" maxlength="11" class="{{ $field('national_id') }}" required>
                    @error('national_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="birth_date">Doğum tarihi</label>
                    <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" class="{{ $field('birth_date') }}">
                    @error('birth_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="phone">Cep telefonu *</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="05xx xxx xx xx" maxlength="20" autocomplete="tel" class="{{ $field('phone') }}" required>
                    @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="email">E-posta</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="{{ $field('email') }}">
                    <p class="mt-1 text-xs text-slate-500">Üye paneli daveti bu adrese gönderilir.</p>
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="occupation">Meslek</label>
                    <input id="occupation" name="occupation" value="{{ old('occupation') }}" class="input">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label" for="city">İl</label>
                        <input id="city" name="city" value="{{ old('city') }}" class="input">
                    </div>
                    <div>
                        <label class="label" for="district">İlçe</label>
                        <input id="district" name="district" value="{{ old('district') }}" class="input">
                    </div>
                </div>
            </div>
            <div>
                <label class="label" for="address">Adres</label>
                <textarea id="address" name="address" rows="2" class="input">{{ old('address') }}</textarea>
            </div>

            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="kvkk" value="1" class="mt-1" @checked(old('kvkk')) required>
                <span><a href="{{ route('kvkk') }}" target="_blank" rel="noopener" class="font-semibold text-brand underline">KVKK Aydınlatma Metni</a>'ni okudum, kişisel verilerimin üyelik işlemleri kapsamında işlenmesini kabul ediyorum.</span>
            </label>
            @error('kvkk')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

            <button class="btn w-full">Başvuruyu Gönder</button>
        </form>
    </div>
</x-layouts.site>
