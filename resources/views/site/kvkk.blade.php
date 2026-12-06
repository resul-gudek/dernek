<x-layouts.site title="KVKK Aydınlatma Metni">
    <x-page-header title="KVKK Aydınlatma Metni" />
    <div class="container-site py-10">
        <article class="card p-6 md:p-10">
            @if ($text)
                <x-content :html="$text" />
            @else
                <p class="text-slate-500">Aydınlatma metni henüz eklenmedi.</p>
            @endif
        </article>
    </div>
</x-layouts.site>
