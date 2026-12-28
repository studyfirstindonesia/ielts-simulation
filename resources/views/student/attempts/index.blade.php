<x-layouts.student title="Riwayat Ujian">
    <header class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-[#172332]">Riwayat Ujian</h1>
        <p class="mt-1 text-sm text-slate-500">Lihat hasil ujian dan pantau progres belajarmu di sini.</p>
    </header>

    @php
        $hiddenForMode = array_filter([
            'month' => $selectedMonth !== 'all' ? $selectedMonth : null,
            'status' => $activeStatus,
        ]);
        $hiddenForMonth = array_filter([
            'mode' => $activeMode,
            'status' => $activeStatus,
        ]);
    @endphp

    <x-card class="p-5! sm:p-6!">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-sm font-semibold text-slate-700">Filter riwayat</span>

                @php
                    $modeOptions = [
                        ['value' => null, 'label' => 'Semua mode', 'dot' => null],
                        ['value' => 'practice', 'label' => 'Practice', 'dot' => 'bg-amber-700'],
                        ['value' => 'simulation', 'label' => 'Simulation', 'dot' => 'bg-[#126b72]'],
                    ];
                    $activeModeLabel = match ($activeMode) {
                        'practice' => 'Practice',
                        'simulation' => 'Simulation',
                        default => 'Semua mode',
                    };
                @endphp

                <details id="history-mode-picker" class="relative shrink-0">
                    <summary
                        class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b72]">
                        <span>{{ $activeModeLabel }}</span>
                        <x-heroicon-o-chevron-down class="size-4 text-slate-400" aria-hidden="true" />
                    </summary>

                    <div
                        class="absolute left-0 top-full z-30 mt-2 w-40 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                        @foreach ($modeOptions as $option)
                            @php
                                $isSelected = $activeMode === $option['value'];
                                $optionUrl = route('student.attempts.index', array_filter([
                                    ...$hiddenForMode,
                                    'mode' => $option['value'],
                                ]));
                            @endphp
                            <a href="{{ $optionUrl }}" @class([
                                'flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition-colors',
                                'border border-[#126b72] bg-[#e8f4f4] font-semibold text-[#126b72]' => $isSelected,
                                'border border-transparent font-medium text-slate-700 hover:bg-slate-50' => !$isSelected,
                            ])>
                                @if ($option['dot'] !== null)
                                    <span class="size-2 shrink-0 rounded-full {{ $option['dot'] }}" aria-hidden="true"></span>
                                @endif
                                <span>{{ $option['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </details>

                <script>
                    (() => {
                        const modePicker = document.getElementById('history-mode-picker');
                        if (!modePicker) return;

                        document.addEventListener('click', (event) => {
                            if (modePicker.open && !modePicker.contains(event.target)) {
                                modePicker.open = false;
                            }
                        });
                    })();
                </script>

                <x-month-year-picker id="history-month-picker" :action="route('student.attempts.index')"
                    param-name="month" :selected-month="$selectedMonth" :selected-label="$selectedMonthLabel"
                    :initial-year="$pickerInitialYear" :max-year="$maxYear" :max-month="$maxMonth"
                    :hidden-inputs="$hiddenForMonth" />
            </div>

            <a href="{{ request()->fullUrl() }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-[#126b72] bg-white px-3.5 py-1.5 text-sm font-semibold text-[#126b72] hover:bg-teal-50">
                Muat ulang
                <x-heroicon-o-arrow-path class="size-4" aria-hidden="true" />
            </a>
        </div>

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
                    @forelse ($attempts as $attempt)
                        <tr class="text-slate-700">
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($attempt->finished_at ?? $attempt->started_at)
                                    <x-local-time :value="$attempt->finished_at ?? $attempt->started_at" format="d M Y" />
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $attempt->testVersion->kind_label }}</td>
                            <td class="px-4 py-3 font-bold">
                                {{ $attempt->overall_band !== null ? number_format((float) $attempt->overall_band, 1, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($attempt->status === 'graded')
                                    <x-badge tone="green">Selesai</x-badge>
                                @elseif ($attempt->status === 'submitted')
                                    <x-badge tone="amber">Menunggu penilaian</x-badge>
                                @else
                                    <x-badge :tone="$attempt->status_tone">{{ $attempt->status_label }}</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if (in_array($attempt->status, ['submitted', 'graded'], true))
                                    <a href="{{ route('student.attempts.show', $attempt) }}"
                                        aria-label="Detail {{ $attempt->testVersion->title }}"
                                        class="inline-flex min-h-9 items-center rounded-md bg-[#3b6ef5] px-3 text-sm font-semibold text-white hover:bg-blue-700">
                                        Detail
                                    </a>
                                @elseif (Route::has('exam.resume'))
                                    <a href="{{ route('exam.resume', $attempt) }}"
                                        aria-label="Lanjutkan {{ $attempt->testVersion->title }}"
                                        class="inline-flex min-h-9 items-center rounded-md bg-amber-600 px-3 text-sm font-semibold text-white hover:bg-amber-700">
                                        Lanjutkan
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14 text-center">
                                <div class="mx-auto mb-4 grid size-12 place-items-center rounded-xl bg-[#eef6f6] text-[#126b72]"
                                    aria-hidden="true">
                                    <x-heroicon-o-calendar-days class="size-5" aria-hidden="true" />
                                </div>
                                <p class="text-base font-bold text-[#172332]">Belum ada riwayat ujian</p>
                                <p class="mt-1.5 text-xs text-slate-500">
                                    @if ($selectedMonthFullLabel)
                                        Tidak ada ujian pada {{ $selectedMonthFullLabel }}. Pilih bulan lain untuk melihat
                                        riwayat.
                                    @elseif ($activeMode)
                                        Tidak ada ujian pada mode {{ $activeMode === 'practice' ? 'Practice' : 'Simulation' }}.
                                    @elseif ($activeStatus)
                                        Tidak ada percobaan dengan status ini.
                                    @else
                                        Kamu belum pernah mengerjakan ujian. Mulai ujian pertamamu dari dashboard.
                                    @endif
                                </p>
                                <a href="{{ route('student.dashboard') }}#mulai-ujian"
                                    class="mt-5 inline-flex min-h-10 items-center rounded-lg bg-[#126b72] px-6 text-sm font-semibold text-white hover:bg-[#0f5c62]">
                                    Mulai Ujian
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($attempts->total() > 0)
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">
                    Menampilkan {{ $attempts->firstItem() }}–{{ $attempts->lastItem() }} dari {{ $attempts->total() }} ujian
                </p>

                @if ($attempts->hasPages())
                    <nav aria-label="Paginasi riwayat ujian" class="flex items-center gap-1.5">
                        @if ($attempts->onFirstPage())
                            <span class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-300"
                                aria-disabled="true">
                                <x-heroicon-o-chevron-left class="size-4" aria-hidden="true" />
                            </span>
                        @else
                            <a href="{{ $attempts->previousPageUrl() }}" aria-label="Halaman sebelumnya"
                                class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <x-heroicon-o-chevron-left class="size-4" aria-hidden="true" />
                            </a>
                        @endif

                        @foreach ($attempts->getUrlRange(1, $attempts->lastPage()) as $page => $url)
                            @if ($page === $attempts->currentPage())
                                <span aria-current="page"
                                    class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-xs font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-600 hover:bg-slate-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($attempts->hasMorePages())
                            <a href="{{ $attempts->nextPageUrl() }}" aria-label="Halaman berikutnya"
                                class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50">
                                <x-heroicon-o-chevron-right class="size-4" aria-hidden="true" />
                            </a>
                        @else
                            <span class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-300"
                                aria-disabled="true">
                                <x-heroicon-o-chevron-right class="size-4" aria-hidden="true" />
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        @endif
    </x-card>
</x-layouts.student>