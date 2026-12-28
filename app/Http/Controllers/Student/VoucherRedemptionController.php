<?php

namespace App\Http\Controllers\Student;

use App\Exceptions\VoucherRedemptionException;
use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Notifications\StudentDashboardNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VoucherRedemptionController extends Controller
{
    public function create(): View
    {
        return view('student.voucher.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        try {
            $userPackages = Voucher::redeemFor($request->user(), $validated['code']);
        } catch (VoucherRedemptionException $exception) {
            throw ValidationException::withMessages([
                'code' => $exception->getMessage(),
            ]);
        }

        $packageNames = $userPackages->pluck('package.name')->join(', ');
        $expiresAt = $userPackages->min('expires_at')->copy()->timezone(config('app.display_timezone'))
            ->locale('id')
            ->translatedFormat('d F Y, H:i T');
        $message = "Paket {$packageNames} aktif sampai {$expiresAt}.";

        $request->user()->notify(new StudentDashboardNotification(
            'Voucher berhasil digunakan',
            $message,
            route('student.dashboard', [], false),
        ));

        return redirect()
            ->route('student.dashboard')
            ->with('status', "Voucher berhasil digunakan. {$message}");
    }
}
