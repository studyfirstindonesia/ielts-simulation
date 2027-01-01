<x-layouts.report :title="'Laporan · ' . $attempt->testVersion->title">
    <div class="report-toolbar mb-6 flex items-center justify-between gap-3">
        <a href="{{ route('student.attempts.show', $attempt) }}" class="text-sm text-[#126b72] hover:text-[#0f5c62]">←
            Kembali ke hasil</a>

        <button type="button" onclick="window.print()"
            class="rounded-lg bg-[#126b72] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0f5c62]">
            Cetak / simpan sebagai PDF
        </button>
    </div>

    <article data-printable-report
        class="rounded-2xl border border-[#e8edf2] bg-white p-6 shadow-sm sm:p-8 print:border-0 print:p-0 print:shadow-none">
        <header class="border-b border-[#dce8e9] pb-5">
            <p class="text-sm font-bold text-[#126b72]">{{ config('app.name') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#172332]">Laporan Hasil Tes</h1>
        </header>

        <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-slate-500">Nama</dt>
                <dd class="mt-0.5 font-semibold text-slate-800">{{ $user->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Email</dt>
                <dd class="mt-0.5 font-semibold text-slate-800">{{ $user->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tes</dt>
                <dd class="mt-0.5 font-semibold text-slate-800">{{ $attempt->testVersion->title }} ({{ $attempt->testVersion->kind_label }})</dd>
            </div>
            <div>
                <dt class="text-slate-500">Waktu</dt>
                <dd class="mt-0.5 font-semibold text-slate-800">
                    <x-local-time :value="$attempt->started_at" />
                    @if ($attempt->finished_at)
                        – <x-local-time :value="$attempt->finished_at" format="H:i" />
                    @endif
                </dd>
            </div>
        </dl>

        <div class="my-6 rounded-2xl bg-gradient-to-r from-[#0e5a61] to-[#14747c] px-5 py-6 text-center text-white">
            <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Overall Band Score</p>
            <p class="mt-1 text-5xl font-bold tabular-nums">{{ $attempt->overall_band !== null ? number_format((float) $attempt->overall_band, 1, ',', '.') : '—' }}<span class="ml-1 text-lg font-medium text-white/75">/ 9</span></p>
            @if ($attempt->overall_band === null)
                <p class="mt-2 text-sm text-white/85">
                    {{ $attempt->status === 'graded' ? 'Konversi band belum tersedia untuk hasil ini.' : 'Menunggu semua skill selesai dinilai.' }}
                </p>
            @else
                <p class="mt-2 text-sm text-white/85">Skor gabungan dari empat keterampilan.</p>
            @endif
        </div>

        <section class="mb-6">
            <div class="mb-3">
                    <h2 class="text-base font-bold text-[#172332]">Band per keterampilan</h2>
                <p class="mt-1 text-xs text-slate-500">Skor Listening, Reading, Writing, dan Speaking</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($sections as $section)
                        <x-section-result :section="$section" :evaluation="$section->displayedEvaluation($usesAiReview)"
                            :uses-ai-review="$usesAiReview" />
                    @endforeach
            </div>
        </section>

        @if ($attempt->testVersion->isPractice())
            <section class="mt-8 border-t border-[#dce8e9] pt-6">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-[#126b72]">Pembahasan soal</h2>
                    <p class="mt-1 text-sm text-slate-500">Pembahasan Listening dan Reading untuk mode Practice.</p>
                </div>

                @forelse ($reviewSections as $testSection)
                    @php $number = 0; @endphp
                    <div class="mb-6 last:mb-0">
                        <h3 class="mb-3 text-sm font-bold text-[#126b72]">{{ ucfirst($testSection->skill) }}</h3>

                        @foreach ($testSection->questionGroups as $group)
                            @if ($group->instruction)
                                <p class="mb-3 rounded-lg bg-[#f4f7f8] p-3 text-sm text-slate-600">{{ $group->instruction }}</p>
                            @endif

                            <ol class="space-y-3">
                                @foreach ($group->questions as $question)
                                    @php
                                        $number++;
                                        $answer = $attemptAnswers->get($question->id);
                                        $given = $answer?->answer_text;
                                        $hasAnswered = $given !== null && trim($given) !== '';
                                        [$stateLabel, $stateTone] = match (true) {
                                            ! $hasAnswered => ['Tidak dijawab', 'slate'],
                                            $answer->is_correct === true => ['Benar', 'green'],
                                            $answer->is_correct === false => ['Salah', 'red'],
                                            default => ['Belum dinilai', 'amber'],
                                        };
                                    @endphp

                                    <li class="break-inside-avoid rounded-xl border border-[#e8edf2] p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="whitespace-pre-line text-sm font-semibold text-slate-800">{{ $number }}. {{ $question->body }}</p>
                                            <x-badge :tone="$stateTone" class="shrink-0">{{ $stateLabel }}</x-badge>
                                        </div>

                                        <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                                            <div>
                                                <dt class="text-xs font-medium text-slate-500">Jawabanmu</dt>
                                                <dd class="mt-0.5 font-semibold text-slate-800">{{ $hasAnswered ? $given : '—' }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-slate-500">Jawaban benar</dt>
                                                <dd class="mt-0.5 font-semibold text-emerald-700">{{ $question->correct_answer_text ?? '—' }}</dd>
                                            </div>
                                        </dl>

                                        @if ($question->explanation)
                                            <div class="mt-3 rounded-lg bg-[#f1f8f8] p-3">
                                                <p class="text-xs font-bold uppercase tracking-wide text-[#126b72]">Pembahasan</p>
                                                <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $question->explanation }}</p>
                                            </div>
                                        @else
                                            <p class="mt-3 text-xs italic text-slate-500">Pembahasan belum tersedia.</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        @endforeach
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada soal Listening atau Reading untuk dibahas.</p>
                @endforelse
            </section>
        @endif

        <footer class="mt-8 border-t border-[#dce8e9] pt-4 text-xs leading-relaxed text-slate-500">
            Laporan ini dibuat otomatis pada <x-local-time :value="now()" />.
            @if ($attempt->overall_band === null && $attempt->status !== 'graded')
                Skor akhir akan tersedia setelah semua skill selesai dinilai.
            @endif
        </footer>
    </article>

</x-layouts.report>
