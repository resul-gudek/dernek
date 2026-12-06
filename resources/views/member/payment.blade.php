<x-member-shell title="Online Ödeme">
    <div class="card mb-4 p-5 text-sm">
        <p><span class="font-semibold">Ödenecek:</span> {{ $payment->dues->pluck('description')->join(', ') }}</p>
        <p class="mt-1"><span class="font-semibold">Toplam:</span> {{ Number::currency($payment->amount, 'TRY') }}</p>
    </div>
    <div class="card p-2">
        <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
        {{-- Ödeme formu yüklenene kadar iskelet gösterilir --}}
        <div class="skel skel-auto min-h-[28rem] rounded-xl">
            <iframe src="{{ $iframeUrl }}" id="paytriframe" title="PayTR güvenli ödeme formu" frameborder="0" scrolling="no" style="width: 100%;"></iframe>
        </div>
        <script>iFrameResize({}, '#paytriframe');</script>
    </div>
    <p class="mt-3 text-xs text-slate-500">Kart bilgileriniz PayTR güvenli ödeme altyapısında işlenir, derneğimiz tarafından saklanmaz.</p>
</x-member-shell>
