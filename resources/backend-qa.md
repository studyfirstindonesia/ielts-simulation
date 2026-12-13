# QA backend IELTS

Dokumen ini mencakup auth, pengelolaan bank soal, dan alur mini-test Reading pada `dev`.
Kontrak endpoint, payload, respons, dan status error ada di `resources/openapi.json` dan halaman Swagger `/api/documentation` pada host aplikasi.

## Aturan konten dan ujian yang diterapkan

- Hanya superadmin yang mengelola bank soal. Alur panel: buat Test Version draft → tambah section Reading → buat passage → buat Question Group pada section draft → tambah soal → Terbitkan.
- Tes published/retired beserta section, grup, pertanyaan, kunci, dan passage yang dipakainya tidak dapat diubah. Pemindahan konten juga memeriksa pemilik asal dan tujuan. Gunakan Duplikat untuk revisi.
- Tes published boleh kembali ke draft hanya jika belum mempunyai attempt. Tes dengan attempt tidak boleh dihapus. Retired tidak menerima peserta baru; pemilik attempt aktif tetap bisa melanjutkan melalui endpoint attempt, termasuk konten tes di `data.test`.
- Daftar/detail tes hanya menyediakan tes published dengan akses free. API gratis ini tidak memberikan akses tes paid lewat pengiriman ID langsung.
- Satu pengguna dan satu versi tes hanya memiliki satu attempt aktif melalui API. Permintaan mulai berulang melanjutkan attempt itu, termasuk jika waktunya telah habis. Setelah attempt final, permintaan mulai baru membuat attempt baru.
- Timer memakai `started_at` tersimpan dan total `duration_min` section. Refresh, logout, dan login ulang tidak meresetnya. Jawaban ditolak saat sisa waktu <= 0.
- Submit setelah waktu habis tetap diperbolehkan untuk menilai jawaban yang sudah tersimpan. Tidak ada kewajiban scheduler untuk melakukan auto-submit.
- Jawaban kosong/tidak diisi mendapat nol. MCQ dan isian dinilai di server dengan trim dan kapitalisasi diabaikan. Kunci dan pembahasan tidak ada pada respons soal atau resume.
- Submit ulang mengembalikan skor dan `finished_at` yang sama. Mulai, simpan jawaban, submit, serta perubahan status tes menggunakan transaksi/penguncian untuk menjaga konsistensi permintaan bersamaan.
- Hasil selalu menyediakan `raw_score` per section. `band_score` dan `overall_band` bernilai null jika konversi belum diisi; tidak ada perkiraan band untuk mini-test.
- Pengaman model melindungi operasi aplikasi. Jangan melakukan perubahan konten dengan SQL langsung, bulk update/delete, atau `withoutEvents`, karena operasi tersebut melewati event model.

## Menjalankan tes otomatis

Versi yang diverifikasi: PHP 8.3, Laravel 13, Filament 5, Sanctum 4. Dependency menggunakan `composer.lock` yang tersedia.

```powershell
composer install
php artisan test
```

Default `phpunit.xml` memakai SQLite `:memory:`. `Tests\TestCase` menolak database lain kecuali PostgreSQL lokal bernama tepat `ielts-simulation-testing` pada localhost/127.0.0.1/::1. Jangan mengubah pengaman ini untuk menunjuk Supabase.
Kunci enkripsi deterministik pada `phpunit.xml` hanya dipakai proses tes agar checkout baru dapat menjalankan tes tanpa mengambil kunci aplikasi.

Pengujian penguncian memerlukan PostgreSQL sungguhan. Contoh database sementara tanpa mount ke data aplikasi:

```powershell
docker run --detach --rm --name ielts-qa-postgres -p 127.0.0.1:55432:5432 -e POSTGRES_DB=ielts-simulation-testing -e POSTGRES_PASSWORD=local-qa-only postgres:16-alpine
$env:APP_ENV = 'testing'
$env:DB_CONNECTION = 'pgsql'
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '55432'
$env:DB_DATABASE = 'ielts-simulation-testing'
$env:DB_USERNAME = 'postgres'
$env:DB_PASSWORD = 'local-qa-only'
$env:DB_URL = ''
php artisan test
docker stop ielts-qa-postgres
```

