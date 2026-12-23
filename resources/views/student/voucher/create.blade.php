<x-layouts.student title="Redeem Voucher">
    <div class="mx-auto max-w-lg">
        <h1 class="text-2xl font-semibold">Redeem voucher</h1>
        <p class="mt-1 text-sm text-slate-500">
            Masukkan kode voucher dari email pembelian. Masa aktif paket dihitung sejak voucher di-redeem.
        </p>

        <form method="POST" action="{{ route('student.voucher.store') }}"
            class="mt-6 space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="code" class="block text-sm font-medium">Kode voucher</label>
                <input id="code" name="code" type="text" value="{{ old('code') }}" required autofocus maxlength="20"
                    autocomplete="off"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm uppercase tracking-wider focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Redeem
            </button>
        </form>
    </div>
</x-layouts.student>