@props([
    'id' => 'month-year-picker',
    'action',
    'paramName' => 'month',
    'selectedMonth' => 'all',
    'selectedLabel' => 'Tampilkan semua',
    'initialYear',
    'maxYear',
    'maxMonth',
    'hiddenInputs' => [],
    'anchor' => '',
])

@php
    $months = [
        '01' => 'Jan',
        '02' => 'Feb',
        '03' => 'Mar',
        '04' => 'Apr',
        '05' => 'Mei',
        '06' => 'Jun',
        '07' => 'Jul',
        '08' => 'Agu',
        '09' => 'Sep',
        '10' => 'Okt',
        '11' => 'Nov',
        '12' => 'Des',
    ];
    $resetUrl = $action . '?' . http_build_query([...$hiddenInputs, $paramName => 'all']) . ($anchor !== '' ? '#' . $anchor : '');
    $formAction = $action . ($anchor !== '' ? '#' . $anchor : '');
@endphp

<details id="{{ $id }}" class="relative shrink-0" data-initial-year="{{ $initialYear }}" data-max-year="{{ $maxYear }}"
    data-max-month="{{ $maxMonth }}" data-selected-month="{{ $selectedMonth }}">
    <summary
        class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b72]">
        <span>{{ $selectedLabel }}</span>
        <x-heroicon-o-chevron-down class="size-4 text-slate-400" aria-hidden="true" />
    </summary>

    <div class="absolute right-0 top-full z-30 mt-2 w-64 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
        <div class="flex items-center justify-between">
            <button type="button" data-year-prev aria-label="Tahun sebelumnya"
                class="grid size-8 place-items-center rounded-lg bg-slate-50 text-slate-600 hover:bg-slate-100">
                <x-heroicon-o-chevron-left class="size-4" aria-hidden="true" />
            </button>
            <span data-year-label class="text-sm font-bold text-slate-800">{{ $initialYear }}</span>
            <button type="button" data-year-next aria-label="Tahun berikutnya" @disabled($initialYear >= $maxYear)
                @class([
                    'grid size-8 place-items-center rounded-lg bg-slate-50',
                    'cursor-not-allowed text-slate-300' => $initialYear >= $maxYear,
                    'text-slate-600 hover:bg-slate-100' => $initialYear < $maxYear,
                ])>
                <x-heroicon-o-chevron-right class="size-4" aria-hidden="true" />
            </button>
        </div>

        <div class="my-3 border-t border-slate-100"></div>

        <form method="GET" action="{{ $formAction }}" data-picker-form>
            @foreach ($hiddenInputs as $inputKey => $inputValue)
                @if ($inputValue !== null && $inputValue !== '')
                    <input type="hidden" name="{{ $inputKey }}" value="{{ $inputValue }}">
                @endif
            @endforeach
            <input type="hidden" name="{{ $paramName }}" data-picker-input value="{{ $selectedMonth }}">

            <div class="grid grid-cols-3 gap-1.5">
                @foreach ($months as $num => $name)
                    @php
                        $monthInt = (int) $num;
                        $isFuture = $initialYear > $maxYear || ($initialYear === $maxYear && $monthInt > $maxMonth);
                        $isCurrentCell = !$isFuture && $selectedMonth === $initialYear . '-' . $num;
                    @endphp
                    <button type="button" data-month="{{ $num }}" @disabled($isFuture) @class([
                        'rounded-lg py-2 text-xs font-medium transition-colors',
                        'border border-[#126b72] bg-[#e8f4f4] font-semibold text-[#126b72]' => $isCurrentCell,
                        'cursor-not-allowed border border-transparent text-slate-300' => $isFuture,
                        'border border-transparent text-slate-700 hover:bg-slate-50' => !$isCurrentCell && !$isFuture,
                    ])>
                        {{ $name }}
                    </button>
                @endforeach
            </div>
        </form>

        <div class="mt-3 border-t border-slate-100 pt-2.5">
            <a href="{{ $resetUrl }}" @class([
                'block w-full rounded-lg py-1.5 text-center text-xs font-semibold transition-colors',
                'bg-[#e8f4f4] text-[#126b72]' => $selectedMonth === 'all',
                'text-slate-600 hover:bg-slate-50' => $selectedMonth !== 'all',
            ])>
                Tampilkan semua
            </a>
        </div>
    </div>
</details>

<script>
    (() => {
        const picker = document.getElementById(@json($id));
        if (!picker) return;

        const maxYear = parseInt(picker.dataset.maxYear || String(new Date().getFullYear()), 10);
        const maxMonth = parseInt(picker.dataset.maxMonth || String(new Date().getMonth() + 1), 10);
        let year = Math.min(maxYear, parseInt(picker.dataset.initialYear || String(maxYear), 10));
        const selectedMonth = picker.dataset.selectedMonth || 'all';
        const yearLabel = picker.querySelector('[data-year-label]');
        const nextBtn = picker.querySelector('[data-year-next]');
        const form = picker.querySelector('[data-picker-form]');
        const input = picker.querySelector('[data-picker-input]');
        const monthButtons = picker.querySelectorAll('[data-month]');

        const syncCells = () => {
            yearLabel.textContent = String(year);
            const atMaxYear = year >= maxYear;
            if (nextBtn) {
                nextBtn.disabled = atMaxYear;
                nextBtn.classList.toggle('cursor-not-allowed', atMaxYear);
                nextBtn.classList.toggle('text-slate-300', atMaxYear);
                nextBtn.classList.toggle('text-slate-600', !atMaxYear);
                nextBtn.classList.toggle('hover:bg-slate-100', !atMaxYear);
            }

            monthButtons.forEach((btn) => {
                const monthInt = parseInt(btn.dataset.month || '1', 10);
                const isFuture = year > maxYear || (year === maxYear && monthInt > maxMonth);
                const isActive = !isFuture && selectedMonth === `${year}-${btn.dataset.month}`;

                btn.disabled = isFuture;
                btn.classList.toggle('cursor-not-allowed', isFuture);
                btn.classList.toggle('text-slate-300', isFuture);
                btn.classList.toggle('border-[#126b72]', isActive);
                btn.classList.toggle('bg-[#e8f4f4]', isActive);
                btn.classList.toggle('font-semibold', isActive);
                btn.classList.toggle('text-[#126b72]', isActive);
                btn.classList.toggle('border-transparent', !isActive);
                btn.classList.toggle('text-slate-700', !isActive && !isFuture);
                btn.classList.toggle('hover:bg-slate-50', !isActive && !isFuture);
            });
        };

        picker.querySelector('[data-year-prev]')?.addEventListener('click', () => {
            year -= 1;
            syncCells();
        });

        nextBtn?.addEventListener('click', () => {
            if (year >= maxYear) return;
            year += 1;
            syncCells();
        });

        monthButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (btn.disabled) return;
                input.value = `${year}-${btn.dataset.month}`;
                form.submit();
            });
        });

        document.addEventListener('click', (event) => {
            if (picker.open && !picker.contains(event.target)) {
                picker.open = false;
            }
        });
    })();
</script>