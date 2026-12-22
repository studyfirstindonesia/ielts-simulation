<x-layouts.student title="Beli Paket">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Beli paket</h1>
        <p class="mt-1 text-sm text-slate-500">
            Pilih paket, lalu hubungi admin lewat WhatsApp untuk pembayaran. Setelah pembayaran
            terkonfirmasi, kamu menerima voucher baru untuk di-redeem di akun ini. Tidak perlu membuat akun baru.
        </p>
    </div>

    <div class="mb-6 rounded-md border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
        Sebutkan email akunmu (<strong>{{ $user->email }}</strong>) kepada admin, supaya voucher dibuat untuk email yang
        sama.
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $item)
        @php($package = $item['package'])

        <x-card class="flex flex-col">
            <h2 class="text-lg font-semibold">{{ $package->name }}</h2>

            <p class="mt-2 text-3xl font-semibold text-blue-700">
                Rp {{ number_format((float) $package->price, 0, ',', '.') }}
            </p>

            <ul class="mt-4 flex-1 space-y-2 text-sm text-slate-600">
                <li>{{ $package->max_attempts }} kali percobaan tes</li>
                <li>Berlaku {{ $package->active_days }} hari sejak voucher di-redeem</li>
            </ul>

            @if ($item['whatsappUrl'])
                <a href="{{ $item['whatsappUrl'] }}" target="_blank" rel="noopener noreferrer"
                    class="mt-6 rounded-md bg-green-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-green-700">
                    Beli via WhatsApp
                </a>
            @else
                <button type="button" disabled
                    class="mt-6 cursor-not-allowed rounded-md bg-slate-100 px-4 py-2 text-sm font-medium text-slate-400">
                    Hubungi admin
                </button>
            @endif
        </x-card>
        @empty
        <p class="text-sm text-slate-500 md:col-span-2 lg:col-span-3">Belum ada paket yang tersedia.</p>
        @endforelse
    </div>

    @unless ($hasWhatsappNumber)
        <p class="mt-4 text-sm text-amber-700">Nomor WhatsApp admin belum diatur. Hubungi admin lewat kanal lain.</p>
    @endunless

    <p class="mt-6 text-sm text-slate-600">
        Sudah punya voucher?
        <a href="{{ route('student.voucher.create') }}" class="font-medium text-blue-700 hover:underline">Redeem di
            sini</a>.
    </p>
</x-layouts.student>