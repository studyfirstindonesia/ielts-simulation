<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $whatsappNumber = $this->whatsappNumber();

        $items = Package::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->orderBy('id')
            ->get()
            ->map(fn(Package $package): array => [
                'package' => $package,
                'whatsappUrl' => $whatsappNumber === null
                    ? null
                    : $this->whatsappUrl($whatsappNumber, $package, $user),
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

    private function whatsappUrl(string $number, Package $package, User $user): string
    {
        $price = number_format((float) $package->price, 0, ',', '.');

        $message = "Halo admin, saya {$user->name} ({$user->email}) ingin membeli {$package->name} "
            . "seharga Rp {$price}. Mohon info pembayarannya.";

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }
}