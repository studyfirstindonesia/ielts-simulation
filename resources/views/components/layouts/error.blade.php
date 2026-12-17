@props(['code', 'title', 'message', 'home' => null])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ config('app.name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 font-sans text-slate-800 antialiased">
    <main class="w-full max-w-md text-center">
        <p class="text-5xl font-semibold text-blue-700">{{ $code }}</p>
        <h1 class="mt-4 text-xl font-semibold">{{ $title }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $message }}</p>

        <a href="{{ $home ?? url('/') }}"
            class="mt-6 inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Kembali ke beranda
        </a>
    </main>
</body>

</html>