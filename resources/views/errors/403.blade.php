@php
    $reason = $exception->getMessage();
    $message = in_array($reason, [
        'Pembahasan tersedia setelah tes selesai.',
        'Pembahasan hanya tersedia untuk mode Practice.',
    ], true) ? $reason : 'Akun ini tidak memiliki akses ke halaman tersebut.';
@endphp

<x-layouts.error code="403" title="Akses ditolak" :message="$message" />
