@extends('layouts.auth')

@section('title', 'Verifikasi Kode - Study First')

@section('content')
<div class="auth-card">
    <div class="auth-left">
        <div class="brand">Study First</div>
        <h1 class="auth-title">Masukkan Kode Verifikasi</h1>
        <p class="auth-subtitle">Masukkan 6 digit kode yang dikirim ke email Anda untuk mengatur ulang password.</p>

        <form action="{{ route('password.verify') }}" method="POST" id="otpForm" onsubmit="handleFormSubmit(this, 'btnVerify')">
            @csrf
            <label class="form-label">Kode verifikasi</label>
            <div class="otp-container">
                @for ($i = 0; $i < 6; $i++)
                    <input type="text" name="digits[]" maxlength="1" inputmode="numeric" pattern="[0-9]*"
                           class="otp-input {{ $errors->has('code') || $errors->has('digits') ? 'is-invalid' : '' }}"
                           value="{{ old('digits.'.$i, $prefillDigits[$i] ?? '') }}" required>
                @endfor
            </div>

            <button type="submit" class="btn-primary" id="btnVerify" style="margin-top: 8px;">
                <span class="spinner"></span>
                <span>Verifikasi</span>
            </button>
        </form>

        <div class="resend-text" id="resendArea">
            @if(session('cooldown', 0) > 0)
                <span>Kirim ulang kode ({{ gmdate('i:s', session('cooldown')) }})</span>
            @else
                <span>Belum menerima kode? <a href="{{ route('password.resend') }}" class="link-primary">Kirim ulang</a></span>
            @endif
        </div>

        <div class="back-link-wrapper">
            <a href="{{ route('password.request') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Ubah email
            </a>
        </div>
    </div>

    <div class="auth-right">
        <img src="{{ asset('images/ilustrasi-verifikasi.png') }}" alt="Ilustrasi Verifikasi">
    </div>
</div>

{{-- Modal Verifikasi Berhasil (Gambar 4) --}}
<div class="modal-overlay {{ session('verification_success') ? 'active' : '' }}" id="verifySuccessModal">
    <div class="modal-box">
        <div class="modal-icon success">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <h3 class="modal-title">Verifikasi berhasil</h3>
        <p class="modal-desc">Kode berhasil diverifikasi. Silakan lanjutkan untuk mengatur ulang password Anda.</p>
        <a href="{{ route('password.reset.form') }}" class="btn-primary" style="text-decoration: none;">
            Lanjutkan
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            if (e.target.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });

    // Countdown timer jika ada cooldown
    @if(session('cooldown', 0) > 0)
        let remaining = {{ (int) session('cooldown') }};
        const resendArea = document.getElementById('resendArea');
        const timer = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(timer);
                resendArea.innerHTML = '<span>Belum menerima kode? <a href="{{ route('password.resend') }}" class="link-primary">Kirim ulang</a></span>';
            } else {
                const m = String(Math.floor(remaining / 60)).padStart(2, '0');
                const s = String(remaining % 60).padStart(2, '0');
                resendArea.innerHTML = `<span>Kirim ulang kode (${m}:${s})</span>`;
            }
        }, 1000);
    @endif
</script>
@endpush