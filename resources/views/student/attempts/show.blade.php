<x-layouts.student :title="'Hasil · ' . $attempt->testVersion->title">
    <a href="{{ route('student.attempts.index') }}" class="text-sm text-slate-500 hover:text-slate-800">← Kembali ke
        riwayat</a>

    <div class="mb-6 mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold">{{ $attempt->testVersion->title }}</h1>
                <x-badge :tone="$attempt->status_tone">{{ $attempt->status_label }}</x-badge>
            </div>

            <p class="mt-1 text-sm text-slate-500">
                @if ($attempt->started_at)
                    Dimulai <x-local-time :value="$attempt->started_at" />
                @endif
                @if ($attempt->finished_at)
                    · selesai <x-local-time :value="$attempt->finished_at" />
                @endif
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-6 py-4 text-center shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">Overall band</p>
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('student.attempts.report', $attempt) }}" target="_blank"
                    class="rounded-md bg-white px-4 py-2 text-sm font-medium text-slate-700 ring-1 ring-slate-300 hover:bg-slate-50">
                    Laporan hasil (cetak / PDF)
                </a>

                @can('review', $attempt)
                    <a href="{{ route('student.attempts.review', $attempt) }}"
                        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Lihat pembahasan
                    </a>
                @endcan

                @unless ($attempt->testVersion->isPractice())
                    <p class="text-sm text-slate-500">Pembahasan soal hanya tersedia untuk mode Practice.</p>
                @endunless
            </div>
            <p class="text-4xl font-semibold text-blue-700">{{ $attempt->overall_band ?? '—' }}</p>
        </div>
    </div>

    @if ($attempt->overall_band === null)
        <div class="mb-6 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            Overall band akan muncul setelah semua skill selesai dinilai.
        </div>
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($sections as $section)
            <x-section-result :section="$section" :evaluation="$section->displayedEvaluation($usesAiReview)"
                :uses-ai-review="$usesAiReview" />
        @endforeach
    </div>

    @if ($attempt->certificate && $attempt->certificate->revoked_at === null)
        <x-card class="mt-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold">Sertifikat tersedia</h2>
                    <p class="text-sm text-slate-500">No. seri {{ $attempt->certificate->serial_no }}</p>
                </div>

                <a href="{{ route('student.certificates.download', $attempt->certificate) }}"
                    class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">
                    Unduh PDF
                </a>
            </div>
        </x-card>
    @endif
</x-layouts.student>