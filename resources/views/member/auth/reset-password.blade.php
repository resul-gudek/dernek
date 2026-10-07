<x-layouts.site title="Yeni Şifre">
    <div class="container-site py-16">
        <form method="POST" action="{{ route('member.password.update') }}" class="card mx-auto max-w-md space-y-4 p-8">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h1 class="text-2xl font-bold">Şifrenizi Belirleyin</h1>
            <div>
                <label class="label" for="email">E-posta</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="input" required>
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Yeni şifre (en az 8 karakter)</label>
                <input id="password" type="password" name="password" class="input" required minlength="8">
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Yeni şifre (tekrar)</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
            </div>
            <button class="btn w-full">Kaydet</button>
        </form>
    </div>
</x-layouts.site>
