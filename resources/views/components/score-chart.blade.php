@props(['points'])

@php
    $width = 760;
    $height = 240;
    $padLeft = 40;
    $padRight = 24;
    $padTop = 20;
    $padBottom = 38;
    $plotWidth = $width - $padLeft - $padRight;
    $plotHeight = $height - $padTop - $padBottom;
    $baselineY = $padTop + $plotHeight;
    $uid = \Illuminate\Support\Str::random(6);

    $pointList = collect($points)->values()->map(function (array $point): array {
        return [
            ...$point,
            'band' => max(0.0, min(9.0, (float) $point['band'])),
            'mode' => ($point['mode'] ?? 'simulation') === 'practice' ? 'practice' : 'simulation',
            'date_key' => $point['date_key'] ?? $point['label'],
            'full_date' => $point['full_date'] ?? $point['label'],
        ];
    });

    $bands = $pointList->pluck('band');
    $minBand = $bands->isNotEmpty() ? max(0.0, floor($bands->min() * 2) / 2 - 0.5) : 0.0;
    $maxBand = $bands->isNotEmpty() ? min(9.0, ceil($bands->max() * 2) / 2 + 0.5) : 9.0;

    if (($maxBand - $minBand) < 2.0) {
        $center = ($minBand + $maxBand) / 2;
        $minBand = max(0.0, floor(($center - 1.0) * 2) / 2);
        $maxBand = min(9.0, $minBand + 2.0);
        if (($maxBand - $minBand) < 2.0) {
            $minBand = max(0.0, $maxBand - 2.0);
        }
    }

    $span = max(0.5, $maxBand - $minBand);
    $step = $span <= 3.0 ? 0.5 : ($span <= 6.0 ? 1.0 : 1.5);
    $ticks = [];
    for ($t = $minBand; $t <= $maxBand + 0.001; $t += $step) {
        $ticks[] = round($t, 1);
    }

    $slots = $pointList
        ->unique('date_key')
        ->values()
        ->map(fn (array $item, int $idx): array => [
            'date_key' => $item['date_key'],
            'label' => $item['label'],
            'index' => $idx,
        ]);

    $slotCount = $slots->count();
    $slotMap = $slots->keyBy('date_key')->map(function (array $slot) use ($slotCount, $padLeft, $plotWidth): array {
        $x = $padLeft + ($slotCount > 1 ? $plotWidth * $slot['index'] / ($slotCount - 1) : $plotWidth / 2);

        return [...$slot, 'x' => round($x, 1)];
    });

    $mapPoint = function (array $point) use ($slotMap, $padTop, $plotHeight, $minBand, $span): array {
        $x = $slotMap[$point['date_key']]['x'];
        $y = $padTop + $plotHeight * (1 - ($point['band'] - $minBand) / $span);

        return [...$point, 'x' => $x, 'y' => round($y, 1)];
    };

    $simulationPoints = $pointList->where('mode', 'simulation')->values()->map($mapPoint)->all();
    $practicePoints = $pointList->where('mode', 'practice')->values()->map($mapPoint)->all();

    $buildSmoothPaths = function (array $series) use ($padTop, $baselineY): array {
        $n = count($series);
        if ($n < 2) {
            return ['line' => '', 'area' => ''];
        }

        $line = 'M ' . $series[0]['x'] . ',' . $series[0]['y'];
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $series[max(0, $i - 1)];
            $p1 = $series[$i];
            $p2 = $series[$i + 1];
            $p3 = $series[min($n - 1, $i + 2)];

            $cp1x = round($p1['x'] + ($p2['x'] - $p0['x']) / 6, 1);
            $cp1y = round(max($padTop, min($baselineY, $p1['y'] + ($p2['y'] - $p0['y']) / 6)), 1);
            $cp2x = round($p2['x'] - ($p3['x'] - $p1['x']) / 6, 1);
            $cp2y = round(max($padTop, min($baselineY, $p2['y'] - ($p3['y'] - $p1['y']) / 6)), 1);

            $line .= " C {$cp1x},{$cp1y} {$cp2x},{$cp2y} {$p2['x']},{$p2['y']}";
        }

        $area = 'M ' . $series[0]['x'] . ',' . $baselineY
            . ' L ' . $series[0]['x'] . ',' . $series[0]['y']
            . substr($line, strpos($line, ' C'))
            . ' L ' . $series[$n - 1]['x'] . ',' . $baselineY . ' Z';

        return ['line' => $line, 'area' => $area];
    };

    $simulationPaths = $buildSmoothPaths($simulationPoints);
    $practicePaths = $buildSmoothPaths($practicePoints);
