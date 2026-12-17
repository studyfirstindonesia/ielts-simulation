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
            @php
                $skill = $section->testSection->skill;
                $isEvaluatorGraded = in_array($skill, ['writing', 'speaking'], true);
                $evaluation = $section->evaluations->first();
            @endphp

            <x-card>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold">{{ ucfirst($skill) }}</h2>
                        <x-badge :tone="$section->status_tone" class="mt-1">{{ $section->status_label }}</x-badge>
                    </div>

                    <div class="text-right">
                        <p class="text-3xl font-semibold">{{ $section->band_score ?? '—' }}</p>
                        <p class="text-xs text-slate-500">Band</p>
                    </div>
                </div>

                @if ($section->status === 'graded')
                    @if (!$isEvaluatorGraded)
                        <p class="mt-4 text-sm text-slate-600">
                            Skor mentah: <span class="font-medium">{{ $section->raw_score }}</span>
                        </p>
                    @elseif ($evaluation)
                        <dl class="mt-4 space-y-2 text-sm">
                            @foreach ($section->testSection->criteriaLabels() as $index => $label)
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-slate-600">{{ $label }}</dt>
                                    <dd class="font-medium">{{ $evaluation->{'score_c' . ($index + 1)} ?? '—' }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        @if ($evaluation->feedback)
                            <div class="mt-4 rounded-md bg-slate-50 p-3">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Feedback evaluator</p>
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $evaluation->feedback }}</p>
                            </div>
                        @endif
                    @endif
                @elseif ($isEvaluatorGraded && $section->status === 'submitted')
                    <p class="mt-4 text-sm text-slate-600">
                        Jawabanmu sudah diterima dan sedang dinilai evaluator.
                    </p>
                @endif
            </x-card>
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