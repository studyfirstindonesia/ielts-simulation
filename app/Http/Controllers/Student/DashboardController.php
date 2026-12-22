<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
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

        $scoredAttempts = $user->attempts()
            ->with('testVersion')
            ->where('status', 'graded')
            ->whereNotNull('overall_band')
            ->orderByDesc('finished_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $stats = Attempt::query()
            ->where('user_id', $user->id)
            ->where('status', 'graded')
            ->whereNotNull('overall_band')
            ->toBase()
            ->selectRaw('COUNT(*) AS total, AVG(overall_band) AS average, MAX(overall_band) AS best')
            ->first();

        $bands = $scoredAttempts->map(fn (Attempt $attempt): float => (float) $attempt->overall_band);
        $latest = $bands->last();
        $previous = $bands->count() > 1 ? $bands->get($bands->count() - 2) : null;

        $scoreSummary = [
            'count' => (int) $stats->total,
            'average' => $stats->average !== null ? (float) $stats->average : null,
            'best' => $stats->best !== null ? (float) $stats->best : null,
            'latest' => $latest,
            'delta' => ($latest !== null && $previous !== null) ? $latest - $previous : null,
        ];

        $chartPoints = $scoredAttempts->map(fn (Attempt $attempt): array => [
            'label' => $attempt->finished_at?->copy()->timezone(config('app.timezone'))->format('d M'),
            'title' => $attempt->testVersion->title,
            'band' => (float) $attempt->overall_band,
        ])->all();

        $mode = $request->query('mode');
        $mode = is_string($mode) && array_key_exists($mode, TestVersion::MODE_KINDS) ? $mode : 'simulation';

        return view('student.dashboard', [
            'user' => $user,
            'mode' => $mode,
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
                ->where('kind', TestVersion::MODE_KINDS[$mode])
                ->with(['sections' => fn ($query) => $query->orderBy('order_no')])
                ->withSum('sections', 'duration_min')
                ->orderBy('kind')
                ->orderBy('title')
                ->get(),
            'scoreSummary' => $scoreSummary,
            'chartPoints' => $chartPoints,
        ]);
    }
}
