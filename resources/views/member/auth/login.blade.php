<x-layouts.site title="Üye Girişi">
    <div class="container-site py-16">
        <form method="POST" action="{{ route('member.login') }}" class="card mx-auto max-w-md space-y-4 p-8">
            @csrf
            <h1 class="text-2xl font-bold">Üye Girişi</h1>
            <p class="text-sm text-slate-500">Aidatlarınızı görüntülemek{{ $onlinePayment ? ' ve online ödemek' : '' }} için giriş yapın.</p>
            <div>
                <label class="label" for="login">E-posta veya cep telefonu</label>
                <input id="login" name="login" value="{{ old('login') }}" class="input" required autofocus>
                @error('login')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Şifre</label>
                <input id="password" type="password" name="password" class="input" required>
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1"> Beni hatırla</label>
                <a href="{{ route('member.password.request') }}" class="text-brand">Şifremi unuttum</a>
            </div>
            <button class="btn w-full">Giriş Yap</button>
            <p class="text-center text-sm text-slate-500">
                İlk kez mi giriş yapıyorsunuz? <a href="{{ route('member.password.request') }}" class="text-brand">Şifre belirleyin</a>.
                Üye değil misiniz? <a href="{{ route('application') }}" class="text-brand">Başvurun</a>.
            </p>
        </form>
    </div>
</x-layouts.site>
