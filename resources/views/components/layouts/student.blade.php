@props(['title' => 'Dashboard'])

@php
    $navigation = [
        ['label' => 'Beranda', 'route' => 'student.dashboard', 'active' => 'student.dashboard'],
        ['label' => 'Paket', 'route' => 'student.packages.index', 'active' => 'student.packages.*'],
        ['label' => 'Voucher', 'route' => 'student.voucher.create', 'active' => 'student.voucher.*'],
        ['label' => 'Riwayat', 'route' => 'student.attempts.index', 'active' => 'student.attempts.*'],
        ['label' => 'Sertifikat', 'route' => 'student.certificates.index', 'active' => 'student.certificates.*'],
        ['label' => 'Profil', 'route' => 'student.profile.show', 'active' => 'student.profile.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} · {{ config('app.name') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('student.dashboard') }}" class="text-lg font-semibold text-blue-700">
                    {{ config('app.name') }}
                </a>

                <nav aria-label="Menu utama" class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                    @foreach ($navigation as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @if (request()->routeIs($item['active'])) aria-current="page" @endif
                            @class([
                                'font-medium',
                                'text-blue-700' => request()->routeIs($item['active']),
                                'text-slate-600 hover:text-slate-900' => ! request()->routeIs($item['active']),
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-slate-900">Keluar</button>
                    </form>
                </nav>
            </div>
        </header>

        <main id="konten" class="mx-auto max-w-6xl px-4 py-8">
            @if (session('status'))
                <div role="status" class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>