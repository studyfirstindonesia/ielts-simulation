@props(['title' => 'Masuk'])

<!DOCTYPE html lang="id">
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 font-sans text-slate-800 antialiased">
    <main class="w-full max-w-md">
        <p class="mb-6 text-center text-xl font-semibold text-blue-700">{{ config('app.name') }}</p>
        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            {{ $slot }}
        </div>
    </main>
</body>

</html>