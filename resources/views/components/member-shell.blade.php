@props(['title'])
{{-- Üye paneli sayfaları için ortak iskelet (sol menü + içerik). --}}
<x-layouts.site :title="$title">
    <x-page-header :title="$title" :breadcrumbs="request()->routeIs('member.dashboard') ? [] : ['Üye Paneli' => route('member.dashboard')]" />
    <div class="container-site grid gap-8 py-10 lg:grid-cols-4">
        <aside class="card h-fit p-4">
            <p class="px-3 pb-3 text-sm text-slate-500">Hoş geldiniz,<br><span class="font-semibold text-slate-900">{{ auth('member')->user()->full_name }}</span></p>
            <nav class="flex flex-col gap-1 text-sm">
                @foreach ([
                    'member.dashboard' => 'Özet',
                    'member.dues' => 'Aidatlarım',
                    'member.profile' => 'Bilgilerim',
                ] as $route => $label)
                    <a href="{{ route($route) }}" class="rounded-xl px-3 py-2 {{ request()->routeIs($route) ? 'bg-brand text-white' : 'hover:bg-slate-100' }}">{{ $label }}</a>
                @endforeach
                <form method="POST" action="{{ route('member.logout') }}">
                    @csrf
                    <button class="w-full rounded-xl px-3 py-2 text-left text-red-600 hover:bg-red-50">Çıkış Yap</button>
                </form>
            </nav>
        </aside>
        <div class="lg:col-span-3">
            {{ $slot }}
        </div>
    </div>
</x-layouts.site>
