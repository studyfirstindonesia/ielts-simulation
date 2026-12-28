<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\TestVersion;
use App\Services\Exam\AttemptService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AttemptService $attemptService): View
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

        $tz = config('app.timezone');
        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $allScoredAttempts = $user->attempts()
            ->with('testVersion')
            ->where('status', 'graded')
            ->whereNotNull('overall_band')
            ->orderBy('finished_at')
            ->orderBy('id')
            ->get();

        $chartMonths = $allScoredAttempts
            ->map(function (Attempt $attempt) use ($tz, $monthNames): ?array {
                $date = $attempt->finished_at?->copy()->timezone($tz);
                if ($date === null) {
                    return null;
                }

                return [
                    'value' => $date->format('Y-m'),
                    'label' => $monthNames[(int) $date->format('n')] . ' ' . $date->format('Y'),
                ];
            })
            ->filter()
            ->unique('value')
            ->reverse()
            ->values();

        $now = now()->timezone($tz);
        $maxYear = (int) $now->format('Y');
        $maxMonth = (int) $now->format('n');
        $maxYearMonth = $now->format('Y-m');

        $requestedMonth = $request->query('chart_month', 'all');
        $selectedChartMonth = is_string($requestedMonth)
            && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth) === 1
            && $requestedMonth <= $maxYearMonth
            ? $requestedMonth
            : 'all';

        $selectedChartMonthLabel = 'Tampilkan semua';
        $pickerInitialYear = $maxYear;
        if ($selectedChartMonth !== 'all') {
            [$yearPart, $monthPart] = explode('-', $selectedChartMonth);
            $selectedChartMonthLabel = $monthNames[(int) $monthPart] . ' ' . $yearPart;
            $pickerInitialYear = (int) $yearPart;
        } elseif ($allScoredAttempts->isNotEmpty()) {
            $latestDate = $allScoredAttempts->last()->finished_at?->copy()->timezone($tz);
            if ($latestDate !== null) {
                $pickerInitialYear = min($maxYear, (int) $latestDate->format('Y'));
            }
        }

        $scoredAttempts = $selectedChartMonth === 'all'
            ? $allScoredAttempts
            : $allScoredAttempts->filter(
                fn (Attempt $attempt): bool => $attempt->finished_at?->copy()->timezone($tz)->format('Y-m') === $selectedChartMonth
            )->values();

        $stats = Attempt::query()
            ->where('user_id', $user->id)
            ->where('status', 'graded')
            ->whereNotNull('overall_band')
            ->toBase()
            ->selectRaw('COUNT(*) AS total, AVG(overall_band) AS average, MAX(overall_band) AS best')
            ->first();

        $bands = $allScoredAttempts->map(fn (Attempt $attempt): float => (float) $attempt->overall_band);
        $latest = $bands->last();
        $previous = $bands->count() > 1 ? $bands->get($bands->count() - 2) : null;

        $scoreSummary = [
            'count' => (int) $stats->total,
            'average' => $stats->average !== null ? (float) $stats->average : null,
            'best' => $stats->best !== null ? (float) $stats->best : null,
            'latest' => $latest,
            'delta' => ($latest !== null && $previous !== null) ? $latest - $previous : null,
        ];

        $chartPoints = $scoredAttempts->map(function (Attempt $attempt) use ($tz, $monthNames, $selectedChartMonth): array {
            $date = $attempt->finished_at?->copy()->timezone($tz);
            $monthLabel = $date !== null ? $monthNames[(int) $date->format('n')] : '';

            return [
                'date_key' => $date?->format('Y-m-d') ?? (string) $attempt->id,
                'label' => $date === null ? '-' : ($selectedChartMonth === 'all' ? $date->format('d') . ' ' . $monthLabel : $date->format('d')),
                'full_date' => $date === null ? '-' : $date->format('d') . ' ' . $monthLabel . ' ' . $date->format('Y'),
                'title' => $attempt->testVersion->title,
                'band' => (float) $attempt->overall_band,
                'mode' => $attempt->testVersion->isPractice() ? 'practice' : 'simulation',
            ];
        })->all();

        $mode = $request->query('mode');
        $mode = is_string($mode) && array_key_exists($mode, TestVersion::MODE_KINDS) ? $mode : 'simulation';

        $ongoingAttempt = $user->attempts()
            ->with(['testVersion.sections' => fn ($query) => $query->orderBy('order_no')])
            ->whereIn('status', ['preparing', 'ongoing'])
            ->latest('id')
            ->first();

        return view('student.dashboard', [
            'user' => $user,
            'mode' => $mode,
            'activePackages' => $activePackages,
            'packageState' => $packageState,
            'totalAttemptsLeft' => $usablePackages->sum('attempts_left'),
            'ongoingAttempt' => $ongoingAttempt,
            'ongoingRemainingSeconds' => $ongoingAttempt ? $attemptService->remainingSeconds($ongoingAttempt) : null,
            'recentAttempts' => $user->attempts()
                ->with('testVersion')
                ->whereIn('status', ['submitted', 'graded'])
                ->orderByDesc('finished_at')
                ->orderByDesc('id')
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
            'chartMonths' => $chartMonths,
            'selectedChartMonth' => $selectedChartMonth,
            'selectedChartMonthLabel' => $selectedChartMonthLabel,
            'pickerInitialYear' => $pickerInitialYear,
            'maxYear' => $maxYear,
            'maxMonth' => $maxMonth,
        ]);
    }
}
