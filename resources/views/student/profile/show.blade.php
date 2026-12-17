<x-layouts.student title="Profil">
    <h1 class="mb-6 text-2xl font-semibold">Profil</h1>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Data akun">
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-medium">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nomor telepon</dt>
                    <dd class="font-medium">{{ $user->phone }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Terdaftar sejak</dt>
                    <dd class="font-medium"><x-local-time :value="$user->created_at" format="d F Y" /></dd>
                </div>
            </dl>

            <p class="mt-4 text-xs text-slate-500">
                Untuk mengubah nama, email, atau nomor telepon, silakan hubungi admin.
            </p>
        </x-card>

        <x-card title="Ganti password">
            <form method="POST" action="{{ route('student.profile.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                @foreach ([
                        ['current_password', 'Password saat ini', 'current-password'],
                        ['password', 'Password baru', 'new-password'],
                        ['password_confirmation', 'Ulangi password baru', 'new-password'],
                    ] as [$field, $label, $autocomplete])
                    <div>
                        <label for="{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="password" required
                            autocomplete="{{ $autocomplete }}"
                            class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @error($field)
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <p class="text-xs text-slate-500">Minimal 8 karakter, mengandung huruf dan angka.</p>

                <button type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan password
                </button>
            </form>
        </x-card>
    </div>
</x-layouts.student>