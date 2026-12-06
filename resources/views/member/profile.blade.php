<x-member-shell title="Bilgilerim">
    <form method="POST" action="{{ route('member.profile.update') }}" class="card space-y-4 p-6">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <span class="label">Ad Soyad</span>
                <p class="py-2 text-sm">{{ $member->full_name }}</p>
            </div>
            <div>
                <span class="label">T.C. Kimlik No</span>
                <p class="py-2 text-sm">{{ $member->masked_national_id ?? '—' }}</p>
            </div>
            <div>
                <label class="label" for="phone">Cep telefonu</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="05xx xxx xx xx" maxlength="20" autocomplete="tel" class="input" required>
                @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="email">E-posta</label>
                <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}" class="input">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="occupation">Meslek</label>
                <input id="occupation" name="occupation" value="{{ old('occupation', $member->occupation) }}" class="input">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label" for="city">İl</label>
                    <input id="city" name="city" value="{{ old('city', $member->city) }}" class="input">
                </div>
                <div>
                    <label class="label" for="district">İlçe</label>
                    <input id="district" name="district" value="{{ old('district', $member->district) }}" class="input">
                </div>
            </div>
        </div>
        <div>
            <label class="label" for="address">Adres</label>
            <textarea id="address" name="address" rows="2" class="input">{{ old('address', $member->address) }}</textarea>
        </div>
        <div class="flex flex-wrap gap-6 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="sms_opt_in" value="1" @checked($member->sms_opt_in)> SMS ile bilgilendirme almak istiyorum</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="email_opt_in" value="1" @checked($member->email_opt_in)> E-posta ile bilgilendirme almak istiyorum</label>
        </div>
        <button class="btn">Kaydet</button>
    </form>

    <form method="POST" action="{{ route('member.profile.password') }}" class="card mt-6 space-y-4 p-6">
        @csrf
        @method('PUT')
        <h2 class="font-semibold">Şifre Değiştir</h2>
        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="label" for="current_password">Mevcut şifre</label>
                <input id="current_password" type="password" name="current_password" class="input" required>
                @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Yeni şifre</label>
                <input id="password" type="password" name="password" class="input" required minlength="8">
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Yeni şifre (tekrar)</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
            </div>
        </div>
        <button class="btn">Şifreyi Değiştir</button>
    </form>
</x-member-shell>
