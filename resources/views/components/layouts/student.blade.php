@props(['title' => 'Dashboard'])

@php
    $navigation = [
        ['label' => 'Dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard'],
        ['label' => 'Beli Paket', 'route' => 'student.packages.index', 'active' => 'student.packages.*'],
        ['label' => 'Riwayat Ujian', 'route' => 'student.attempts.index', 'active' => 'student.attempts.*'],
        ['label' => 'Pengaturan Akun', 'route' => 'student.profile.show', 'active' => 'student.profile.*'],
    ];
    $profileInitials = collect(explode(' ', trim(auth()->user()->name)))
        ->take(2)
        ->map(fn (string $name): string => mb_strtoupper(mb_substr($name, 0, 1)))
        ->implode('');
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
    <body class="min-h-screen bg-[#f5f6fa] font-sans text-[#202b3a] antialiased">
        <header class="fixed inset-x-0 top-0 z-30 h-16 border-b border-slate-200 bg-white">
            <div class="flex h-full items-center">
                <a href="{{ route('student.dashboard') }}" class="flex h-full w-32 shrink-0 items-center px-3 sm:w-40 sm:px-5 lg:w-60">
                    <img src="{{ asset('images/logo.png') }}" alt="Study First" class="h-auto w-full max-w-40 object-contain">
                </a>

                <div class="flex min-w-0 flex-1 items-center justify-end gap-2 px-3 sm:px-5 lg:px-8">
                    <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                        <x-student-notifications />

                        <details class="group relative" data-header-popup>
                            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full py-1 pl-1 pr-1.5 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b72] sm:gap-2.5 sm:pr-2">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-[#d9eeee] text-sm font-bold text-[#126b72]">{{ $profileInitials }}</span>
                                <span class="hidden max-w-36 truncate text-sm font-semibold text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                                <x-heroicon-o-chevron-down class="hidden size-4 text-slate-500 sm:block" aria-hidden="true" />
                            </summary>

                            <div class="absolute right-0 top-full z-40 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                                <div class="border-b border-slate-100 px-3 py-2">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 cursor-pointer">Keluar</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </header>

        <div class="min-h-screen pt-16 lg:pl-60">
            <aside class="border-b border-slate-200 bg-white lg:fixed lg:top-16 lg:bottom-0 lg:left-0 lg:z-20 lg:flex lg:w-60 lg:flex-col lg:border-b-0 lg:border-r">
                <nav aria-label="Menu utama" class="flex gap-1 py-2 lg:flex-1 lg:flex-col lg:overflow-visible lg:py-5">
                    @foreach ($navigation as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @if (request()->routeIs($item['active'])) aria-current="page" @endif
                            @class([
                                'shrink-0 px-5 py-2.5 text-sm font-medium transition-colors',
                                'bg-[#126b72] text-white' => request()->routeIs($item['active']),
                                'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs($item['active']),
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <main id="konten" class="mx-auto w-full min-w-0 max-w-360 px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                @if (session('status'))
                    <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

        <script>
            (() => {
                const popups = Array.from(document.querySelectorAll('details[data-header-popup]'));
                if (!popups.length) return;

                popups.forEach((popup) => {
                    popup.addEventListener('toggle', () => {
                        if (!popup.open) return;
                        popups.forEach((other) => {
                            if (other !== popup) {
                                other.open = false;
                            }
                        });
                    });
                });

                document.addEventListener('click', (event) => {
                    popups.forEach((popup) => {
                        if (popup.open && !popup.contains(event.target)) {
                            popup.open = false;
                        }
                    });
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape') return;
                    popups.forEach((popup) => {
                        popup.open = false;
                    });
                });
            })();
        </script>
    </body>
</html>