Password di atas hanya untuk container testing lokal yang dibuang setelah pengujian. Jangan gunakan untuk layanan aplikasi. Test PostgreSQL melakukan migrasi dan rollback hanya pada database testing tersebut. `ExamConcurrencyTest` menjalankan proses PHP terpisah dengan barrier agar benar-benar berlomba, bukan memalsukan perilaku locking di SQLite. Lima tes itu dilewati pada SQLite.

## Contoh mini-test yang dapat diterbitkan

`database/seeders/ReadingMiniTestSeeder.php` menyediakan passage orisinal, satu section Reading 20 menit, dan tiga soal MCQ dengan satu jawaban benar. Seeder membangun draft lalu melewati validator publikasi normal. Menjalankannya ulang tidak menggandakan contoh yang sama.

Pada database lokal yang memang disiapkan untuk demo:

```powershell
php artisan db:seed --class=ReadingMiniTestSeeder
```

Judul contoh: `Demo Mini Reading: The Community Garden`. Seeder tidak membuat akun/password dan tidak dijalankan otomatis pada database aplikasi.

## Collection API

Import `resources/backend-qa.postman_collection.json` dan `resources/backend-qa.postman_environment.json` ke Postman. File environment tidak memuat kredensial atau token. Isi nilai lokal saja dan jangan export ulang nilai rahasianya ke Git.

1. Jalankan aplikasi dengan database demo/testing terpisah dan isi contoh seeder di atas.
2. Buat akun student khusus QA melalui superadmin. Isi `base_url` hingga `/api/v1`, `student_email`, dan `student_password` di environment lokal.
3. Jalankan folder `01 Smoke`, lalu `02 Negative`. Login otomatis menyimpan token; ID tes demo, soal, attempt, dan hasil diambil dari respons. Folder Smoke harus memakai peserta tanpa attempt demo yang sudah kedaluwarsa tetapi belum disubmit; finalisasi attempt lama dahulu bila ada. Setelah satu run selesai, folder dapat diulang dan membuat attempt baru.
4. Folder `03 Manual access fixtures` memerlukan ID tambahan: tes draft, tes paid, attempt pengguna lain, dan soal dari tes lain. Buat lewat panel/API menggunakan akun QA kedua, lalu isi variabel `draft_test_version_id`, `paid_test_version_id`, `other_attempt_id`, `foreign_question_id`. Jangan mengambil data peserta nyata. Tes otomatis sudah membuat fixture negatif ini secara terisolasi.
5. Folder `04 Manual account recovery` mengubah password akun QA dan mencabut token. Jalankan request satu per satu. Isi `new_password` sesuai aturan password. Untuk reset, minta kode, ambil kode dari email/log lokal, isi `reset_code`, verifikasi, lalu kirim reset. SMTP/log/queue worker mengikuti konfigurasi lokal. Perbarui `student_password` setelah perubahan.

Newman juga dapat menjalankan dua folder pertama:

```powershell
npx.cmd --yes newman run resources/backend-qa.postman_collection.json -e resources/backend-qa.postman_environment.json --folder '01 Smoke' --folder '02 Negative'
```

Isi environment lokal terlebih dahulu. File environment dalam repo sengaja kosong. Untuk menguji collection melalui HTTP dengan fixture otomatis, siapkan PostgreSQL lokal dan Newman:

```powershell
npx.cmd --yes newman --version
# Isi path sesuai lokasi instalasi/cache Newman di komputer sendiri:
$env:NEWMAN_CLI = 'C:/path/to/node_modules/newman/bin/newman.js'
php artisan test --filter=PostmanSmokeTest
```

`PostmanSmokeTest` membuat akun sementara lewat factory, menjalankan PHP HTTP server pada port kosong, menjalankan collection Newman, lalu menutup server dan membuang laporan yang mengandung token. Tes ini dilewati jika PostgreSQL lokal atau Newman tidak tersedia. Tidak ada penambahan dependency aplikasi untuk Newman.

## Checklist dan bukti pengujian

