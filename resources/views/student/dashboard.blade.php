<x-layouts.student title="Beranda">
    @php
        $formatDuration = fn(int $minutes): string => trim(
            ($minutes >= 60 ? intdiv($minutes, 60) . ' jam ' : '') . ($minutes % 60 > 0 ? ($minutes % 60) . ' menit' : '')
        );

        $startLabel = match (true) {
            $packageState !== 'active' => 'Perlu paket aktif',
            $ongoingAttempt !== null => 'Selesaikan tes berjalan',
            !Route::has('exam.start') => 'Segera hadir',
            default => null,
        };
    @endphp

    <div class="mb-8">
        <h1 class="text-2xl font-semibold">Halo, {{ $user->name }}</h1>
        <p class="mt-1 text-sm text-slate-500">Pantau paket, mulai tes, dan lihat hasil latihanmu di sini.</p>
    </div>

    @if ($ongoingAttempt)
        <div
            class="mb-6 flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="font-medium text-amber-900">Kamu punya tes yang belum selesai</p>
                <p class="text-sm text-amber-800">
                    {{ $ongoingAttempt->testVersion->title }} · {{ $ongoingAttempt->status_label }}
                </p>
            </div>

            @if (Route::has('exam.resume'))
                <a href="{{ route('exam.resume', $ongoingAttempt) }}"
                    class="rounded-md bg-amber-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-amber-700">
                    Lanjutkan
                </a>
            @endif
        </div>
    @endif

    <x-card title="Paket kamu" class="mb-6">
        @if (in_array($packageState, ['active', 'exhausted'], true))
            <div class="mb-4 flex items-baseline gap-2">
                <span class="text-3xl font-semibold text-blue-700">{{ $totalAttemptsLeft }}</span>
                <span class="text-sm text-slate-500">total sisa percobaan</span>
            </div>

            <ul class="divide-y divide-slate-100">
                @foreach ($activePackages as $userPackage)
                    <li @class([
                        'flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between',
                        'opacity-60' => $userPackage->attempts_left <= 0,
                    ])>
                        <div>
                            <p class="font-medium">
                                {{ $userPackage->package->name }}
                                @if ($userPackage->attempts_left <= 0)
                                    <x-badge tone="red" class="ml-2">Percobaan habis</x-badge>
                                @endif
                            </p>
                            <p class="text-sm text-slate-500">
                                {{ $userPackage->attempts_left }} dari {{ $userPackage->orderItem->max_attempts }} percobaan
                                tersisa
                            </p>
                        </div>

                        <div class="text-sm text-slate-500 sm:text-right">
                            <p>Berakhir <x-local-time :value="$userPackage->expires_at" format="d F Y, H:i" />
                            </p>
                            <p>{{ $userPackage->daysLeft() }} hari lagi</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($packageState === 'exhausted')
                <p class="mt-4 text-sm text-slate-600">Semua percobaan pada paket aktifmu sudah terpakai.</p>
            @endif

            <a href="{{ route('student.voucher.create') }}"
                class="mt-4 inline-block text-sm font-medium text-blue-700 hover:underline">
                Redeem voucher lain
            </a>
        @else
            <p class="text-sm text-slate-600">
                @if ($packageState === 'expired')
                    Paket kamu sudah berakhir. Redeem voucher baru untuk melanjutkan latihan.
                @else
                    Kamu belum punya paket. Redeem voucher dari email pembelian untuk mulai latihan.
                @endif
            </p>

            <a href="{{ route('student.voucher.create') }}"
                class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Redeem voucher
            </a>
        @endif
    </x-card>

    <div class="grid gap-6 lg:grid-cols-3">
        <x-card title="Tes tersedia" class="lg:col-span-2">
            <ul class="divide-y divide-slate-100">
                @forelse ($testVersions as $testVersion)
                    <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-medium">{{ $testVersion->title }}</p>
                                <x-badge :tone="$testVersion->kind === 'full' ? 'blue' : 'slate'">
                                    {{ $testVersion->kind === 'full' ? 'Full Test' : 'Mini Test' }}
                                </x-badge>
                            </div>

                            <p class="mt-1 text-sm text-slate-500">
                                @if ($testVersion->sections->isNotEmpty())
                                    {{ $testVersion->sections->pluck('skill')->map(fn($skill) => ucfirst($skill))->implode(' · ') }}
                                    @if ($testVersion->sections_sum_duration_min)
                                        · {{ $formatDuration((int) $testVersion->sections_sum_duration_min) }}
                                    @endif
                                @else
                                    Konten tes sedang disiapkan
                                @endif
                            </p>
                        </div>

                        @if ($startLabel === null)
                            <form method="POST" action="{{ route('exam.start', $testVersion) }}">
                                @csrf
                                <button type="submit"
                                    class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                                    Mulai tes
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                class="cursor-not-allowed rounded-md bg-slate-100 px-4 py-2 text-sm font-medium text-slate-400">
                                {{ $startLabel }}
                            </button>
                        @endif
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">Belum ada tes yang tersedia.</li>
                @endforelse
            </ul>
        </x-card>

        <x-card>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Hasil terakhir</h2>
                <a href="{{ route('student.attempts.index') }}"
                    class="text-sm font-medium text-blue-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recentAttempts as $attempt)
                    <li class="flex items-start justify-between gap-3 py-3">
                        <div>
                            <a href="{{ route('student.attempts.show', $attempt) }}"
                                class="text-sm font-medium text-blue-700 hover:underline">
                                {{ $attempt->testVersion->title }}
                            </a>
                            <p class="text-xs text-slate-500">
                                <x-local-time :value="$attempt->finished_at" format="d M Y" />
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-lg font-semibold">{{ $attempt->overall_band ?? '—' }}</p>
                            <x-badge :tone="$attempt->status_tone">{{ $attempt->status_label }}</x-badge>
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-slate-500">Belum ada hasil tes.</li>
                @endforelse
            </ul>
        </x-card>
    </div>
</x-layouts.student>