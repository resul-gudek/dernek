@props(['href', 'active' => false, 'size' => 'md'])
{{-- Sekme / filtre düğmesi: içerik sekmeleri, etkinlik filtresi ve konu etiketleri bunu kullanır. --}}
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   {{ $attributes->class([
       'inline-flex items-center rounded-full font-semibold transition',
       'px-5 py-2 text-sm' => $size === 'md',
       'px-3.5 py-1.5 text-xs' => $size === 'sm',
       'bg-brand text-white shadow-sm' => $active,
       'border border-slate-200 bg-white text-slate-700 hover:border-brand/40 hover:text-brand' => ! $active,
   ]) }}>{{ $slot }}</a>
