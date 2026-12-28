@props(['section', 'evaluation' => null, 'usesAiReview' => false])

@php
    $skill = $section->testSection->skill;
    $isEvaluatorGraded = in_array($skill, ['writing', 'speaking'], true);

    $statusLabel = ($usesAiReview && $isEvaluatorGraded && $section->status === 'submitted')
        ? 'Sedang dinilai'
        : $section->status_label;
@endphp

<x-card class="break-inside-avoid">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold">{{ ucfirst($skill) }}</h2>
            <x-badge :tone="$section->status_tone" class="mt-1">{{ $statusLabel }}</x-badge>
        </div>

        <div class="text-right">
            <p class="text-3xl font-bold text-[#126b72] tabular-nums">{{ $section->band_score !== null ? number_format((float) $section->band_score, 1, ',', '.') : '—' }}</p>
            <p class="text-xs text-slate-500">Band</p>
        </div>
    </div>

    @if ($section->status === 'graded')
        @if (!$isEvaluatorGraded)
            <p class="mt-4 text-sm text-slate-600">
                Skor mentah: <span class="font-medium">{{ $section->raw_score }}</span>
            </p>
        @elseif ($evaluation)
            <x-badge :tone="$evaluation->source === 'human' ? 'green' : 'slate'" class="mt-4">
                {{ $evaluation->source === 'human' ? 'Dinilai evaluator' : 'Penilaian otomatis (AI)' }}
            </x-badge>

            <dl class="mt-3 space-y-2 text-sm">
                @foreach ($section->testSection->criteriaLabels() as $index => $label)
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-600">{{ $label }}</dt>
                        <dd class="font-medium">{{ $evaluation->{'score_c' . ($index + 1)} ?? '—' }}</dd>
                    </div>
                @endforeach
            </dl>

            @if ($evaluation->feedback)
                <div class="mt-4 rounded-lg bg-[#f1f8f8] p-3">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        {{ $evaluation->source === 'human' ? 'Feedback evaluator' : 'Feedback AI' }}
                    </p>
                    <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $evaluation->feedback }}</p>
                </div>
            @endif
        @endif
    @elseif ($isEvaluatorGraded && $section->status === 'submitted')
        <p class="mt-4 text-sm text-slate-600">
            {{ $usesAiReview ? 'Jawabanmu sudah diterima dan sedang dinilai.' : 'Jawabanmu sudah diterima dan sedang dinilai evaluator.' }}
        </p>
    @elseif ($isEvaluatorGraded && in_array($section->status, ['pending', 'ongoing'], true))
        <p class="mt-4 text-sm text-slate-600">
            {{ $usesAiReview ? 'Penilaian Writing/Speaking akan diproses setelah jawaban dikirim.' : 'Writing/Speaking akan dinilai evaluator setelah jawaban dikirim.' }}
        </p>
    @endif
</x-card>