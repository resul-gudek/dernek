<x-member-shell title="Aidatlarım">
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <section class="card">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold">Ödenmemiş Aidatlar</h2>
        </div>
        @if ($unpaid->isEmpty())
            <p class="px-5 py-4 text-sm text-slate-500">Ödenmemiş aidatınız bulunmuyor.</p>
        @else
            <form method="POST" action="{{ route('member.payment.start') }}" id="pay-form">
                @csrf
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                        <tr>
                            @if ($onlinePayment)<th class="w-10 px-5 py-2"></th>@endif
                            <th class="px-5 py-2">Açıklama</th>
                            <th class="px-5 py-2">Son Ödeme</th>
                            <th class="px-5 py-2 text-right">Tutar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($unpaid as $due)
                            <tr>
                                @if ($onlinePayment)
                                    <td class="px-5 py-3"><input type="checkbox" name="dues[]" value="{{ $due->id }}" data-amount="{{ $due->amount }}" checked></td>
                                @endif
                                <td class="px-5 py-3">
                                    {{ $due->description }}
                                    @if ($due->status === \App\Enums\DueStatus::Overdue)
                                        <span class="ml-1 rounded bg-red-100 px-1.5 py-0.5 text-xs text-red-700">Gecikmiş</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">{{ $due->due_date->format('d.m.Y') }}</td>
                                <td class="px-5 py-3 text-right font-medium">{{ Number::currency($due->amount, 'TRY') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($onlinePayment)
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 px-5 py-4">
                        <p class="text-sm">Seçilen toplam: <span id="pay-total" class="text-lg font-bold">{{ Number::currency($unpaid->sum('amount'), 'TRY') }}</span></p>
                        <button class="btn"><i class="fa-solid fa-credit-card mr-1"></i> Kredi Kartı ile Öde</button>
                    </div>
                    <script>
                        (() => {
                            const form = document.getElementById('pay-form');
                            const total = document.getElementById('pay-total');
                            const fmt = new Intl.NumberFormat('tr-TR', { style: 'currency', currency: 'TRY' });
                            form.addEventListener('change', () => {
                                const sum = [...form.querySelectorAll('input[name="dues[]"]:checked')]
                                    .reduce((s, el) => s + parseFloat(el.dataset.amount), 0);
                                total.textContent = fmt.format(sum);
                            });
                        })();
                    </script>
                @else
                    <p class="border-t border-slate-100 px-5 py-4 text-sm text-slate-500">Online ödeme şu anda kapalı. Ödemenizi dernek hesabına havale ile veya elden yapabilirsiniz.</p>
                @endif
            </form>
        @endif
    </section>

    <section class="card mt-6">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold">Ödeme Geçmişi</h2>
        </div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-5 py-3">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $payment->dues->pluck('description')->join(', ') }}</td>
                        <td class="px-5 py-3">{{ $payment->method->getLabel() }}</td>
                        <td class="px-5 py-3">
                            <span @class([
                                'rounded px-2 py-0.5 text-xs',
                                'bg-green-100 text-green-700' => $payment->status === \App\Enums\PaymentStatus::Success,
                                'bg-yellow-100 text-yellow-700' => $payment->status === \App\Enums\PaymentStatus::Pending,
                                'bg-red-100 text-red-700' => $payment->status === \App\Enums\PaymentStatus::Failed,
                            ])>{{ $payment->status->getLabel() }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-medium">{{ Number::currency($payment->amount, 'TRY') }}</td>
                    </tr>
                @empty
                    <tr><td class="px-5 py-4 text-slate-500">Henüz ödeme yok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-member-shell>
