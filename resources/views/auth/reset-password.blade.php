@extends('layouts.auth')

@section('title', 'Buat Password Baru - Study First')

@section('content')
<div class="auth-card">
    <div class="auth-left">
        <div class="brand">Study First</div>
        <h1 class="auth-title">Buat Password Baru</h1>
        <p class="auth-subtitle">Buat password baru untuk mengamankan akun Anda.</p>

        <form action="{{ route('password.update') }}" method="POST" onsubmit="handleFormSubmit(this, 'btnSavePassword')">
            @csrf
            <div class="form-group">
                <label class="form-label" for="password">Password baru</label>
                <div class="input-wrapper">
                    <span class="input-icon-left">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Masukkan password baru" required>
                    <button type="button" class="input-icon-right" onclick="togglePassword('password', this)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
                <p class="helper-text" style="margin-top: 8px; margin-bottom: 0;">Gunakan minimal 8 karakter, huruf dan angka.</p>
                @error('password')
                    <small style="color: var(--error); font-size: 12.5px; margin-top: 4px; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" style="margin-top: 20px;">
                <label class="form-label" for="password_confirmation">Konfirmasi password</label>
                <div class="input-wrapper">
                    <span class="input-icon-left">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" 
                           placeholder="Masukkan ulang password baru" required>
                    <button type="button" class="input-icon-right" onclick="togglePassword('password_confirmation', this)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary" id="btnSavePassword" style="margin-top: 8px;">
                <span class="spinner"></span>
                <span>Simpan Password Baru</span>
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
        <img src="{{ asset('images/ilustrasi-login.png') }}" alt="Ilustrasi Password Baru">
    </div>
</div>

{{-- Modal Password Berhasil Diubah (Gambar 11) --}}
<div class="modal-overlay {{ session('password_changed') ? 'active' : '' }}" id="passwordChangedModal">
    <div class="modal-box">
        <div class="modal-icon success-outline">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </div>
        <h3 class="modal-title">Password berhasil diubah</h3>
        <p class="modal-desc">Silakan masuk dengan password baru Anda.</p>
        <a href="{{ route('login') }}" class="btn-primary" style="text-decoration: none;">
            Kembali ke Masuk
        </a>
    </div>
</div>
@endsection