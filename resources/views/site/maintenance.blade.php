<!DOCTYPE html>
<html lang="tr" style="--brand: {{ $general->primary_color }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $general->primary_color }}">
    <title>Bakımdayız | {{ $general->site_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=figtree:500,600,700,800&family=noto-sans:400,500,600,700&subset=latin,latin-ext&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="relative isolate flex min-h-screen items-center justify-center overflow-hidden bg-brand-dark p-6 font-sans text-white antialiased">
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.07] [background-image:radial-gradient(white_1px,transparent_1px)] [background-size:22px_22px]"></div>
    <div class="orb pointer-events-none absolute -left-24 -top-32 -z-10 h-80 w-80 rounded-full bg-brand/50 blur-3xl"></div>
    <div class="orb pointer-events-none absolute -bottom-40 right-10 -z-10 h-80 w-80 rounded-full bg-accent/15 blur-3xl [animation-delay:-5s]"></div>

    <main class="max-w-md text-center">
        <img src="{{ asset('images/logo.png') }}" alt="{{ $general->site_name }}" class="mx-auto h-20 w-auto">
        <span class="mt-8 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]">
            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-accent"></span>Bakımdayız
        </span>
        <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">{{ $general->site_name }}</h1>
        <p class="mt-4 text-white/70">{{ $message ?: 'Sitemiz kısa bir süre bakımdadır.' }}</p>
        <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-accent"></div>
        @if ($contact->phone || $contact->email)
            <p class="mt-6 flex flex-wrap justify-center gap-x-5 gap-y-1 text-sm text-white/80">
                @if ($contact->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}" class="hover:text-white">{{ $contact->phone }}</a>@endif
                @if ($contact->email)<a href="mailto:{{ $contact->email }}" class="hover:text-white">{{ $contact->email }}</a>@endif
            </p>
        @endif
    </main>
</body>
</html>
