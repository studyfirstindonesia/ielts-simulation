# Catatan Pengembangan Lokal

Checklist, aturan ujian, collection API, contoh mini-test, dan laporan bug/retest tersedia di [resources/backend-qa.md](resources/backend-qa.md).

## Menjalankan aplikasi

Jalankan setiap perintah di terminal terpisah dari direktori proyek:

```bash
php artisan serve
```

```bash
php artisan queue:work
```

Untuk pengembangan tampilan, jalankan juga:

```bash
npm run dev
```

Jika mengubah konfigurasi `.env`, bersihkan cache konfigurasi dan mulai ulang queue worker:

```bash
php artisan config:clear
php artisan queue:restart
```

Jalankan kembali `php artisan queue:work` setelah worker berhenti jika tidak menggunakan process manager.

## Database dan konfigurasi lokal

- Database menggunakan PostgreSQL di Supabase, sehingga membutuhkan koneksi internet.
- `APP_DEBUG=true` boleh digunakan untuk pengembangan lokal.
- HTTPS dan 2FA belum menjadi penghalang pengujian lokal.
- Kredensial disimpan di `.env`; jangan memasukkannya ke Git atau catatan ini.

## Pengujian autentikasi

- Tidak tersedia registrasi publik. Akun dibuat dan dikelola melalui panel oleh superadmin.
- Role peserta adalah `student`.
- Token API dan sesi panel berlaku selama 1 jam sejak login, termasuk saat pengguna tetap aktif.
- API menggunakan header `Authorization: Bearer <token>` dan `Accept: application/json`.
- Password baru minimal 12 karakter dan maksimal 72 byte.
- Perubahan password, email, atau role mencabut token, sesi, dan kode reset sebelumnya.
- Akun superadmin tidak dapat dihapus atau diturunkan rolenya melalui panel.
- Akun dengan riwayat transaksi, ujian, atau audit tidak dapat dihapus.

## Forgot password

Alur API:

1. `POST /api/v1/auth/forgot-password` dengan `email`.
2. `POST /api/v1/auth/verify-reset-code` dengan `email` dan `code` untuk memperoleh `reset_token`.
3. `POST /api/v1/auth/reset-password` dengan `email`, `reset_token`, `password`, dan `password_confirmation`.
4. Login kembali dengan password baru setelah reset berhasil.

- Kode terdiri dari 6 digit, berlaku selama 10 menit, dan hanya dapat diverifikasi sekali.
- Token hasil verifikasi berlaku selama 10 menit dan hanya dapat dipakai sekali untuk reset.
- Pengiriman ulang kode memiliki jeda 60 detik. Percobaan verifikasi dan permintaan reset dibatasi.
- SMTP belum dikonfigurasi untuk pengiriman email nyata.
- Dengan `MAIL_MAILER=log`, email beserta kode ditulis ke `storage/logs/laravel.log` setelah queue worker memproses job.
- Jangan membagikan log yang berisi kode reset.

## Scheduler

Scheduler tidak wajib untuk pengujian singkat. Untuk menguji pembersihan token otomatis, jalankan di terminal terpisah:

```bash
php artisan schedule:work
```

Jadwal yang tersedia:

- Pembersihan token API yang sudah kedaluwarsa lebih dari 24 jam: setiap hari.
- Pembersihan token reset menurut konfigurasi password broker: setiap jam.

Kedaluwarsa token tetap diperiksa pada setiap permintaan; token tidak harus dihapus terlebih dahulu agar ditolak.

## Sebelum launch

- Konfigurasikan SMTP dan uji pengiriman kode sampai email diterima.
- Pastikan queue worker dan scheduler berjalan pada lingkungan deployment.
- Gunakan HTTPS dan `APP_DEBUG=false` di production.
- 2FA superadmin belum tersedia dan menjadi prioritas pengamanan berikutnya.
