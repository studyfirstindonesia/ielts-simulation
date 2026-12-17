<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = $request->user()->certificates()
            ->with('attempt.testVersion')
            ->orderByDesc('certificates.issued_at')
            ->orderByDesc('certificates.id')
            ->get();

        return view('student.certificates.index', [
            'certificates' => $certificates,
        ]);
    }

    public function download(Certificate $certificate): StreamedResponse|RedirectResponse
    {
        Gate::authorize('download', $certificate);

        $disk = Storage::disk();

        if (! $disk->exists($certificate->pdf_path)) {
            Log::error('Certificate PDF file is missing.', ['certificate_id' => $certificate->id]);

            return redirect()
                ->route('student.certificates.index')
                ->with('error', 'File sertifikat belum dapat diunduh. Silakan hubungi admin.');
        }

        return $disk->download(
            $certificate->pdf_path,
            Str::slug('Sertifikat IELTS '.$certificate->serial_no).'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}
