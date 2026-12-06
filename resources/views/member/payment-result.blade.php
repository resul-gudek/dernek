<x-layouts.site title="Ödeme Sonucu">
    {{-- PayTR bu sayfayı iframe içinde açar; üst pencereye taşı. --}}
    <script>if (window.top !== window.self) { window.top.location.href = window.location.href; }</script>
    <div class="container-site py-16">
        <div class="card mx-auto max-w-md p-8 text-center">
            @if ($success)
                <div class="text-5xl">✅</div>
                <h1 class="mt-4 text-2xl font-bold">Ödemeniz alındı</h1>
                <p class="mt-2 text-sm text-slate-600">Teşekkür ederiz. Ödemeniz onaylandığında aidatlarınız "ödendi" olarak görünecektir (genellikle birkaç saniye sürer).</p>
            @else
                <div class="text-5xl">⚠️</div>
                <h1 class="mt-4 text-2xl font-bold">Ödeme tamamlanamadı</h1>
                <p class="mt-2 text-sm text-slate-600">Kartınızdan çekim yapılmadı. Lütfen bilgilerinizi kontrol ederek tekrar deneyin.</p>
            @endif
            <a href="{{ route('member.dues') }}" class="btn mt-6">Aidatlarıma Dön</a>
        </div>
    </div>
</x-layouts.site>
