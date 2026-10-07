@props(['html'])
{{-- Panelden gelen zengin metni XSS'e karşı temizleyerek basar. --}}
<div {{ $attributes->merge(['class' => 'prose prose-gray max-w-none prose-a:text-brand prose-img:rounded-lg']) }}>
    {!! str((string) $html)->sanitizeHtml() !!}
</div>