| Area | Skenario positif, negatif, dan batas | Bukti otomatis |
|---|---|---|
| Auth | Login valid/invalid, input rusak, logout dan token yang dicabut | `AuthTest`, `AuthSecurityTest` |
| Masa login | Token/sesi ditolak tepat setelah 1 jam; aktivitas tidak memperpanjang masa login | `AuthTest`, `LoginSessionTest` |
| Pembatasan | Brute force login, tebakan password, reset/resend/verifikasi dibatasi | `AuthSecurityTest`, `PasswordResetTest` |
| Akun | Registrasi publik tidak tersedia; pengelolaan akun hanya superadmin | `AuthTest`, `UserResourceTest` |
| Password | Password lama benar/salah, aturan password, reset wajib verifikasi; token/sesi/kode lama dicabut | `AuthSecurityTest`, `PasswordResetTest`, `PasswordResetQueueTest` |
| Panel bank soal | Superadmin membuat tes lengkap lewat form/action; role lain ditolak di list/create/edit dan relation manager | `ReadingAuthoringTest`, `QuestionBankAccessTest`, `QuestionsRelationManagerTest` |
| Publikasi | Konten lengkap diterima; section, durasi, passage, soal, opsi, dan kunci kosong/rusak ditolak | `TestPublishValidationTest` |
| Perlindungan konten | Create/update/delete/move pada published/retired ditolak; cache relasi/stale model tidak membypass | `ContentLockTest`, `ContentProtectionTest` |
| Daftar/detail | Hanya free+published; passage/opsi tersedia; kunci dan pembahasan tidak bocor | `ExamFlowTest`, `ExamRulesTest`, collection Smoke |
| Kepemilikan | Baca attempt, simpan jawaban, submit, hasil pengguna lain ditolak; soal tes lain ditolak | `ExamRulesTest` |
| Jawaban | Save/update tanpa duplikat; jawaban kosong; ID hilang/tidak dikenal, array, dan boolean ditolak | `ExamFlowTest`, `ExamRulesTest` |
| Resume | Attempt/start time sama; jawaban pulih; token habis → login lagi tanpa reset timer | `ExamRulesTest` |
| Timer | Waktu berkurang; pada batas tepat nol jawaban ditolak; jawaban tersimpan masih dapat disubmit | `ExamFlowTest`, `ExamRulesTest` |
| Hasil | MCQ/isian benar, kosong/tidak dijawab nol, band null tanpa konversi, konversi tersedia digunakan | `ExamFlowTest`, `ExamRulesTest` |
| Idempotensi | Submit berulang/stale instance tidak mengubah hasil atau waktu final | `ExamRulesTest`, `ExamConcurrencyTest`, collection Smoke |
| Konkurensi | Start/start, answer/answer, answer/submit, submit/submit, unpublish/start | `ExamConcurrencyTest` pada PostgreSQL |
| Contoh | Seeder berulang tidak menggandakan data; contoh dapat dikerjakan sampai skor 3 | `ExamRulesTest` |
| Kontrak/collection | Seluruh route dan auth terpetakan; referensi schema valid; environment tanpa rahasia | `ApiDocumentationTest`, `ApiCollectionTest` |
| HTTP nyata | Dua folder collection dijalankan Newman terhadap PHP server dan PostgreSQL lokal | `PostmanSmokeTest` |

## Daftar bug dan retest

