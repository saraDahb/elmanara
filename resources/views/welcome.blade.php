<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('messages.brand') }}</title>
    <link rel="stylesheet" href="{{ asset('build/app.css') }}">
</head>
<body class="min-h-screen">
    <main class="mx-auto flex min-h-screen max-w-5xl flex-col justify-center px-6 py-20">
        <p class="mb-5 text-sm text-terracotta">{{ __('messages.institution') }}</p>
        <h1 class="font-heading text-4xl font-semibold text-ink">{{ __('messages.brand') }}</h1>
        <p class="mt-5 max-w-2xl text-lg leading-9">{{ __('messages.tagline') }}</p>
    </main>
    <script defer src="{{ asset('js/alpine-csp.min.js') }}"></script>
</body>
</html>
