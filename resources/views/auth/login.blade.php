@extends('layouts.auth')

@section('title', 'Masuk - Study First')

@section('content')
<div class="auth-card">
    <div class="auth-left">
        <div class="brand">Study First</div>
        <h1 class="auth-title">Masuk ke Akun Anda</h1>
        <p class="auth-subtitle">Masuk untuk lanjut latihan dan simulasi tes Anda</p>

        <form action="{{ route('login.store') }}" method="POST" id="loginForm" onsubmit="handleFormSubmit(this, 'btnLogin')">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrapper">
                    <span class="input-icon-left">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </span>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email Anda"
                           value="{{ old('email') }}"
                           required autofocus autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <span class="input-icon-left">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password Anda"
                           required autocomplete="current-password">
                    <button type="button" class="input-icon-right" onclick="togglePassword('password', this)" aria-label="Toggle password">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
            </div>

            <div class="form-row-between">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat email saya
                </label>
                <a href="{{ route('password.request') }}" class="link-primary">Lupa password?</a>
            </div>

            <button type="submit" class="btn-primary" id="btnLogin">
                <span class="spinner"></span>
                <span>Masuk</span>
            </button>
        </form>

        <div class="back-link-wrapper">
            <a href="{{ url('/') }}" class="back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <div class="auth-right">
        @if (file_exists(public_path('images/ilustrasi-login.png')))
            <img src="{{ asset('images/ilustrasi-login.png') }}" alt="Ilustrasi Belajar">
        @else
            <svg viewBox="0 0 400 320" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Belajar">
                <circle cx="200" cy="160" r="140" fill="#FFF3C4"/>
                <circle cx="140" cy="100" r="20" fill="#F2C94C"/>
                <rect x="120" y="170" width="180" height="10" rx="4" fill="#B98A4A"/>
                <rect x="140" y="180" width="14" height="70" fill="#8B5E34"/>
                <rect x="266" y="180" width="14" height="70" fill="#8B5E34"/>
                <rect x="150" y="130" width="90" height="55" rx="6" fill="#4C6A92"/>
                <circle cx="195" cy="158" r="4" fill="#fff"/>
                <circle cx="280" cy="120" r="24" fill="#1F2D3D"/>
                <circle cx="280" cy="120" r="14" fill="#F8D5B5"/>
                <path d="M258 120 a22 22 0 0 1 44 0" fill="none" stroke="#F2C94C" stroke-width="4"/>
                <rect x="240" y="150" width="80" height="40" rx="20" fill="#2E9C8F"/>
                <circle cx="290" cy="88" r="10" fill="#2E9C8F" opacity="0.7"/>
            </svg>
        @endif
    </div>
</div>

{{-- Modal Login Gagal --}}
<div class="modal-overlay {{ ($errors->has('email') || $errors->has('password') || session('login_failed')) ? 'active' : '' }}" id="loginFailedModal">
    <div class="modal-box">
        <div class="modal-icon error">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        <h3 class="modal-title">Login Gagal</h3>
        <p class="modal-desc">
            {{ $errors->first('email') ?: ($errors->first('password') ?: session('login_failed', 'Email atau password tidak sesuai.')) }}
        </p>
        <button type="button" class="btn-primary" onclick="document.getElementById('loginFailedModal').classList.remove('active')">
            Kembali ke Masuk
        </button>
    </div>
</div>

@endsection