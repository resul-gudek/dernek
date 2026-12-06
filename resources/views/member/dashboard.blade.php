<x-member-shell title="Özet">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-sm text-slate-500">Üye No</p>
            <p class="mt-1 text-2xl font-bold">{{ $member->member_no }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $member->status->getLabel() }} · {{ $member->joined_at?->format('d.m.Y') }}</p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-slate-500">Ödenmemiş aidat</p>
            <p class="mt-1 text-2xl font-bold {{ $balance > 0 ? 'text-red-600' : 'text-green-600' }}">{{ Number::currency($balance, 'TRY') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $unpaidCount }} kalem</p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-slate-500">Son ödeme</p>
            @if ($lastPayment)
                <p class="mt-1 text-2xl font-bold">{{ Number::currency($lastPayment->amount, 'TRY') }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $lastPayment->paid_at?->format('d.m.Y') }}</p>
            @else
                <p class="mt-1 text-slate-400">—</p>
            @endif
        </div>
    </div>

    @if ($balance > 0)
        <div class="card mt-6 flex flex-wrap items-center justify-between gap-4 border-red-200 bg-red-50 p-5">
            <p class="text-sm text-red-800">Ödenmemiş aidatınız bulunuyor.</p>
            <a href="{{ route('member.dues') }}" class="btn">Aidatlarımı Gör / Öde</a>
        </div>
    @else
        <div class="card mt-6 border-green-200 bg-green-50 p-5 text-sm text-green-800">Teşekkürler, ödenmemiş aidatınız yok.</div>
    @endif
</x-member-shell>
