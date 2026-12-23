<x-layouts.report :title="'Laporan · ' . $attempt->testVersion->title">
    <div class="report-toolbar mb-6 flex items-center justify-between gap-3">
        <a href="{{ route('student.attempts.show', $attempt) }}" class="text-sm text-slate-500 hover:text-slate-800">←
            Kembali ke hasil</a>

        <button type="button" onclick="window.print()"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Cetak / simpan sebagai PDF
        </button>
    </div>

    <article
        class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm print:border-0 print:p-0 print:shadow-none">
        <header class="border-b border-slate-200 pb-4">
            <p class="text-sm font-semibold text-blue-700">{{ config('app.name') }}</p>
            <h1 class="mt-1 text-2xl font-semibold">Laporan Hasil Tes</h1>
        </header>

        <dl class="mt-4 grid grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Nama</dt>
                <dd class="font-medium">{{ $user->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Email</dt>
                <dd class="font-medium">{{ $user->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Tes</dt>
                <dd class="font-medium">{{ $attempt->testVersion->title }} ({{ $attempt->testVersion->kind_label }})
                </dd>
            </div>
            <div>
                <dt class="text-slate-500">Waktu</dt>
                <dd class="font-medium">
                    <x-local-time :value="$attempt->started_at" />
                    @if ($attempt->finished_at)
                        – <x-local-time :value="$attempt->finished_at" format="H:i" />
                    @endif
                </dd>
            </div>
        </dl>

        <div class="my-6 rounded-lg border border-slate-200 py-4 text-center">
            <p class="text-xs uppercase tracking-wide text-slate-500">Overall band</p>
            <p class="text-5xl font-semibold text-blue-700">{{ $attempt->overall_band ?? '—' }}</p>
            @if ($attempt->overall_band === null)
                <p class="mt-1 text-xs text-slate-500">Menunggu semua skill selesai dinilai.</p>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($sections as $section)
                <x-section-result :section="$section" :evaluation="$section->displayedEvaluation($usesAiReview)"
                    :uses-ai-review="$usesAiReview" />
            @endforeach
        </div>

        <footer class="mt-8 border-t border-slate-200 pt-4 text-xs text-slate-500">
            Laporan ini dibuat otomatis pada <x-local-time :value="now()" />.
            Skor akhir dapat berubah bila masih ada skill yang belum dinilai.
        </footer>
    </article>
</x-layouts.report>
