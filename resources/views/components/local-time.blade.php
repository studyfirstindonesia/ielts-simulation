@props(['value', 'format' => 'd F Y, H:i'])

@if ($value)
    <time datetime="{{ $value->toIso8601String() }}" {{ $attributes }}>
        {{ $value->copy()->timezone(config('app.display_timezone'))->locale('id')->translatedFormat($format . ' T') }}
    </time>
@endif
