@extends('layouts.auth')

@section('title', 'Lupa Password - Study First')

@section('content')
<div class="auth-card">
    <div class="auth-left">
        <div class="brand">Study First</div>
        <h1 class="auth-title">Lupa Password?</h1>
        <p class="auth-subtitle">Masukkan email yang terdaftar untuk menerima kode verifikasi dan mengatur ulang password Anda.</p>

        <form action="{{ route('password.email') }}" method="POST" onsubmit="handleFormSubmit(this, 'btnSendOtp')">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrapper">
                    <span class="input-icon-left">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                    </span>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Masukkan email Anda" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                    <small style="color: var(--error); font-size: 12.5px; margin-top: 6px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn-primary" id="btnSendOtp">
                <span class="spinner"></span>
                <span>Kirim Kode Verifikasi</span>
            </button>
        </form>

        <div class="back-link-wrapper">
            <a href="{{ route('login') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Masuk
            </a>
        </div>
    </div>

    <div class="auth-right">
        <img src="{{ asset('images/ilustrasi-login.png') }}" alt="Ilustrasi Belajar">
    </div>
</div>
@endsection