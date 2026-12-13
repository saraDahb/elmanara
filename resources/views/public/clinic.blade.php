<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <title>{{ $clinic['name'] }} | {{ __('messages.brand') }}</title>
    <link rel="stylesheet" href="{{ asset('build/app.css') }}">
</head>
<body class="min-h-screen">
    <main class="mx-auto max-w-4xl px-6 py-20">
        <p class="mb-4 text-sm text-terracotta">{{ __('content.programs.clinic.description') }}</p>
        <h1 class="font-heading text-4xl font-semibold text-ink">{{ $clinic['name'] }}</h1>
        <h2 class="mt-10 border-b border-ink/20 pb-3 text-xl">{{ __('messages.clinic_services') }}</h2>
        <ul class="mt-5 space-y-3">
            @foreach ($clinic['tracks'] as $service)
                <li class="border-b border-ink/10 py-3">{{ $service['name'] }}</li>
            @endforeach
        </ul>
    </main>
</body>
</html>
