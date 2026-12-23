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
                           value="" required>
                @endfor
            </div>

            @error('code')
                <p class="helper-text" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn-primary" id="btnVerify" style="margin-top: 8px;">
                <span class="spinner"></span>
                <span>Verifikasi</span>
            </button>
        </form>

        <form action="{{ route('password.email') }}" method="POST" class="resend-text">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <button type="submit" class="link-primary">Kirim ulang kode</button>
        </form>

        <div class="back-link-wrapper">
            <a href="{{ route('password.request') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Ubah email
            </a>
        </div>
    </div>

    <div class="auth-right">
        <img src="{{ asset('images/ilustrasi-login.png') }}" alt="Ilustrasi Verifikasi">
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
</script>
@endpush