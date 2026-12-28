<x-layouts.student title="Beli Paket">
    <header class="mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-[#172332] ">Beli Paket</h1>
        <p class="mt-1 text-xs text-slate-500 sm:text-sm">Pilih program, lalu lanjutkan pemesanan lewat WhatsApp</p>
    </header>

    <ol aria-label="Langkah pembelian paket" class="mb-8 grid gap-3 rounded-xl border border-[#e8edf2] bg-white px-4 py-4 shadow-sm sm:grid-cols-3 sm:items-center sm:gap-0 sm:px-5">
        @foreach ([
            ['number' => '1', 'label' => 'Pilih program'],
            ['number' => '2', 'label' => 'Bayar dan konfirmasi lewat WhatsApp'],
            ['number' => '3', 'label' => 'Terima kode voucher dan redeem di sini'],
        ] as $step)
            <li @class([
                'flex items-center gap-2.5 text-xs font-medium text-slate-700 sm:text-sm',
                'sm:border-l sm:border-slate-200 sm:pl-5' => ! $loop->first,
            ])>
                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-[#126b72] text-xs font-bold text-white">{{ $step['number'] }}</span>
                <span>{{ $step['label'] }}</span>
            </li>
        @endforeach
    </ol>

    <section aria-label="Pilihan paket" class="mb-8 grid w-full items-start gap-6 pt-3 md:grid-cols-2 lg:grid-cols-3 lg:items-stretch lg:gap-7">
        @foreach ($items as $item)
            @php
                $accent = match ($item['theme']) {
                    'indigo' => [
                        'gradient' => 'from-[#5a66d2] to-[#2e57a7]',
                        'badge' => 'bg-white/20 text-white',
                        'card' => 'border-[#5a66d2]/30 shadow-[0_8px_24px_rgba(37,95,168,0.16)] lg:-mt-3',
                    ],
                    'amber' => [
                        'gradient' => 'from-[#f4c430] to-[#e29b00]',
                        'badge' => 'bg-white/25 text-white',
                        'card' => 'border-[#e8edf2] shadow-[0_4px_14px_rgba(15,23,42,0.08)]',
                    ],
                    default => [
                        'gradient' => 'from-[#39a3af] to-[#197a85]',
                        'badge' => 'bg-white/20 text-white',
                        'card' => 'border-[#e8edf2] shadow-[0_4px_14px_rgba(15,23,42,0.08)]',
                    ],
                };
            @endphp

            <article class="relative flex flex-col rounded-2xl border bg-white {{ $accent['card'] }}">
                @if ($item['isBestSeller'])
                    <div class="absolute -top-3 left-1/2 z-10 -translate-x-1/2">
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#f97316] px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm">
                            <x-heroicon-s-star class="size-3" />
                            BEST SELLER
                        </span>
                    </div>
                @endif

                <div class="relative overflow-hidden rounded-t-2xl bg-gradient-to-br {{ $accent['gradient'] }} px-5 pb-5 pt-5 text-white">
                    <span class="pointer-events-none absolute -right-2 top-2 size-14 rounded-full bg-white/15" aria-hidden="true"></span>
                    <span class="pointer-events-none absolute -right-4 top-10 size-10 rounded-full bg-white/15" aria-hidden="true"></span>

                    <span class="relative inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $accent['badge'] }}">
                        {{ $item['badge'] }}
                    </span>

                    <h2 class="relative mt-2.5 text-base font-bold leading-snug sm:text-lg">{{ $item['name'] }}</h2>

                    <div class="relative mt-3 border-t border-white/25 pt-3">
                        @if ($item['originalPrice'])
                            <div class="mb-1 flex items-center gap-2">
                                <span class="text-xs font-medium text-white/80 line-through">{{ $item['originalPrice'] }}</span>
                                @if ($item['discountLabel'])
                                    <span class="rounded-full bg-[#2eb8a6] px-2 py-0.5 text-[10px] font-semibold text-white">{{ $item['discountLabel'] }}</span>
                                @endif
                            </div>
                        @endif

                        <p class="flex items-baseline gap-1">
                            <span class="text-2xl font-extrabold tracking-tight">{{ $item['price'] }}</span>
                            <span class="text-xs font-medium text-white/85">/ Paket</span>
                        </p>
                    </div>
                </div>

                <div class="flex flex-1 flex-col px-5 pb-5 pt-4">
                    <ul class="flex-1 space-y-2.5 text-xs leading-5 text-slate-700">
                        @foreach ($item['features'] as $feature)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 grid size-4 shrink-0 place-items-center rounded bg-[#126b72] text-white" aria-hidden="true">
                                    <x-heroicon-s-check class="size-3"/>
                                </span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($item['whatsappUrl'])
                        <a
                            href="{{ $item['whatsappUrl'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mx-auto mt-6 inline-flex min-h-10 w-4/5 items-center justify-center rounded-lg bg-[#1d7580] px-4 text-xs font-semibold text-white shadow-sm hover:bg-[#165e67] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d7580]"
                        >
                            Beli Paket
                        </a>
                    @else
                        <button
                            type="button"
                            disabled
                            class="mx-auto mt-6 inline-flex min-h-10 w-4/5 cursor-not-allowed items-center justify-center rounded-lg bg-slate-300 px-4 text-xs font-semibold text-slate-600"
                        >
                            Beli Paket
                        </button>
                    @endif
                </div>
            </article>
        @endforeach
    </section>

    @unless ($hasWhatsappNumber)
        <p class="mb-5 text-xs text-amber-700">Nomor WhatsApp admin belum diatur, jadi pemesanan belum bisa dibuka dari sini.</p>
    @endunless

    <section class="rounded-2xl border border-[#e8edf2] bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4 flex items-center gap-3">
            <span class="grid size-8 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true">
                <x-heroicon-o-ticket class="size-4" aria-hidden="true" />
            </span>
            <h2 class="text-sm font-bold text-[#126b72] sm:text-base">Sudah punya kode voucher?</h2>
        </div>

        <form method="POST" action="{{ route('student.voucher.store') }}">
            @csrf
            <div class="flex flex-col gap-2.5 sm:flex-row">
                <label for="package-voucher-code" class="sr-only">Masukkan kode voucher</label>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                        <x-heroicon-o-ticket class="size-4" />
                    </span>
                    <input
                        id="package-voucher-code"
                        name="code"
                        type="text"
                        value="{{ old('code') }}"
                        required
                        maxlength="20"
                        autocomplete="off"
                        placeholder="Masukkan kode voucher"
                        @class([
                            'w-full rounded-lg border py-2.5 pl-9 pr-3.5 text-xs uppercase tracking-wide placeholder:normal-case placeholder:tracking-normal focus:outline-none focus:ring-2 focus:ring-[#126b72]/20',
                            'border-red-400' => $errors->has('code'),
                            'border-slate-200 focus:border-[#126b72]' => ! $errors->has('code'),
                        ])
                    >
                </div>
                <button type="submit" class="min-h-10 rounded-lg bg-[#126b72] px-5 text-xs font-semibold text-white hover:bg-[#0f5c62]">Redeem</button>
            </div>
            @error('code')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </form>

        <p class="mt-2.5 text-[11px] text-slate-500">Kode dikirim admin lewat email setelah pembayaran</p>
    </section>
</x-layouts.student>
