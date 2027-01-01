<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\TestSection;
use App\Models\TestVersion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AttemptController extends Controller
{
    private const STATUS_FILTERS = [
        'in_progress' => ['label' => 'Berlangsung', 'statuses' => ['preparing', 'ongoing']],
        'submitted' => ['label' => 'Menunggu penilaian', 'statuses' => ['submitted']],
        'graded' => ['label' => 'Selesai dinilai', 'statuses' => ['graded']],
    ];

    private const SHORT_MONTHS = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    private const FULL_MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $tz = config('app.timezone');
        $now = now()->timezone($tz);
        $maxYear = (int) $now->format('Y');
        $maxMonth = (int) $now->format('n');
        $maxYearMonth = $now->format('Y-m');

        $status = $request->query('status');
        $status = is_string($status) && array_key_exists($status, self::STATUS_FILTERS) ? $status : null;

        $mode = $request->query('mode');
        $mode = is_string($mode) && array_key_exists($mode, TestVersion::MODE_KINDS) ? $mode : null;

        $requestedMonth = $request->query('month', 'all');
        $selectedMonth = is_string($requestedMonth)
            && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth) === 1
            && $requestedMonth <= $maxYearMonth
            ? $requestedMonth
            : 'all';

        $selectedMonthLabel = 'Tampilkan semua';
        $selectedMonthFullLabel = null;
        $pickerInitialYear = $maxYear;
        $monthStart = null;
        $monthEnd = null;

        if ($selectedMonth !== 'all') {
            [$yearPart, $monthPart] = explode('-', $selectedMonth);
            $monthNumber = (int) $monthPart;
            $selectedMonthLabel = self::SHORT_MONTHS[$monthNumber] . ' ' . $yearPart;
            $selectedMonthFullLabel = self::FULL_MONTHS[$monthNumber] . ' ' . $yearPart;
            $pickerInitialYear = (int) $yearPart;

            $monthStart = Carbon::createFromDate((int) $yearPart, $monthNumber, 1, $tz)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
        }

        $attempts = $request->user()->attempts()
            ->with('testVersion')
            ->when($status, fn (Builder $query) => $query->whereIn('status', self::STATUS_FILTERS[$status]['statuses']))
            ->when($mode, fn (Builder $query) => $query->whereHas('testVersion', fn (Builder $tv) => $tv->where('kind', TestVersion::MODE_KINDS[$mode])))
            ->when($monthStart && $monthEnd, function (Builder $query) use ($monthStart, $monthEnd): void {
                $query->where(function (Builder $dateQuery) use ($monthStart, $monthEnd): void {
                    $dateQuery
                        ->whereBetween('finished_at', [$monthStart, $monthEnd])
                        ->orWhere(function (Builder $fallback) use ($monthStart, $monthEnd): void {
                            $fallback->whereNull('finished_at')->whereBetween('started_at', [$monthStart, $monthEnd]);
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('student.attempts.index', [
            'attempts' => $attempts,
            'filters' => self::STATUS_FILTERS,
            'activeStatus' => $status,
            'activeMode' => $mode,
            'selectedMonth' => $selectedMonth,
            'selectedMonthLabel' => $selectedMonthLabel,
            'selectedMonthFullLabel' => $selectedMonthFullLabel,
            'pickerInitialYear' => $pickerInitialYear,
            'maxYear' => $maxYear,
            'maxMonth' => $maxMonth,
        ]);
    }

    public function show(Attempt $attempt): View|RedirectResponse
    {
        Gate::authorize('viewHistory', $attempt);

        if ($this->isUnfinished($attempt)) {
            return $this->redirectUnfinished();
        }

        return view('student.attempts.show', $this->resultData($attempt));
    }

    public function report(Request $request, Attempt $attempt): View|RedirectResponse
    {
        Gate::authorize('viewHistory', $attempt);

        if ($this->isUnfinished($attempt)) {
            return $this->redirectUnfinished();
        }

        return view('student.attempts.report', [
            ...$this->resultData($attempt),
            'user' => $request->user(),
        ]);
    }

    private function isUnfinished(Attempt $attempt): bool
    {
        return in_array($attempt->status, ['preparing', 'ongoing'], true);
    }

    private function redirectUnfinished(): RedirectResponse
    {
        return redirect()
            ->route('student.dashboard')
            ->with('status', 'Tes ini belum selesai, jadi hasilnya belum tersedia.');
    }

    private function resultData(Attempt $attempt): array
    {
        $attempt->load([
            'testVersion',
            'certificate',
            'sections' => fn ($query) => $query->with([
                'testSection',
                'evaluations' => fn ($evaluations) => $evaluations->orderByDesc('id'),
            ]),
        ]);

        $reviewSections = collect();
        $attemptAnswers = collect();

        if ($attempt->testVersion->isPractice()) {
            $attempt->load('answers');
            $attemptAnswers = $attempt->answers->keyBy('question_id');
            $reviewSections = TestSection::query()
                ->where('test_version_id', $attempt->test_version_id)
                ->whereIn('skill', ['listening', 'reading'])
                ->orderBy('order_no')
                ->with([
                    'questionGroups' => fn ($groups) => $groups
                        ->orderBy('order_no')
                        ->with(['questions' => fn ($questions) => $questions->orderBy('order_no')]),
                ])
                ->get();
        }

        return [
            'attempt' => $attempt,
            'sections' => $attempt->sections->sortBy('testSection.order_no')->values(),
            'usesAiReview' => $attempt->testVersion->usesAiReview(),
            'reviewSections' => $reviewSections,
            'attemptAnswers' => $attemptAnswers,
        ];
    }
}
