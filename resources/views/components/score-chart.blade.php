@props(['points'])

@php
    $width = 640;
    $height = 256;
    $padLeft = 40;
    $padRight = 32;
    $padTop = 34;
    $padBottom = 42;
    $plotWidth = $width - $padLeft - $padRight;
    $plotHeight = $height - $padTop - $padBottom;
    $baselineY = $padTop + $plotHeight;
    $count = count($points);
    $gradientId = 'score-area-' . \Illuminate\Support\Str::random(8);

    $coordinates = collect($points)->values()->map(function (array $point, int $index) use ($count, $padLeft, $padTop, $plotWidth, $plotHeight): array {
        $band = max(0.0, min(9.0, (float) $point['band']));
        $x = $padLeft + ($count > 1 ? $plotWidth * $index / ($count - 1) : $plotWidth / 2);
        $y = $padTop + $plotHeight * (1 - $band / 9);

        return [
            ...$point,
            'band' => $band,
            'x' => round($x, 1),
            'y' => round($y, 1),
        ];
    });

    $line = $coordinates->map(fn(array $point): string => $point['x'] . ',' . $point['y'])->implode(' ');
    $areaPoints = $count > 1
        ? $coordinates->first()['x'] . ',' . $baselineY . ' ' . $line . ' ' . $coordinates->last()['x'] . ',' . $baselineY
        : '';
@endphp

<div class="rounded-xl border border-slate-100 bg-gradient-to-b from-slate-50/70 to-white p-3 sm:p-4">
    <svg viewBox="0 0 {{ $width }} {{ $height }}" class="h-auto w-full select-none overflow-visible" role="img"
        aria-label="Grafik perkembangan overall band dari {{ $count }} tes terakhir">
        <defs>
            <linearGradient id="{{ $gradientId }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#2563eb" stop-opacity="0.20" />
                <stop offset="100%" stop-color="#2563eb" stop-opacity="0.01" />
            </linearGradient>
        </defs>

        @foreach ([0, 3, 4.5, 6, 7.5, 9] as $tick)
            @php($tickY = round($padTop + $plotHeight * (1 - $tick / 9), 1))
            <line
                x1="{{ $padLeft }}"
                x2="{{ $width - $padRight }}"
                y1="{{ $tickY }}"
                y2="{{ $tickY }}"
                @class([
                    'stroke-slate-300' => $tick === 0,
                    'stroke-slate-200/90' => $tick !== 0,
                ])
                stroke-width="1"
                @if ($tick !== 0) stroke-dasharray="4 4" @endif
            />
            <text
                x="{{ $padLeft - 10 }}"
                y="{{ $tickY + 3.5 }}"
                text-anchor="end"
                class="fill-slate-400 text-[10.5px] tabular-nums"
            >
                {{ $tick == (int) $tick ? (int) $tick : number_format($tick, 1) }}
            </text>
        @endforeach

        @if ($count > 1)
            <polygon points="{{ $areaPoints }}" fill="url(#{{ $gradientId }})" />
            <polyline
                points="{{ $line }}"
                fill="none"
                class="stroke-blue-600"
                stroke-width="2.5"
                stroke-linejoin="round"
                stroke-linecap="round"
            />
        @endif

        @foreach ($coordinates as $point)
            @php($isLatest = $loop->last)
            <g class="group cursor-pointer">
                <title>{{ $point['title'] }}: band {{ number_format($point['band'], 1) }}</title>

                <line
                    x1="{{ $point['x'] }}"
                    x2="{{ $point['x'] }}"
                    y1="{{ $point['y'] }}"
                    y2="{{ $baselineY }}"
                    class="stroke-blue-200/70 transition-colors duration-150 group-hover:stroke-blue-400"
                    stroke-width="1"
                    stroke-dasharray="3 3"
                />

                @if ($isLatest)
                    <circle
                        cx="{{ $point['x'] }}"
                        cy="{{ $point['y'] }}"
                        r="9.5"
                        class="fill-blue-600/15"
                    />
                @endif

                <circle
                    cx="{{ $point['x'] }}"
                    cy="{{ $point['y'] }}"
                    r="{{ $isLatest ? 5 : 4.25 }}"
                    class="fill-blue-600 stroke-white transition-transform duration-150 group-hover:scale-125"
                    style="transform-box: fill-box; transform-origin: center;"
                    stroke-width="2"
                />

                <rect
                    x="{{ $point['x'] - 16 }}"
                    y="{{ $point['y'] - 27 }}"
                    width="32"
                    height="17"
                    rx="6"
                    @class([
                        'transition-colors duration-150',
                        'fill-blue-600 stroke-blue-600' => $isLatest,
                        'fill-white stroke-slate-200 group-hover:stroke-blue-300' => !$isLatest,
                    ])
                    stroke-width="1"
                />
                <text
                    x="{{ $point['x'] }}"
                    y="{{ $point['y'] - 15 }}"
                    text-anchor="middle"
                    @class([
                        'text-[10.5px] font-semibold tabular-nums',
                        'fill-white' => $isLatest,
                        'fill-slate-700' => !$isLatest,
                    ])
                >
                    {{ number_format($point['band'], 1) }}
                </text>

                <text
                    x="{{ $point['x'] }}"
                    y="{{ $height - 14 }}"
                    text-anchor="middle"
                    @class([
                        'text-[10.5px]',
                        'fill-slate-700 font-medium' => $isLatest,
                        'fill-slate-500' => !$isLatest,
                    ])
                >
                    {{ $point['label'] }}
                </text>
            </g>
        @endforeach
    </svg>
</div>

<ul class="sr-only">
    @foreach ($coordinates as $point)
        <li>{{ $point['label'] }}, {{ $point['title'] }}: band {{ number_format($point['band'], 1) }}</li>
    @endforeach
</ul>