@endphp

<div>
    <svg viewBox="0 0 {{ $width }} {{ $height }}" class="h-auto w-full select-none overflow-visible" role="img"
        aria-label="Grafik perkembangan overall band dari {{ $pointList->count() }} tes">
        <defs>
            <linearGradient id="sim-grad-{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#f4845f" stop-opacity="0.45" />
                <stop offset="100%" stop-color="#f4845f" stop-opacity="0.22" />
            </linearGradient>
            <linearGradient id="prac-grad-{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#c084fc" stop-opacity="0.42" />
                <stop offset="100%" stop-color="#c084fc" stop-opacity="0.18" />
            </linearGradient>
        </defs>

        @foreach ($ticks as $tick)
            @php $tickY = round($padTop + $plotHeight * (1 - ($tick - $minBand) / $span), 1); @endphp
            <line
                x1="{{ $padLeft }}"
                x2="{{ $width - $padRight }}"
                y1="{{ $tickY }}"
                y2="{{ $tickY }}"
                class="stroke-slate-200/80"
                stroke-width="1"
            />
            <text
                x="{{ $padLeft - 10 }}"
                y="{{ $tickY + 3.5 }}"
                text-anchor="end"
                class="fill-slate-400 text-[10px] tabular-nums"
            >
                {{ number_format($tick, 1, ',', '.') }}
            </text>
        @endforeach

        @if ($practicePaths['area'] !== '')
            <path d="{{ $practicePaths['area'] }}" fill="url(#prac-grad-{{ $uid }})" />
            <path d="{{ $practicePaths['line'] }}" fill="none" stroke="#b975f0" stroke-width="1.75" stroke-linecap="round" />
        @endif

        @if ($simulationPaths['area'] !== '')
            <path d="{{ $simulationPaths['area'] }}" fill="url(#sim-grad-{{ $uid }})" />
            <path d="{{ $simulationPaths['line'] }}" fill="none" stroke="#f4845f" stroke-width="1.75" stroke-linecap="round" />
        @endif

        @foreach ($slotMap as $slot)
            <text
                x="{{ $slot['x'] }}"
                y="{{ $height - 12 }}"
                text-anchor="middle"
                class="fill-slate-500 text-[10px]"
            >
                {{ $slot['label'] }}
            </text>
        @endforeach

        @foreach ($practicePoints as $point)
            <circle
                cx="{{ $point['x'] }}"
                cy="{{ $point['y'] }}"
                r="{{ count($practicePoints) === 1 ? 4.5 : 3.5 }}"
                class="cursor-pointer fill-[#b975f0] stroke-white transition-transform duration-150 hover:scale-150"
                style="transform-box: fill-box; transform-origin: center;"
                stroke-width="1.5"
            >
                <title>{{ $point['full_date'] }} · Practice ({{ $point['title'] }}): Band {{ number_format($point['band'], 1, ',', '.') }}</title>
            </circle>
        @endforeach

        @foreach ($simulationPoints as $point)
            <circle
                cx="{{ $point['x'] }}"
                cy="{{ $point['y'] }}"
                r="{{ count($simulationPoints) === 1 ? 4.5 : 3.5 }}"
                class="cursor-pointer fill-[#f4845f] stroke-white transition-transform duration-150 hover:scale-150"
                style="transform-box: fill-box; transform-origin: center;"
                stroke-width="1.5"
            >
                <title>{{ $point['full_date'] }} · Simulation ({{ $point['title'] }}): Band {{ number_format($point['band'], 1, ',', '.') }}</title>
            </circle>
        @endforeach
    </svg>

    <div class="mt-3 flex items-center justify-center gap-6 text-xs text-slate-600">
        <span class="inline-flex items-center gap-1.5">
            <span class="size-2 rounded-full bg-[#f4845f]" aria-hidden="true"></span>
            Simulation
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="size-2 rounded-full bg-[#b975f0]" aria-hidden="true"></span>
            Practice
        </span>
    </div>
</div>

<ul class="sr-only">
    @foreach ($pointList as $point)
        <li>{{ $point['full_date'] }}, {{ $point['mode'] === 'practice' ? 'Practice' : 'Simulation' }} ({{ $point['title'] }}): band {{ number_format($point['band'], 1) }}</li>
    @endforeach
</ul>
