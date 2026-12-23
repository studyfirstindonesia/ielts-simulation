<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AttemptController extends Controller
{
    private const STATUS_FILTERS = [
        'in_progress' => ['label' => 'Berlangsung', 'statuses' => ['preparing', 'ongoing']],
        'submitted' => ['label' => 'Menunggu penilaian', 'statuses' => ['submitted']],
        'graded' => ['label' => 'Selesai dinilai', 'statuses' => ['graded']],
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) && array_key_exists($status, self::STATUS_FILTERS) ? $status : null;

        $attempts = $request->user()->attempts()
            ->with('testVersion')
            ->when($status, fn (Builder $query) => $query->whereIn('status', self::STATUS_FILTERS[$status]['statuses']))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('student.attempts.index', [
            'attempts' => $attempts,
            'filters' => self::STATUS_FILTERS,
            'activeStatus' => $status,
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

        return [
            'attempt' => $attempt,
            'sections' => $attempt->sections->sortBy('testSection.order_no')->values(),
            'usesAiReview' => $attempt->testVersion->usesAiReview(),
        ];
    }
}
