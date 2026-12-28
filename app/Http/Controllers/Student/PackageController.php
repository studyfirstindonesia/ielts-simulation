<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $whatsappNumber = $this->whatsappNumber();

        $catalog = [
            [
                'badge' => 'Mode Practice',
                'name' => 'Practice Starter Pack',
                'price' => 'RP 75.000',
                'originalPrice' => null,
                'discountLabel' => null,
                'isBestSeller' => false,
                'theme' => 'teal',
                'features' => [
                    'Akses Mode Practice (4 Skill)',
                    'Waktu fleksibel & fitur pause',
                    'Pilih latihan per bagian soal',
                    'Pembahasan & kunci jawaban lengkap',
                    'Masa Aktif 30 Hari',
                ],
            ],
            [
                'badge' => 'Practice + Simulation',
                'name' => 'Complete Mastery Bundle',
                'price' => 'RP 165.000',
                'originalPrice' => 'RP 200.000',
                'discountLabel' => 'Diskon Bundling',
                'isBestSeller' => true,
                'theme' => 'indigo',
                'features' => [
                    'Semua fitur Mode Practice (5x attempt)',
                    'Semua fitur Mode Simulation (3x attempt)',
                    'Laporan & Analisis Band Score lengkap',
                    'Prioritas bantuan kendala via admin',
                    'Sertifikat hasil simulasi digital',
                    'Masa Aktif 60 Hari',
                ],
            ],
            [
                'badge' => 'Mode Simulation',
                'name' => 'Simulation Pro Pack',
                'price' => 'RP 125.000',
                'originalPrice' => null,
                'discountLabel' => null,
                'isBestSeller' => false,
                'theme' => 'amber',
                'features' => [
                    'Akses Full Simulation (4 Skill berurutan)',
                    'Strict timer 2 jam 40 menit seperti test asli',
                    'Estimasi prediksi Band Score otomatis',
                    'Sertifikat hasil simulasi digital',
                    'Masa Aktif 45 Hari',
                ],
            ],
        ];

        $items = collect($catalog)
            ->map(fn (array $package): array => [
                ...$package,
                'whatsappUrl' => $whatsappNumber === null
                    ? null
                    : $this->whatsappUrl($whatsappNumber, $package['name'], $package['price'], $user),
            ]);

        return view('student.packages.index', [
            'user' => $user,
            'items' => $items,
            'hasWhatsappNumber' => $whatsappNumber !== null,
        ]);
    }

    private function whatsappNumber(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) config('services.whatsapp.admin_number'));

        if ($number === null || $number === '') {
            return null;
        }

        return str_starts_with($number, '0') ? '62' . substr($number, 1) : $number;
    }

    private function whatsappUrl(string $number, string $packageName, string $price, User $user): string
    {
        $message = "Halo admin, saya {$user->name} ({$user->email}) ingin membeli {$packageName} ({$price}).";

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }
}
