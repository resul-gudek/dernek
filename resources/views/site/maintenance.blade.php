<!DOCTYPE html>
<html lang="tr" style="--brand: {{ $general->primary_color }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bakımdayız | {{ $general->site_name }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-50 p-6 font-sans">
    <div class="max-w-md text-center">
        <div class="text-6xl">🛠️</div>
        <h1 class="mt-4 text-2xl font-bold text-gray-900">{{ $general->site_name }}</h1>
        <p class="mt-2 text-gray-600">{{ $message ?: 'Sitemiz kısa bir süre bakımdadır.' }}</p>
        @if ($contact->phone || $contact->email)
            <p class="mt-6 text-sm text-gray-500">{{ $contact->phone }} {{ $contact->email }}</p>
        @endif
    </div>
</body>
</html>
