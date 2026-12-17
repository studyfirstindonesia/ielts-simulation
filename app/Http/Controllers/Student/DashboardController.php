<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TestVersion;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $activePackages = $user->userPackages()
            ->notExpired()
            ->with(['package', 'orderItem'])
            ->orderBy('expires_at')
            ->get();

        $usablePackages = $activePackages->where('attempts_left', '>', 0);

        $packageState = match (true) {
            $usablePackages->isNotEmpty() => 'active',
            $activePackages->isNotEmpty() => 'exhausted',
            $user->userPackages()->exists() => 'expired',
            default => 'none',
        };

        return view('student.dashboard', [
            'user' => $user,
            'activePackages' => $activePackages,
            'packageState' => $packageState,
            'totalAttemptsLeft' => $usablePackages->sum('attempts_left'),
            'ongoingAttempt' => $user->attempts()
                ->with('testVersion')
                ->whereIn('status', ['preparing', 'ongoing'])
                ->latest('id')
                ->first(),
            'recentAttempts' => $user->attempts()
                ->with('testVersion')
                ->whereIn('status', ['submitted', 'graded'])
                ->orderByDesc('finished_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
            'testVersions' => TestVersion::query()
                ->availableForStudents()
                ->with(['sections' => fn ($query) => $query->orderBy('order_no')])
                ->withSum('sections', 'duration_min')
                ->orderBy('kind')
                ->orderBy('title')
                ->get(),
        ]);
    }
}
