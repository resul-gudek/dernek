@props(['html'])
{{-- Panelden gelen zengin metni XSS'e karşı temizleyerek basar. --}}
<div {{ $attributes->merge(['class' => 'prose prose-slate max-w-none prose-a:text-brand prose-img:rounded-2xl']) }}>
    {!! str((string) $html)->sanitizeHtml() !!}
</div>
