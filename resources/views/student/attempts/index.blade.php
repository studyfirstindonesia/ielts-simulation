<x-layouts.student title="Riwayat">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Riwayat tes</h1>
        <p class="mt-1 text-sm text-slate-500">Semua percobaan tes yang pernah kamu mulai.</p>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('student.attempts.index') }}" @class([
            'rounded-full px-3 py-1 font-medium',
            'bg-blue-600 text-white' => $activeStatus === null,
            'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' => $activeStatus !== null,
        ])>
            Semua
        </a>

        @foreach ($filters as $key => $filter)
            <a href="{{ route('student.attempts.index', ['status' => $key]) }}" @class([
                'rounded-full px-3 py-1 font-medium',
                'bg-blue-600 text-white' => $activeStatus === $key,
                'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' => $activeStatus !== $key,
            ])>
                {{ $filter['label'] }}
            </a>
        @endforeach
    </nav>

    <x-card>
        <ul class="divide-y divide-slate-100">
            @forelse ($attempts as $attempt)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-medium">{{ $attempt->testVersion->title }}</p>
                            <x-badge :tone="$attempt->status_tone">{{ $attempt->status_label }}</x-badge>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">
                            @if ($attempt->started_at)
                                Dimulai <x-local-time :value="$attempt->started_at" />
                            @else
                                Belum dimulai
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-4 sm:justify-end">
                        <div class="text-right">
                            <p class="text-xl font-semibold">{{ $attempt->overall_band ?? '—' }}</p>
                            <p class="text-xs text-slate-500">Overall band</p>
                        </div>

                        @if (in_array($attempt->status, ['submitted', 'graded'], true))
                            <a href="{{ route('student.attempts.show', $attempt) }}"
                                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                Lihat hasil
                            </a>
                        @elseif (Route::has('exam.resume'))
                            <a href="{{ route('exam.resume', $attempt) }}"
                                class="rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700">
                                Lanjutkan
                            </a>
                        @endif
                    </div>
                </li>
            @empty
                <li class="py-6 text-center text-sm text-slate-500">
                    @if ($activeStatus)
                        Tidak ada percobaan dengan status ini.
                    @else
                        Kamu belum pernah mengerjakan tes. Mulai dari
                        <a href="{{ route('student.dashboard') }}"
                            class="font-medium text-blue-700 hover:underline">Beranda</a>.
                    @endif
                </li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">
        {{ $attempts->links() }}
    </div>
</x-layouts.student>