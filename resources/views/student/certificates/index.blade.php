<x-layouts.student title="Sertifikat">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Sertifikat</h1>
        <p class="mt-1 text-sm text-slate-500">Sertifikat dari tes yang sudah selesai dinilai.</p>
    </div>

    <x-card>
        <ul class="divide-y divide-slate-100">
            @forelse ($certificates as $certificate)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-medium">{{ $certificate->attempt->testVersion->title }}</p>

                            @if ($certificate->attempt->overall_band !== null)
                                <x-badge tone="blue">Overall {{ $certificate->attempt->overall_band }}</x-badge>
                            @endif

                            @if ($certificate->isRevoked())
                                <x-badge tone="red">Dicabut</x-badge>
                            @endif
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            No. seri {{ $certificate->serial_no }}
                            · Terbit <x-local-time :value="$certificate->issued_at" format="d F Y" />
                        </p>

                        <a href="{{ route('student.attempts.show', $certificate->attempt_id) }}"
                            class="mt-1 inline-block text-sm font-medium text-blue-700 hover:underline">
                            Lihat hasil tes
                        </a>
                    </div>

                    @unless ($certificate->isRevoked())
                        <a href="{{ route('student.certificates.download', $certificate) }}"
                            class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">
                            Unduh PDF
                        </a>
                    @endunless
                </li>
            @empty
                <li class="py-6 text-center text-sm text-slate-500">
                    Belum ada sertifikat. Sertifikat tersedia setelah hasil tesmu selesai dinilai dan diterbitkan.
                </li>
            @endforelse
        </ul>
    </x-card>
</x-layouts.student>