<x-layouts.student :title="'Pembahasan · ' . $attempt->testVersion->title">
    <a href="{{ route('student.attempts.show', $attempt) }}" class="text-sm text-slate-500 hover:text-slate-800">←
        Kembali ke hasil</a>

    <h1 class="mb-6 mt-3 text-2xl font-semibold">Pembahasan · {{ $attempt->testVersion->title }}</h1>

    @forelse ($testSections as $testSection)
        @php
            $questions = $testSection->questionGroups->flatMap->questions;
            $correctCount = $questions->filter(fn($question) => $answers->get($question->id)?->is_correct === true)->count();
            $attemptSection = $attemptSections->get($testSection->id);
            $number = 0;
        @endphp

        <x-card class="mb-6">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-lg font-semibold">{{ ucfirst($testSection->skill) }}</h2>
                <p class="text-sm text-slate-500">
                    {{ $correctCount }} benar dari {{ $questions->count() }} soal
                    @if ($attemptSection?->band_score !== null)
                        · Band {{ $attemptSection->band_score }}
                    @endif
                </p>
            </div>

            @foreach ($testSection->questionGroups as $group)
                @if ($group->instruction)
                    <p class="mb-3 mt-4 rounded-md bg-slate-50 p-3 text-sm text-slate-600">{{ $group->instruction }}</p>
                @endif

                <ol class="divide-y divide-slate-100">
                    @foreach ($group->questions as $question)
                        @php
                            $number++;
                            $answer = $answers->get($question->id);
                            $given = $answer?->answer_text;
                            $hasAnswered = $given !== null && trim($given) !== '';

                            [$stateLabel, $stateTone] = match (true) {
                                !$hasAnswered => ['Tidak dijawab', 'slate'],
                                $answer->is_correct === true => ['Benar', 'green'],
                                $answer->is_correct === false => ['Salah', 'red'],
                                default => ['Belum dinilai', 'amber'],
                            };
                        @endphp

                        <li class="py-4">
                            <div class="flex items-start justify-between gap-3">
                                <p class="whitespace-pre-line text-sm font-medium">{{ $number }}. {{ $question->body }}</p>
                                <x-badge :tone="$stateTone" class="shrink-0">{{ $stateLabel }}</x-badge>
                            </div>

                            <dl class="mt-2 space-y-1 text-sm">
                                <div class="flex gap-2">
                                    <dt class="text-slate-500">Jawabanmu:</dt>
                                    <dd class="font-medium">{{ $hasAnswered ? $given : '—' }}</dd>
                                </div>
                                <div class="flex gap-2">
                                    <dt class="text-slate-500">Jawaban benar:</dt>
                                    <dd class="font-medium">{{ $question->correct_answer_text ?? '—' }}</dd>
                                </div>
                            </dl>

                            @if ($question->explanation)
                                <div class="mt-3 rounded-md bg-blue-50 p-3">
                                    <p class="text-xs font-medium uppercase tracking-wide text-blue-700">Pembahasan</p>
                                    <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $question->explanation }}</p>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endforeach
        </x-card>
    @empty
        <x-card>
            <p class="text-sm text-slate-500">Tes ini tidak memiliki soal Listening atau Reading untuk dibahas.</p>
        </x-card>
    @endforelse
</x-layouts.student>