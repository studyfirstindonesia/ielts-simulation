@props(['title' => 'Laporan'])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .report-toolbar {
                display: none !important;
            }
        }

        @page {
            margin: 16mm;
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800 antialiased print:bg-white">
    <div class="mx-auto max-w-3xl px-4 py-8 print:max-w-none print:p-0">
        {{ $slot }}
    </div>
</body>

</html>
