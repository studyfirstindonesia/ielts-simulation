<x-layouts.student title="Pengaturan Akun">
    <header class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-[#172332]">Pengaturan Akun</h1>
    </header>

    <div class="sr-only">
        <span>{{ $user->name }}</span>
        <span>{{ $user->email }}</span>
        <span>{{ $user->phone }}</span>
    </div>

    <div class="max-w-xl rounded-2xl border border-[#e8edf2] bg-white p-6 shadow-sm sm:p-7">
        <div class="mb-6 flex items-center gap-3">
            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#126b72] text-white" aria-hidden="true">
                <x-heroicon-o-lock-closed class="size-4" aria-hidden="true" />
            </span>
            <h2 class="text-base font-bold text-[#126b72]">Ubah Password</h2>
        </div>

        <form method="POST" action="{{ route('student.profile.password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            @php
                $fields = [
                    [
                        'id' => 'current_password',
                        'label' => 'Password lama',
                        'autocomplete' => 'current-password',
                        'hint' => null,
                    ],
                    [
                        'id' => 'password',
                        'label' => 'Password baru',
                        'autocomplete' => 'new-password',
                        'hint' => 'Gunakan minimal 8 karakter',
                    ],
                    [
                        'id' => 'password_confirmation',
                        'label' => 'Konfirmasi password baru',
                        'autocomplete' => 'new-password',
                        'hint' => null,
                    ],
                ];
            @endphp

            @foreach ($fields as $field)
                @php
                    $hasError = $errors->has($field['id']);
                @endphp
                <div>
                    <label for="{{ $field['id'] }}" class="block text-sm font-semibold text-slate-800">
                        {{ $field['label'] }}
                    </label>
                    <div class="relative mt-2">
                        <input id="{{ $field['id'] }}" name="{{ $field['id'] }}" type="password" required
                            autocomplete="{{ $field['autocomplete'] }}" @class([
                                'w-full rounded-lg border bg-white py-2.5 pl-3.5 pr-10 text-sm text-slate-800 focus:outline-none focus:ring-2',
                                'border-red-400 focus:border-red-500 focus:ring-red-200' => $hasError,
                                'border-slate-200 focus:border-[#126b72] focus:ring-[#126b72]/20' => !$hasError,
                            ])>
                        <button type="button" data-toggle-password="{{ $field['id'] }}"
                            data-label-show="Tampilkan {{ strtolower($field['label']) }}"
                            data-label-hide="Sembunyikan {{ strtolower($field['label']) }}"
                            aria-label="Tampilkan {{ strtolower($field['label']) }}" aria-pressed="false"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600">
                            <x-heroicon-o-eye data-icon-eye class="size-4" aria-hidden="true" />
                            <x-heroicon-o-eye-slash data-icon-eye-off class="hidden size-4" aria-hidden="true" />
                        </button>
                    </div>

                    @if ($field['hint'])
                        <p class="mt-1.5 text-xs text-slate-500">{{ $field['hint'] }}</p>
                    @endif

                    @error($field['id'])
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="flex items-center gap-5 pt-1">
                <button type="submit"
                    class="inline-flex min-h-10 items-center rounded-lg bg-[#126b72] px-5 text-sm font-semibold text-white hover:bg-[#0f5c62]">
                    Simpan Password
                </button>
                <button type="reset" class="text-sm font-semibold text-[#126b72] hover:underline">
                    Batal
                </button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-toggle-password]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.togglePassword);
                    if (!input) return;

                    const showPassword = input.type === 'password';
                    input.type = showPassword ? 'text' : 'password';

                    const eyeOpen = button.querySelector('[data-icon-eye]');
                    const eyeClosed = button.querySelector('[data-icon-eye-off]');
                    eyeOpen?.classList.toggle('hidden', showPassword);
                    eyeClosed?.classList.toggle('hidden', !showPassword);

                    button.setAttribute('aria-pressed', String(showPassword));
                    button.setAttribute(
                        'aria-label',
                        showPassword ? button.dataset.labelHide : button.dataset.labelShow
                    );

                    button.classList.toggle('text-[#126b72]', showPassword);
                    button.classList.toggle('text-slate-400', !showPassword);
                });
            });
        })();
    </script>
</x-layouts.student>
