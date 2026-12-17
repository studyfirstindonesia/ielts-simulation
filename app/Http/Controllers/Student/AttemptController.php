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
    /** @var array<string, array{label: string, statuses: list<string>}> */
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
        Gate::authorize('view', $attempt);

        if (in_array($attempt->status, ['preparing', 'ongoing'], true)) {
            return redirect()
                ->route('student.dashboard')
                ->with('status', 'Tes ini belum selesai, jadi hasilnya belum tersedia.');
        }

        $attempt->load([
            'testVersion',
            'certificate',
            'sections' => fn ($query) => $query->with([
                'testSection',
                'evaluations' => fn ($evaluations) => $evaluations
                    ->where('source', 'human')
                    ->orderByDesc('id'),
            ]),
        ]);

        return view('student.attempts.show', [
            'attempt' => $attempt,
            'sections' => $attempt->sections->sortBy('testSection.order_no')->values(),
        ]);
    }
}
