<x-layouts.student :title="'Detail Hasil · ' . $attempt->testVersion->title">
    @php
        $isPractice = $attempt->testVersion->isPractice();
        $isGraded = $attempt->status === 'graded';
        $hasCertificate = $attempt->certificate && ! $attempt->certificate->isRevoked();
        $resultDate = $attempt->finished_at ?? $attempt->started_at;

        $skillThemes = [
            'listening' => ['box' => 'bg-blue-50 text-blue-600', 'bar' => 'bg-blue-600', 'track' => 'bg-blue-100'],
            'reading' => ['box' => 'bg-amber-50 text-amber-700', 'bar' => 'bg-amber-700', 'track' => 'bg-amber-100'],
            'writing' => ['box' => 'bg-emerald-50 text-emerald-700', 'bar' => 'bg-emerald-700', 'track' => 'bg-emerald-100'],
            'speaking' => ['box' => 'bg-purple-50 text-purple-600', 'bar' => 'bg-purple-600', 'track' => 'bg-purple-100'],
        ];
    @endphp

    <a href="{{ route('student.attempts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#126b72] hover:underline">
        <span aria-hidden="true">&lsaquo;</span>
        Kembali ke riwayat
    </a>

    <header class="mb-6 mt-2">
        <h1 class="text-2xl font-bold tracking-tight text-[#172332]">Detail Hasil</h1>
        <p class="mt-1 text-xs text-slate-500 sm:text-sm">
            IELTS {{ $attempt->testVersion->kind_label }}
            @if ($resultDate)
                · <x-local-time :value="$resultDate" format="d M Y" />
            @endif
        </p>
        <span class="sr-only">{{ $attempt->testVersion->title }}</span>
    </header>

    <section class="mb-7 grid gap-4 lg:grid-cols-12">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0e5a61] to-[#14747c] p-6 text-white shadow-sm lg:col-span-7">
            <div class="pointer-events-none absolute -top-10 right-16 size-44 rounded-full bg-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-14 -right-6 size-32 rounded-full bg-white/10" aria-hidden="true"></div>

            <div class="relative">
                <p class="text-xs font-medium text-white/85">Overall Band</p>
                <div class="mt-2 flex items-baseline gap-2">
                    @if ($attempt->overall_band !== null)
                        <span class="text-4xl font-bold tracking-tight tabular-nums sm:text-5xl">{{ number_format((float) $attempt->overall_band, 1, ',', '.') }}</span>
                        <span class="sr-only">{{ $attempt->overall_band }}</span>
                    @else
                        <span class="text-4xl font-bold tracking-tight sm:text-5xl">—</span>
                    @endif
                    <span class="text-base font-medium text-white/80">/ 9</span>
                </div>
                <p class="mt-3 text-xs text-white/85">
                    @if ($attempt->overall_band !== null)
                        Skor gabungan dari empat keterampilan.
                    @elseif ($isGraded)
                        Konversi band belum tersedia untuk hasil ini.
                    @else
                        Menunggu Penilaian
                    @endif
                </p>
                @if ($attempt->overall_band === null && ! $isGraded)
                    <span class="sr-only">Overall band akan muncul setelah semua skill selesai dinilai.</span>
                @endif
            </div>
        </div>

        <div class="flex flex-col justify-between rounded-2xl border border-[#e8edf2] bg-white p-6 shadow-sm lg:col-span-5">
            <div>
                <h2 class="text-base font-bold text-[#172332]">Dokumen hasil</h2>
                <p class="mt-1 text-xs text-slate-500">
                    @if (! $isGraded)
                        Tersedia setelah penilaian selesai.
                    @elseif (! $hasCertificate)
                        Hanya laporan yang tersedia untuk hasil ini.
                    @else
                        Unduh laporan skor dan sertifikat Anda.
                    @endif
                </p>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                @if ($isGraded)
                    <a
                        href="{{ route('student.attempts.report', $attempt) }}"
                        data-print-report
                        class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#126b72] px-4 text-sm font-semibold text-white hover:bg-[#0f5c62]"
                    >
                        Unduh Laporan
                        <x-heroicon-o-arrow-down-tray class="size-4" aria-hidden="true" />
                    </a>
                @else
                    <button
                        type="button"
                        disabled
                        class="inline-flex min-h-10 cursor-not-allowed items-center gap-2 rounded-lg bg-[#eef2f6] px-4 text-sm font-semibold text-slate-500"
                    >
                        Unduh Laporan
                        <x-heroicon-o-arrow-down-tray class="size-4" aria-hidden="true" />
                    </button>
                @endif

                @if ($hasCertificate)
                    <a
                        href="{{ route('student.certificates.download', $attempt->certificate) }}"
                        class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#126b72] bg-white px-4 text-sm font-semibold text-[#126b72] hover:bg-teal-50"
                    >
                        Unduh Sertifikat
                        <x-heroicon-o-document-text class="size-4" aria-hidden="true" />
                    </a>
                @else
                    <button
                        type="button"
                        disabled
                        class="inline-flex min-h-10 cursor-not-allowed items-center gap-2 rounded-lg bg-[#eef2f6] px-4 text-sm font-semibold text-slate-500"
                    >
                        Unduh Sertifikat
                        <x-heroicon-o-document-text class="size-4" aria-hidden="true" />
                    </button>
                @endif
            </div>
        </div>
    </section>

    <section class="mb-6">
        <div class="mb-4 flex items-center justify-between gap-4">
            <h2 class="text-base font-bold text-[#172332]">Band per keterampilan</h2>
            <span class="text-xs text-slate-500">Skala band 0–9</span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($sections as $section)
                @php
                    $skill = $section->testSection->skill;
                    $theme = $skillThemes[$skill] ?? $skillThemes['listening'];
                    $evaluation = $section->displayedEvaluation($usesAiReview);
                    $isEvaluatorGraded = in_array($skill, ['writing', 'speaking'], true);
                    $bandValue = $section->band_score !== null ? (float) $section->band_score : null;
                    $barPercent = $bandValue !== null ? round(min(9.0, max(0.0, $bandValue)) / 9 * 100, 1) : 0;
                @endphp

                <article class="rounded-xl border border-[#e8edf2] bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg {{ $theme['box'] }}" aria-hidden="true">
                            @if ($skill === 'listening')
                                <x-heroicon-o-speaker-wave class="size-4" />
                            @elseif ($skill === 'reading')
                                <x-heroicon-o-book-open class="size-4" />
                            @elseif ($skill === 'writing')
                                <x-heroicon-o-pencil-square class="size-4" />
                            @else
                                <x-heroicon-o-microphone class="size-4" />
                            @endif
                        </span>
                        <h3 class="text-sm font-semibold text-slate-800">{{ ucfirst($skill) }}</h3>
                    </div>

                    @if ($section->status === 'graded')
                        @if ($bandValue !== null)
                            <p class="mt-4 text-3xl font-bold text-[#126b72] tabular-nums">
                                {{ number_format($bandValue, 1, ',', '.') }}
                                <span class="sr-only">{{ $section->band_score }}</span>
                            </p>
                            <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full {{ $theme['track'] }}">
                                <div class="h-full rounded-full {{ $theme['bar'] }}" style="width: {{ $barPercent }}%"></div>
                            </div>
                        @endif

                        @if (! $isEvaluatorGraded && $section->raw_score !== null)
                            <p class="mt-3 text-sm text-slate-600">Skor mentah: {{ $section->raw_score }}</p>
                        @endif
                    @else
                        <div class="mt-5">
                            <x-badge tone="amber">{{ $isEvaluatorGraded && ! $usesAiReview ? 'Menunggu evaluator' : 'Menunggu penilaian' }}</x-badge>
                            @if ($isEvaluatorGraded)
                                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                    {{ $usesAiReview ? 'Jawaban Writing/Speaking sedang diproses untuk penilaian.' : 'Jawaban Writing/Speaking sedang dinilai evaluator.' }}
                                </p>
                            @else
                                <span class="sr-only">{{ $section->status_label }}</span>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    @php
        $gradedEvaluations = $sections->filter(function ($section) use ($usesAiReview): bool {
            $skill = $section->testSection->skill;
            return in_array($skill, ['writing', 'speaking'], true)
                && $section->status === 'graded'
                && $section->displayedEvaluation($usesAiReview) !== null;
        });
    @endphp

    @if ($gradedEvaluations->isNotEmpty())
        <section class="mb-6 rounded-2xl border border-[#e8edf2] bg-white p-5 shadow-sm sm:p-6">
            <h2 class="mb-4 text-base font-bold text-[#126b72]">Catatan & Feedback Penilaian</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($gradedEvaluations as $section)
                    @php
                        $evaluation = $section->displayedEvaluation($usesAiReview);
                    @endphp
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold uppercase tracking-wide text-slate-700">{{ ucfirst($section->testSection->skill) }}</h3>
                            <x-badge :tone="$evaluation->source === 'human' ? 'green' : 'slate'">
                                {{ $evaluation->source === 'human' ? 'Dinilai evaluator' : 'Penilaian otomatis (AI)' }}
                            </x-badge>
                        </div>
                        <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($section->testSection->criteriaLabels() as $index => $label)
                                <div class="flex items-center justify-between gap-3 rounded-lg bg-[#f4f7f8] px-3 py-2">
                                    <dt class="text-xs text-slate-600">{{ $label }}</dt>
                                    <dd class="text-sm font-bold tabular-nums text-[#126b72]">{{ $evaluation->{'score_c' . ($index + 1)} ?? '—' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        @if ($evaluation->feedback)
                            <p class="mt-3 text-xs font-semibold text-slate-700">{{ $evaluation->source === 'human' ? 'Feedback evaluator' : 'Feedback AI' }}</p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $evaluation->feedback }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($isPractice)
        <section class="rounded-2xl border border-[#e8edf2] bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex items-center gap-3">
                <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true">
                    <x-heroicon-o-book-open class="size-4" />
                </span>
                <h2 class="text-base font-bold text-[#126b72]">Pembahasan</h2>
                <a href="{{ route('student.attempts.review', $attempt) }}" class="ml-auto text-sm text-[#126b72] hover:underline">Buka pembahasan lengkap</a>
            </div>

            @forelse ($reviewSections as $testSection)
                @php $number = 0; @endphp
                <div class="mt-5 first:mt-0">
                    <h3 class="mb-2.5 text-sm font-bold text-[#126b72]">{{ ucfirst($testSection->skill) }}</h3>

                    <div class="space-y-2.5">
                        @foreach ($testSection->questionGroups as $group)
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

                                <details class="group rounded-lg border border-slate-200 bg-white">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50/70">
                                        <span class="text-xs font-semibold text-slate-800">Soal {{ $number }}</span>
                                        <span class="flex items-center gap-2.5">
                                            <x-badge :tone="$stateTone">{{ $stateLabel }}</x-badge>
                                            <x-heroicon-o-chevron-down class="size-4 text-slate-400 transition-transform duration-150 group-open:rotate-180" aria-hidden="true" />
                                        </span>
                                    </summary>

                                    <div class="border-t border-slate-100 px-4 py-3 text-sm">
                                        <p class="whitespace-pre-line font-medium text-slate-800">{{ $question->body }}</p>

                                        <dl class="mt-3 space-y-1">
                                            <div class="flex gap-2">
                                                <dt class="text-slate-500">Jawabanmu:</dt>
                                                <dd class="font-semibold text-slate-800">{{ $hasAnswered ? $given : '—' }}</dd>
                                            </div>
                                            <div class="flex gap-2">
                                                <dt class="text-slate-500">Jawaban benar:</dt>
                                                <dd class="font-semibold text-emerald-700">{{ $question->correct_answer_text ?? '—' }}</dd>
                                            </div>
                                        </dl>

                                        @if ($question->explanation)
                                            <div class="mt-3 rounded-lg bg-[#f4f7f8] p-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-[#126b72]">Pembahasan</p>
                                                <p class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $question->explanation }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </details>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada soal Listening atau Reading untuk dibahas.</p>
            @endforelse
        </section>
    @else
        <p class="text-sm text-slate-600">Pembahasan soal hanya tersedia untuk mode Practice.</p>
    @endif

    @if ($isGraded)
        <script>
            document.querySelector('[data-print-report]')?.addEventListener('click', (event) => {
                event.preventDefault();

                const link = event.currentTarget;
                const printFrame = document.createElement('iframe');
                printFrame.title = 'Laporan hasil tes';
                printFrame.setAttribute('aria-hidden', 'true');
                printFrame.style.cssText = 'position:fixed;left:-100vw;top:0;width:100vw;height:100vh;border:0;';

                printFrame.addEventListener('load', () => {
                    const reportDocument = printFrame.contentDocument;
                    const printWindow = printFrame.contentWindow;

                    if (!reportDocument?.querySelector('[data-printable-report]') || !printWindow) {
                        printFrame.remove();
                        window.location.assign(link.href);
                        return;
                    }

                    printWindow.addEventListener('afterprint', () => printFrame.remove(), { once: true });
                    reportDocument.fonts.ready.then(() => printWindow.print());
                }, { once: true });

                document.body.append(printFrame);
                printFrame.src = link.href;
            });
        </script>
    @endif
</x-layouts.student>