| ID / dampak | Langkah reproduksi sebelum perbaikan | Aktual → diharapkan | Perbaikan dan retest |
|---|---|---|---|
| QB-01 / tinggi | Publish tes, lalu tambahkan/hapus/pindahkan pertanyaan atau grup | Pengaman tidak mencakup semua operasi → seluruh konten terbit harus tetap utuh | Trait terpasang, memeriksa pemilik asal/tujuan; `ContentLockTest` |
| QB-02 / tinggi | Buka form Create Question Group dan pilih section published | Section terkunci masih bisa dipilih → hanya draft tanpa attempt | Filter dan validasi server; `ReadingAuthoringTest` |
| QB-03 / sedang | Arsipkan tes lalu ubah section; baca helper lock pada draft | Status parent/ID attempt salah → helper dan proteksi mengikuti parent yang benar | `TestSection` diperbaiki; `ContentLockTest` |
| QB-04 / sedang | Buat opsi `A` dan `a` lalu publish | Opsi dianggap berbeda, penilaian mengabaikan kapitalisasi → pilihan harus tidak ambigu | Validasi duplikat tanpa membedakan kapital; `TestPublishValidationTest` |
| EX-01 / tinggi | Simpan jawaban, refresh/login ulang, ambil attempt | Jawaban lama tidak ada di respons → isian harus bisa dipulihkan | `data.answers` dan `data.test`; `ExamRulesTest` |
| EX-02 / tinggi | Kirim ID tes paid langsung ke detail/start | Paid hanya disembunyikan dari daftar → akses langsung harus ditolak | Pemeriksaan free; `ExamRulesTest` |
| EX-03 / tinggi | Kirim start dua kali bersamaan | Kedua request bisa membuat attempt → satu attempt aktif | Lock versi tes/pengguna dalam transaksi; `ExamConcurrencyTest` |
| EX-04 / tinggi | Kirim jawaban bersamaan dengan submit, atau submit dua stale instance | Jawaban/skor final bisa tidak selaras → operasi harus berurutan dan final tetap | Lock/reload attempt untuk save/grade; `ExamConcurrencyTest`, `ExamRulesTest` |
| EX-05 / tinggi | Kerjakan soal dari panel dengan kunci `answers`, lalu submit | Format kunci tidak sesuai dan perbandingan salah → jawaban benar mendapat skor | Sudah diperbaiki saat merge; retest MCQ/isian pada `ExamFlowTest` |
| EX-06 / tinggi | Mulai tes, tunggu, baca remaining_seconds | Selisih waktu terbalik → timer harus berkurang dan berhenti nol | Sudah diperbaiki saat merge; retest batas waktu |
| EX-07 / sedang | Arsipkan tes saat peserta masih aktif lalu resume | Konten tidak bisa dipulihkan dari daftar/detail umum → pemilik attempt tetap mendapat kontennya | Konten aman di respons attempt; `ExamRulesTest` |
| QA-01 / tinggi | Jalankan suite dengan koneksi Supabase dari konfigurasi lingkungan | Risiko tes destruktif memakai database aplikasi → harus berhenti sebelum migrasi | Guard hanya SQLite memory atau PostgreSQL lokal bernama khusus; worker punya guard sendiri |
| QA-02 / sedang | Jalankan tes konkurensi PostgreSQL melalui suite SQLite | Skip terlambat memicu rollback migration PostgreSQL pada SQLite → skip sebelum setup migration | Pemeriksaan driver dipindah sebelum trait migrasi; suite SQLite berhasil tanpa error rollback |
| QA-03 / sedang | Jalankan collection dengan skrip `const data` pada detail tes | Nama berbenturan dengan variabel bawaan sandbox Postman, ID soal tidak tersimpan → skrip harus berjalan dan alur memberi skor 1 | Nama variabel diperbaiki; dua folder collection diretest melalui HTTP Newman |

Status bug pada tabel: diperbaiki dan diverifikasi oleh tes yang tercantum. `TestingDatabaseGuardTest` juga memeriksa penolakan host Supabase/remote, nama database aplikasi, dan SQLite file tanpa melakukan koneksi ke target tersebut.

## Ringkasan hasil dan batas pengujian

Hasil verifikasi akhir pada 13 Desember 2026:

| Pemeriksaan | Hasil |
|---|---|
| Seluruh suite pada PostgreSQL 16 lokal + Newman 6.2.3 | **182/182 tes lolos, 1.281 assertion, tanpa skip** |
| Seluruh suite pada SQLite memory | **176 lolos, 1.236 assertion; 6 dilewati** karena membutuhkan PostgreSQL/Newman |
| Konkurensi PostgreSQL | Lima kasus berlomba melalui proses terpisah, semuanya lolos |
| Collection HTTP | Folder Smoke dan Negative: 25 request, 33 assertion Newman; seluruhnya lolos |
| Format PHP | Laravel Pint lolos untuk seluruh file PHP yang berubah/ditambahkan |
| Patch | `git diff --check` lolos |

Tidak ada bug terbuka dari skenario yang tercantum setelah retest. Tidak ada migrasi/reset/seed pengujian yang dijalankan pada Supabase aplikasi. Pemeriksaan skema aplikasi bersifat baca saja. Container database sementara ditutup setelah verifikasi.

Tes panel memakai Livewire/Filament, bukan otomasi klik browser. Pengiriman SMTP ke kotak email nyata memerlukan konfigurasi layanan; logika kode reset, kedaluwarsa, queue, dan pencabutan akses diuji otomatis dengan fasilitas testing Laravel. Kesepakatan organisasi antar pemilik fitur tidak dapat dibuktikan oleh tes; aturan aktual di atas menjadi acuan teknis bersama untuk ditinjau tim.
