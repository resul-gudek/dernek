<x-layouts.site title="Şifre Belirle / Sıfırla">
    <div class="container-site py-16">
        <form method="POST" action="{{ route('member.password.email') }}" class="card mx-auto max-w-md space-y-4 p-8">
            @csrf
            <h1 class="text-2xl font-bold">Şifre Belirle / Sıfırla</h1>
            <p class="text-sm text-slate-500">Dernekte kayıtlı e-posta adresinizi girin, şifre belirleme bağlantısı gönderelim. E-posta adresiniz kayıtlı değilse dernek ile iletişime geçin.</p>
            <div>
                <label class="label" for="email">E-posta</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus>
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <button class="btn w-full">Bağlantı Gönder</button>
            <p class="text-center text-sm"><a href="{{ route('member.login') }}" class="text-brand">← Girişe dön</a></p>
        </form>
    </div>
</x-layouts.site>
