<x-layouts.student title="Dashboard">
    @php
        $formatDuration = fn (int $minutes): string => trim(
            ($minutes >= 60 ? intdiv($minutes, 60) . ' jam ' : '') . ($minutes % 60 > 0 ? ($minutes % 60) . ' menit' : '')
        );
        $formatTimer = fn (int $seconds): string => sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
        $activeDaysLeft = $activePackages->isNotEmpty()
            ? $activePackages->min(fn ($userPackage) => $userPackage->daysLeft())
            : null;
        $stats = [
            ['label' => 'Sisa Percobaan', 'value' => $totalAttemptsLeft, 'suffix' => '', 'tone' => 'amber', 'icon' => 'book-open'],
            ['label' => 'Paket Aktif', 'value' => $activePackages->where('attempts_left', '>', 0)->count(), 'suffix' => '', 'tone' => 'teal', 'icon' => 'rectangle-stack'],
            ['label' => 'Masa Aktif', 'value' => $activeDaysLeft ?? '—', 'suffix' => $activeDaysLeft !== null ? 'hari' : '', 'tone' => 'green', 'icon' => 'calendar-days'],
            ['label' => 'Band Terakhir', 'value' => $scoreSummary['latest'] !== null ? number_format($scoreSummary['latest'], 1, ',', '.') : '—', 'suffix' => '', 'tone' => 'purple', 'icon' => 'chart-bar'],
        ];
        $modeOptions = [
            'practice' => ['label' => 'Practice', 'description' => 'Latihan santai, ada pembahasan', 'icon' => 'book-open'],
            'simulation' => ['label' => 'Simulation', 'description' => 'Ujian sesungguhnya, timer ketat', 'icon' => 'play'],
        ];
    @endphp

    <header class="mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-[#172332] ">Dashboard</h1>
    </header>

    @if ($ongoingAttempt)
        <section class="relative mb-6 overflow-hidden rounded-xl bg-gradient-to-r from-[#126b72] to-[#16828a] px-5 py-5 text-white shadow-sm sm:flex sm:items-center sm:justify-between sm:px-7">
            <span class="pointer-events-none absolute -right-4 -top-7 size-24 rounded-full bg-white/10" aria-hidden="true"></span>
            <span class="pointer-events-none absolute -bottom-9 right-24 size-20 rounded-full bg-white/10" aria-hidden="true"></span>
            <div class="relative flex items-center gap-4">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white/15 text-white" aria-hidden="true"><x-heroicon-o-play class="size-5" /></span>
                <div>
                    <p class="text-sm text-white/75">Kamu punya tes yang belum selesai</p>
                    <h2 class="mt-0.5 text-base font-semibold">{{ $ongoingAttempt->testVersion->title }}</h2>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-white/85">
                        <span class="font-semibold">{{ $ongoingAttempt->testVersion->kind_label }}</span>
                        <span aria-hidden="true">·</span>
                        <span>{{ $ongoingAttempt->testVersion->sections->pluck('skill')->map(fn ($skill) => ucfirst($skill))->implode(', ') }}</span>
                    </div>
                </div>
            </div>
            <div class="relative mt-4 flex items-center justify-between gap-3 sm:mt-0 sm:justify-end">
                @if ($ongoingRemainingSeconds !== null)
                    <span
                        class="inline-flex items-center gap-2 whitespace-nowrap text-sm font-semibold tabular-nums text-white"
                        data-countdown-seconds="{{ $ongoingRemainingSeconds }}"
                        aria-label="Sisa waktu ujian {{ $formatTimer($ongoingRemainingSeconds) }}"
                    >
                        <x-heroicon-o-clock class="size-4 shrink-0" aria-hidden="true" />
                        <span>Sisa waktu</span>
                        <time data-countdown-display>{{ $formatTimer($ongoingRemainingSeconds) }}</time>
                    </span>
                @else
                    <span class="text-sm text-white/85">Timer belum berjalan</span>
                @endif

                @if (Route::has('exam.resume'))
                    <a href="{{ route('exam.resume', $ongoingAttempt) }}" class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-white px-4 text-sm font-semibold text-[#126b72] hover:bg-teal-50">
                        Lanjutkan <x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                    </a>
                @else
                    <span class="inline-flex rounded-lg bg-white/15 px-4 py-2 text-sm font-semibold">Selesaikan tes berjalan</span>
                @endif
            </div>
        </section>
        <script>
            document.querySelectorAll('[data-countdown-seconds]').forEach((timer) => {
                let remaining = Number(timer.dataset.countdownSeconds);
                const display = timer.querySelector('[data-countdown-display]');
                const render = () => {
                    const hours = Math.floor(remaining / 3600);
                    const minutes = Math.floor((remaining % 3600) / 60);
                    const seconds = remaining % 60;
                    display.textContent = [hours, minutes, seconds].map((part) => String(part).padStart(2, '0')).join(':');
                    timer.setAttribute('aria-label', `Sisa waktu ujian ${display.textContent}`);
                };
                render();
                const interval = window.setInterval(() => {
                    remaining = Math.max(0, remaining - 1);
                    render();

                    if (remaining === 0) {
                        window.clearInterval(interval);
                    }
                }, 1000);
            });
        </script>
    @endif

    <section aria-label="Ringkasan" class="mb-6 grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
        @foreach ($stats as $stat)
            <article class="rounded-xl border border-[#e8edf2] bg-white p-4 shadow-sm sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                    <span @class([
                        'grid size-8 shrink-0 place-items-center rounded-lg text-sm font-bold',
                        'bg-teal-50 text-teal-700' => $stat['tone'] === 'teal',
                        'bg-amber-50 text-amber-700' => $stat['tone'] === 'amber',
                        'bg-green-50 text-green-700' => $stat['tone'] === 'green',
                        'bg-violet-50 text-violet-700' => $stat['tone'] === 'purple',
                    ]) aria-hidden="true"><x-dynamic-component :component="'heroicon-o-' . $stat['icon']" class="size-5" /></span>
                </div>
                <p @class([
                    'mt-3 text-2xl font-bold tabular-nums sm:text-3xl',
                    'text-violet-800' => $stat['tone'] === 'purple',
                    'text-[#202b3a]' => $stat['tone'] !== 'purple',
                ])>
                    {{ $stat['value'] }} <span class="text-xs font-medium text-slate-500 sm:text-sm">{{ $stat['suffix'] }}</span>
                </p>
            </article>
        @endforeach
    </section>

    <div class="mb-6 grid gap-4 xl:grid-cols-2">
        <x-card class="p-5! sm:p-6!">
            <div class="mb-4 flex items-center gap-3">
                <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-rectangle-stack class="size-5" /></span>
                <h2 class="text-base font-bold text-[#126b72]">Paket Saya</h2>
            </div>

            @if (in_array($packageState, ['active', 'exhausted'], true))
                <div class="divide-y divide-slate-100">
                    @foreach ($activePackages as $userPackage)
                        <div @class(['flex items-center justify-between gap-4 py-3', 'opacity-60' => $userPackage->attempts_left <= 0])>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $userPackage->package->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $userPackage->attempts_left }} dari {{ $userPackage->orderItem->max_attempts }} attempt
                                    @if ($userPackage->attempts_left <= 0)
                                        <span class="font-semibold text-amber-700">· Percobaan habis</span>
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 text-right text-xs text-slate-500">
                                <p>Aktif sampai</p>
                                <p class="mt-1 font-semibold text-slate-700"><x-local-time :value="$userPackage->expires_at" format="d M Y" /></p>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($packageState === 'exhausted')
                    <p class="mt-3 text-xs text-slate-500">Semua percobaan pada paket aktifmu sudah terpakai.</p>
                @endif
            @elseif ($packageState === 'expired')
                <p class="rounded-lg bg-amber-50 px-3 py-3 text-sm text-amber-800">Paket kamu sudah berakhir. Redeem voucher baru untuk melanjutkan latihan.</p>
            @else
                <p class="mb-3 text-xs leading-5 text-slate-500">Belum ada paket aktif. Masukkan kode voucher untuk mengaktifkan paketmu.</p>
                <p class="sr-only">Kamu belum punya paket.</p>
            @endif

            <form method="POST" action="{{ route('student.voucher.store') }}" class="mt-4">
                @csrf
                <div class="flex gap-2">
                    <label for="dashboard-voucher-code" class="sr-only">Masukkan kode voucher</label>
                    <input id="dashboard-voucher-code" name="code" type="text" value="{{ old('code') }}" required maxlength="20" autocomplete="off" placeholder="Masukkan kode voucher"
                        @class([
                            'min-w-0 flex-1 rounded-lg border px-3 py-2 text-sm uppercase tracking-wide placeholder:normal-case placeholder:tracking-normal focus:outline-none focus:ring-2 focus:ring-[#126b72]/20',
                            'border-red-400' => $errors->has('code'),
                            'border-slate-200' => ! $errors->has('code'),
                        ])>
                    <button type="submit" class="min-h-10 rounded-lg bg-[#126b72] px-4 text-sm font-semibold text-white hover:bg-[#0f5c62]">Redeem</button>
                </div>
                @error('code')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </form>

            <a href="{{ route('student.packages.index') }}" class="mt-3 inline-flex min-h-9 items-center rounded-lg border border-slate-200 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Beli Paket</a>
        </x-card>

        <x-card class="p-5! sm:p-6!" id="mulai-ujian">
            <div class="mb-4 flex items-center gap-3">
                <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-play class="size-5" /></span>
                <h2 class="text-base font-bold text-[#126b72]">Mulai Ujian</h2>
            </div>

            @if ($packageState !== 'active')
                <p class="mb-4 text-xs leading-5 text-slate-500">Tes berbayar memerlukan paket aktif.</p>
            @endif

                @foreach ($modeOptions as $key => $option)
                    @php
                        $isSelectedMode = $mode === $key;
                    @endphp
                    <section @class(['border-t border-slate-100 py-3', 'first:border-t-0 first:pt-0' => $loop->first])>
                        <div class="flex items-center gap-3">
                            <span @class([
                                'grid size-7 shrink-0 place-items-center rounded-md',
                                'bg-amber-50' => $key === 'practice',
                                'bg-teal-50' => $key === 'simulation',
                            ]) aria-hidden="true"><x-dynamic-component :component="'heroicon-o-' . $option['icon']" @class(['size-4', 'text-amber-700' => $key === 'practice', 'text-teal-700' => $key === 'simulation']) /></span>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-semibold text-slate-800">{{ $option['label'] }}</h3>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $option['description'] }}</p>
                            </div>
                            @if (! $isSelectedMode)
                                <a href="{{ route('student.dashboard', ['mode' => $key]) }}#mulai-ujian" class="shrink-0 rounded-md border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Pilih</a>
                            @endif
                        </div>

                        @if ($isSelectedMode)
                            @forelse ($testVersions as $testVersion)
                                @php
                                    $startLabel = match (true) {
                                        $ongoingAttempt !== null => 'Selesaikan tes berjalan',
                                        $testVersion->access === 'paid' && $packageState !== 'active' => 'Perlu paket aktif',
                                        ! Route::has('exam.start') => 'Segera hadir',
                                        default => null,
                                    };
                                @endphp
                                <div class="ml-10 mt-3 flex flex-col gap-2 border-t border-slate-100 pt-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-700">{{ $testVersion->title }}{{ $testVersion->access === 'free' ? ' · Gratis' : '' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $testVersion->sections->isNotEmpty() ? $testVersion->sections->pluck('skill')->map(fn ($skill) => ucfirst($skill))->implode(' · ') : 'Konten tes sedang disiapkan' }}
                                            @if ($testVersion->sections_sum_duration_min)
                                                · {{ $formatDuration((int) $testVersion->sections_sum_duration_min) }}
                                            @endif
                                        </p>
                                    </div>
                                    @if ($startLabel === null)
                                        <form method="POST" action="{{ route('exam.start', $testVersion) }}">
                                            @csrf
                                            <button type="submit" class="min-h-9 w-full rounded-md {{ $key === 'practice' ? 'bg-amber-400 text-[#382b08] hover:bg-amber-300' : 'bg-[#126b72] text-white hover:bg-[#0f5c62]' }} px-3 text-sm font-semibold sm:w-auto">Mulai</button>
                                        </form>
                                    @else
                                        <button type="button" disabled class="min-h-9 cursor-not-allowed rounded-md bg-slate-100 px-3 text-sm font-semibold text-slate-400">{{ $startLabel }}</button>
                                    @endif
                                </div>
                            @empty
                                <p class="ml-10 mt-2 text-xs text-slate-500">Belum ada tes {{ $option['label'] }} yang tersedia.</p>
                            @endforelse
                        @endif
                    </section>
                @endforeach
        </x-card>
    </div>

    <x-card class="mb-6 p-5! sm:p-6!" id="tren-skor">
        <div class="mb-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-chart-bar class="size-5" /></span>
                <h2 class="text-base font-bold text-[#126b72]">Tren Skor Band</h2>
            </div>
            <x-month-year-picker
                id="chart-month-picker"
                :action="route('student.dashboard')"
                param-name="chart_month"
                :selected-month="$selectedChartMonth"
                :selected-label="$selectedChartMonthLabel"
                :initial-year="$pickerInitialYear"
                :max-year="$maxYear"
                :max-month="$maxMonth"
                :hidden-inputs="$mode !== 'simulation' ? ['mode' => $mode] : []"
                anchor="tren-skor"
            />
        </div>
        @if ($scoreSummary['count'] === 0)
            <div class="flex min-h-28 flex-col items-center justify-center rounded-lg bg-[#f4f7f8] px-4 py-5 text-center">
                <span class="mb-2 grid size-8 place-items-center rounded-md bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-chart-bar class="size-4" /></span>
                <p class="text-xs font-semibold text-slate-800">Belum ada skor band</p>
                <p class="mt-1 text-xs text-slate-500">Skor akan muncul setelah kamu menyelesaikan ujian.</p>
                <span class="sr-only">Belum ada data skor.</span>
            </div>
        @elseif (count($chartPoints) === 0)
            <div class="flex min-h-28 flex-col items-center justify-center rounded-lg bg-[#f4f7f8] px-4 py-5 text-center">
                <p class="text-xs font-semibold text-slate-800">Belum ada skor band pada {{ $selectedChartMonthLabel }}</p>
                <a href="{{ route('student.dashboard', [...($mode !== 'simulation' ? ['mode' => $mode] : []), 'chart_month' => 'all']) }}#tren-skor" class="mt-2 inline-flex rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#126b72] hover:bg-slate-50">Tampilkan semua</a>
            </div>
        @else
            <p class="sr-only">Perkembangan skor berdasarkan hasil ujian yang sudah dinilai.</p>
            <x-score-chart :points="$chartPoints" />
        @endif
    </x-card>

    <x-card class="p-5! sm:p-6!">
        <div class="mb-4 flex items-center gap-3">
            <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-clipboard-document-list class="size-5" /></span>
            <h2 class="text-base font-bold text-[#126b72]">Riwayat Ujian</h2>
        </div>

        @if ($recentAttempts->isEmpty())
            <div class="flex min-h-28 flex-col items-center justify-center rounded-lg bg-[#f4f7f8] px-4 py-5 text-center">
                <span class="mb-2 grid size-8 place-items-center rounded-md bg-[#126b72] text-white" aria-hidden="true"><x-heroicon-o-clipboard-document-list class="size-4" /></span>
                <p class="text-xs font-semibold text-slate-800">Belum ada riwayat ujian</p>
                <p class="mt-1 text-xs text-slate-500">Ujian yang kamu kerjakan akan tampil di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-lg border border-[#e8edf2]">
                <table class="w-full min-w-162.5 border-collapse text-left text-sm">
                <thead class="bg-[#f2f4f8] text-slate-600">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold">Tanggal</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Mode</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Overall Band</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($recentAttempts as $attempt)
                        <tr class="text-slate-700">
                            <td class="whitespace-nowrap px-4 py-3"><x-local-time :value="$attempt->finished_at ?? $attempt->started_at" format="d M Y" /></td>
                            <td class="px-4 py-3">{{ $attempt->testVersion->kind_label }}</td>
                            <td class="px-4 py-3 font-bold">{{ $attempt->overall_band !== null ? number_format((float) $attempt->overall_band, 1, ',', '.') : '—' }}</td>
                            <td class="px-4 py-3"><x-badge :tone="$attempt->status_tone">{{ $attempt->status === 'graded' ? 'Selesai' : 'Menunggu penilaian' }}</x-badge></td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('student.attempts.show', $attempt) }}" class="inline-flex min-h-9 items-center rounded-md bg-[#3b6ef5] px-3 text-sm font-semibold text-white hover:bg-blue-700">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-layouts.student>
