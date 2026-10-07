<x-member-shell title="Online Ödeme">
    <div class="card mb-4 p-5 text-sm">
        <p><span class="font-semibold">Ödenecek:</span> {{ $payment->dues->pluck('description')->join(', ') }}</p>
        <p class="mt-1"><span class="font-semibold">Toplam:</span> {{ Number::currency($payment->amount, 'TRY') }}</p>
    </div>
    <div class="card p-2">
        <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
        <iframe src="{{ $iframeUrl }}" id="paytriframe" frameborder="0" scrolling="no" style="width: 100%;"></iframe>
        <script>iFrameResize({}, '#paytriframe');</script>
    </div>
    <p class="mt-3 text-xs text-gray-500">Kart bilgileriniz PayTR güvenli ödeme altyapısında işlenir, derneğimiz tarafından saklanmaz.</p>
</x-member-shell>
