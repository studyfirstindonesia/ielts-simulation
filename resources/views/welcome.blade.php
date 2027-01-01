@php
    $whatsappNumber = preg_replace('/\D+/', '', (string) config('services.whatsapp.admin_number'));
    if (str_starts_with($whatsappNumber, '0')) {
        $whatsappNumber = '62'.substr($whatsappNumber, 1);
    }
    $contactUrl = $whatsappNumber !== '' ? 'https://wa.me/'.$whatsappNumber : null;
    $studentEntryUrl = route(auth()->user()?->role === 'student' ? 'student.dashboard' : 'login');
    $socialLinks = array_filter(
        array_merge(config('services.studyfirst_social', []), ['whatsapp' => $contactUrl]),
        fn (?string $url): bool => $url !== null && str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL) !== false,
    );
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Persiapan IELTS, dari latihan hingga simulasi. Latih kemampuan per bagian dengan Practice atau coba alur tes lengkap dengan Simulation.">

        <title>IELTS Simulation — Study First</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-[#353535] antialiased selection:bg-[#1d7594] selection:text-white">
        {{-- Navigation --}}
        <header class="sticky top-0 z-50 border-b border-[#dadbd5] bg-white">
            <div class="mx-auto flex h-[66px] max-w-[1440px] items-center justify-between px-5 sm:px-10 lg:px-[72px] min-[1440px]:h-[80px] min-[1440px]:px-[80px]">
                <a href="#beranda" class="flex shrink-0 items-center">
                    <img
                        src="{{ asset('images/landing/logo-studyfirst.png') }}"
                        alt="Study First"
                        class="h-[38px] w-auto object-contain min-[1440px]:h-[46px] min-[1440px]:w-[161px]"
                    >
                </a>

                <div class="hidden items-center gap-[24px] lg:flex min-[1440px]:gap-[30px]">
                    <nav aria-label="Primary Navigation" class="flex items-center gap-[20px] min-[1440px]:gap-[25px]">
                        <a href="#beranda" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            Beranda
                        </a>
                        <a href="#perbandingan" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            Practice vs Simulation
                        </a>
                        <a href="#struktur-ujian" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            IELTS Test
                        </a>
                        <a href="#katalog" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            Katalog
                        </a>
                        <a href="#kontak" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            Kontak
                        </a>
                        <a href="#faq" class="py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#202125] transition hover:text-[#1d7594] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            FAQ
                        </a>
                    </nav>

                    <a
                        href="{{ $studentEntryUrl }}"
                        class="inline-flex h-[40px] w-[84px] cursor-pointer items-center justify-center rounded-[8px] border border-[#dadbd5] bg-[#1d7594] px-[14px] py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[96px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                    >
                        Login
                    </a>
                </div>

                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav"
                    class="inline-flex items-center justify-center rounded-lg border border-[#dadbd5] p-2 text-[#202125] lg:hidden"
                >
                    <span class="sr-only">Buka menu navigasi</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobile-nav" class="hidden border-t border-[#dadbd5] bg-white px-5 py-4 lg:hidden">
                <nav class="flex flex-col gap-2">
                    <a href="#beranda" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">Beranda</a>
                    <a href="#perbandingan" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">Practice vs Simulation</a>
                    <a href="#struktur-ujian" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">IELTS Test</a>
                    <a href="#katalog" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">Katalog</a>
                    <a href="#kontak" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">Kontak</a>
                    <a href="#faq" class="rounded-lg px-3 py-2 font-['Roboto'] text-[15px] font-semibold text-[#202125] hover:bg-slate-50">FAQ</a>
                    <a
                        href="{{ $studentEntryUrl }}"
                        class="mt-2 inline-flex cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-4 py-2.5 font-['Roboto'] text-[15px] font-semibold text-white"
                    >
                        Login
                    </a>
                </nav>
            </div>
        </header>

        <main class="overflow-x-clip">
            {{-- Hero Section (Figma: top 81, h 611px) --}}
            <section
                id="beranda"
                class="relative overflow-hidden lg:h-[550px] xl:h-[570px] min-[1440px]:h-[611px]"
                style="background-image: linear-gradient(106.13deg, rgba(29, 117, 148, 0.8) 51.88%, rgba(253, 196, 51, 0.8) 103.06%);"
            >
                <div class="relative mx-auto h-full max-w-[1440px] px-5 pt-10 pb-28 sm:px-10 lg:px-[72px] lg:pt-[46px] lg:pb-0 xl:px-[88px] xl:pt-[50px] min-[1440px]:px-[102px] min-[1440px]:pt-[60px]">
                    {{-- Left Content (Figma: w 686px) --}}
                    <div data-reveal class="reveal-left relative z-30 flex max-w-[520px] flex-col gap-[14px] xl:max-w-[580px] xl:gap-[16px] min-[1440px]:max-w-[686px] min-[1440px]:gap-[20px]">
                        <h1 class="text-[30px] font-bold leading-[1.3] text-white sm:text-[34px] lg:text-[36px] lg:leading-[48px] xl:text-[40px] xl:leading-[54px] min-[1440px]:text-[46px] min-[1440px]:leading-[64px]">
                            Get Closer to Your <span class="text-[#fdc433]">IELTS</span> Band Score
                        </h1>

                        <p class="text-[16px] font-bold leading-[24px] text-white sm:text-[18px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">
                            Practice. Get Feedback. Track Your Progress.
                        </p>

                        <p class="max-w-[500px] text-[14px] font-normal leading-[22px] text-white sm:text-[15px] min-[1440px]:max-w-[640px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Take control of your IELTS preparation. Our Free Mini Practice helps you stay consistent with 3 tests per month, personalized feedback, and a clear view of your score improvement. So, you can hit your goals with confidence.
                        </p>

                        <div class="mt-1 flex flex-wrap items-center gap-[12px]">
                            <button
                                type="button"
                                data-open-free-modal
                                class="inline-flex h-[44px] w-[166px] cursor-pointer items-center justify-center rounded-[8px] bg-[#fdc433] px-[14px] py-[10px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-black shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#e8a702] min-[1440px]:h-[48px] min-[1440px]:w-[180px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                            >
                                Try Free Practice
                            </button>
                            @if ($contactUrl)
                                <a
                                    href="{{ $contactUrl }}"
                                    class="inline-flex h-[46px] w-[140px] cursor-pointer items-center justify-center rounded-[8px] border-2 border-[#1d7594] bg-white px-[14px] py-[10px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#1d7594] shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-slate-50 min-[1440px]:h-[52px] min-[1440px]:w-[151px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                                >
                                    Hubungi Admin
                                </a>
                            @else
                                <button
                                    type="button"
                                    class="inline-flex h-[46px] w-[140px] cursor-pointer items-center justify-center rounded-[8px] border-2 border-[#1d7594] bg-white px-[14px] py-[10px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#1d7594] shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-slate-50 min-[1440px]:h-[52px] min-[1440px]:w-[151px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                                >
                                    Hubungi Admin
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Right Illustration (Figma: left calc(50%+7px), top 11-81 = -70px, size 698px) --}}
                    <div data-reveal class="reveal-right reveal-delay-1 relative z-10 mt-6 flex justify-center lg:pointer-events-none lg:absolute lg:right-4 lg:top-[-35px] lg:mt-0 lg:block lg:size-[530px] xl:right-6 xl:top-[-45px] xl:size-[570px] min-[1440px]:left-[calc(50%+7px)] min-[1440px]:right-auto min-[1440px]:top-[-70px] min-[1440px]:size-[698px]">
                        <img
                            src="{{ asset('images/landing/hero-student.png') }}"
                            alt="Ilustrasi peserta IELTS Study First"
                            class="h-auto w-full max-w-[420px] object-cover lg:size-full lg:max-w-none"
                        >
                    </div>
                </div>

                {{-- Cloud Wave Bottom Divider (Figma: top 544-81 = 463px, w 1510px) --}}
                <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-[90px] overflow-hidden sm:h-[120px] lg:top-[420px] lg:bottom-auto lg:h-[130px] xl:top-[435px] xl:h-[135px] min-[1440px]:top-[463px] min-[1440px]:h-[148px]">
                    <img
                        src="{{ asset('images/landing/wave-bg.svg') }}"
                        alt=""
                        class="mx-auto h-auto w-[1510px] max-w-none -translate-x-[35px] sm:w-[106%] sm:translate-x-[-3%] lg:w-[1510px] lg:translate-x-0"
                    >
                </div>
            </section>

            {{-- Practice vs Simulation Comparison --}}
            <section id="perbandingan" class="relative z-30 bg-white pb-20 pt-8 lg:pb-[104px] lg:pt-[52px]">
                <div class="relative mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[72px] xl:px-[88px] min-[1440px]:px-[102px]">
                    {{-- Decorative paper plane --}}
                    <img
                        src="{{ asset('images/landing/paper-plane-left.svg') }}"
                        alt=""
                        class="pointer-events-none absolute left-[34px] top-[-38px] hidden h-[63px] w-[91px] -rotate-[13.43deg] lg:block"
                    >

                    <div class="flex flex-col items-start justify-between gap-12 lg:flex-row lg:gap-8 min-[1440px]:gap-[81px]">
                        {{-- Left description --}}
                        <div data-reveal class="reveal-left flex w-full max-w-[470px] shrink-0 flex-col items-start gap-[36px] lg:w-[410px] lg:gap-[48px] lg:pt-[32px] xl:w-[435px] min-[1440px]:w-[470px] min-[1440px]:gap-[60px] min-[1440px]:pt-[41px]">
                            <h2 class="text-[26px] font-bold leading-[1.4] text-[#192a3d] sm:text-[28px] min-[1440px]:text-[32px] min-[1440px]:leading-[48px]">
                                <span class="text-[#e8a702]">Practice</span>
                                vs <span class="text-[#1d7594]">Simulation</span>
                                <br>
                                <span class="sm:whitespace-nowrap">
                                    <span class="relative inline-block">
                                        Mana yang Tepat
                                        <img
                                            src="{{ asset('images/landing/underline-practice.svg') }}"
                                            alt=""
                                            class="pointer-events-none absolute -bottom-6 left-1 w-full rotate-[5.56deg]"
                                        >
                                    </span>
                                    Untukmu?
                                </span>
                            </h2>

                            <div class="flex flex-col gap-[24px] min-[1440px]:gap-[30px]">
                                <p class="text-[15px] font-medium leading-[25px] text-[#353535] sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                                    Sesuaikan metode latihan dengan kebutuhan persiapan IELTS kamu saat ini. Pahami perbedaan fitur sebelum memilih paket.
                                </p>

                                <img
                                    src="{{ asset('images/landing/book-lightbulb.svg') }}"
                                    alt=""
                                    class="size-[84px] min-[1440px]:size-[99px]"
                                >
                            </div>
                        </div>

                        {{-- Right comparison cards --}}
                        <div class="grid w-full grid-cols-1 justify-items-center gap-[18px] sm:grid-cols-2 lg:w-[610px] lg:shrink-0 xl:w-[650px] min-[1440px]:w-[708px] min-[1440px]:gap-[22px]">
                            {{-- Card: Practice --}}
                            <div data-reveal class="reveal reveal-delay-1 flex w-full max-w-[343px] flex-col overflow-hidden rounded-[12px] bg-white shadow-[0px_1px_10px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:-translate-y-1 lg:min-h-[365px] min-[1440px]:min-h-[385px]">
                                <div class="flex h-[90px] items-center justify-between bg-[#e8a702] pl-[22px] pr-[22px] pb-[16px] pt-[20px] min-[1440px]:h-[97px] min-[1440px]:px-[24px] min-[1440px]:pb-[18px] min-[1440px]:pt-[24px]">
                                    <div class="flex flex-col gap-[6px]">
                                        <span class="inline-flex h-[22px] w-[95px] items-center justify-center rounded-[12px] bg-white/40 text-[10px] font-bold leading-[18px] text-white">
                                            Mode Santai
                                        </span>
                                        <h3 class="text-[24px] font-bold leading-[34px] text-white min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">Practice</h3>
                                    </div>
                                    <img
                                        src="{{ asset('images/landing/icon-book-open.svg') }}"
                                        alt=""
                                        class="size-[40px] shrink-0 min-[1440px]:size-[45px]"
                                    >
                                </div>

                                <div class="flex flex-1 flex-col gap-[16px] bg-[#fff5dd] px-[18px] py-[18px] min-[1440px]:gap-[20px] min-[1440px]:px-[22px] min-[1440px]:py-[20px]">
                                    <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                        <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#fdc433] min-[1440px]:size-[36px]">
                                            <img src="{{ asset('images/landing/icon-smile.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                        </div>
                                        <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Latihan santai &amp; pendalaman materi</p>
                                    </div>
                                    <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                        <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#fdc433] min-[1440px]:size-[36px]">
                                            <img src="{{ asset('images/landing/icon-pause.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                        </div>
                                        <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Fleksibel / Bisa dijeda (pause)</p>
                                    </div>
                                    <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                        <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#fdc433] min-[1440px]:size-[36px]">
                                            <img src="{{ asset('images/landing/icon-component.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                        </div>
                                        <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Bisa dipilih per bagian (misal: Reading saja)</p>
                                    </div>
                                    <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                        <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#fdc433] min-[1440px]:size-[36px]">
                                            <img src="{{ asset('images/landing/icon-idea-bulb.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                        </div>
                                        <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Tersedia pembahasan langsung setelah selesai</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Card: Simulation --}}
                            <div data-reveal class="reveal reveal-delay-2 relative flex w-full max-w-[343px] flex-col rounded-[12px] bg-white shadow-[0px_1px_10px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:-translate-y-1 lg:min-h-[365px] min-[1440px]:min-h-[385px]">
                                <div class="absolute -top-[13px] right-[7px] z-10 inline-flex h-[24px] w-[137px] rotate-[2.74deg] items-center justify-center gap-[10px] rounded-[20px] border border-white bg-[#f37021]">
                                    <img src="{{ asset('images/landing/icon-star.svg') }}" alt="" class="size-[16px]">
                                    <span class="text-[10px] font-bold leading-[24px] text-white">Paling Populer</span>
                                </div>

                                <div class="flex flex-1 flex-col overflow-hidden rounded-[12px]">
                                    <div class="flex h-[90px] items-center justify-between bg-[#1d7594] pl-[22px] pr-[22px] pb-[16px] pt-[20px] min-[1440px]:h-[97px] min-[1440px]:px-[24px] min-[1440px]:pb-[18px] min-[1440px]:pt-[24px]">
                                        <div class="flex flex-col gap-[6px]">
                                            <span class="inline-flex h-[22px] w-fit items-center justify-center rounded-[12px] bg-white/40 px-3 text-[10px] font-bold leading-[18px] text-white">
                                                Ujian Sesungguhnya
                                            </span>
                                            <h3 class="text-[24px] font-bold leading-[34px] text-white min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">Simulation</h3>
                                        </div>
                                        <div class="flex size-[40px] shrink-0 items-center justify-center rounded-[12px] bg-white min-[1440px]:size-[45px]">
                                            <img src="{{ asset('images/landing/icon-time-dark.svg') }}" alt="" class="size-[24px] min-[1440px]:size-[26px]">
                                        </div>
                                    </div>

                                    <div class="flex flex-1 flex-col gap-[16px] bg-[#d8eff8] px-[18px] py-[18px] min-[1440px]:gap-[20px] min-[1440px]:px-[22px] min-[1440px]:py-[20px]">
                                        <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#2596be] min-[1440px]:size-[36px]">
                                                <img src="{{ asset('images/landing/icon-success.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                            </div>
                                            <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Simulasi kondisi ujian resmi sesungguhnya</p>
                                        </div>
                                        <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#2596be] min-[1440px]:size-[36px]">
                                                <img src="{{ asset('images/landing/icon-timer.svg') }}" alt="" class="size-[17px] min-[1440px]:size-[18px]">
                                            </div>
                                            <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Ketat (strict timer 2 jam 40 menit)</p>
                                        </div>
                                        <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#2596be] min-[1440px]:size-[36px]">
                                                <img src="{{ asset('images/landing/icon-list-ol.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                            </div>
                                            <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Wajib berurutan (Listening, Reading, Writing, Speaking)</p>
                                        </div>
                                        <div class="flex items-center gap-[14px] min-[1440px]:gap-[16px]">
                                            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-[8px] bg-[#2596be] min-[1440px]:size-[36px]">
                                                <img src="{{ asset('images/landing/icon-trophy.svg') }}" alt="" class="size-[20px] min-[1440px]:size-[21px]">
                                            </div>
                                            <p class="text-[14px] leading-[21px] text-[#353535] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">Fokus pada skor akhir (Band Score)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- IELTS Practice Sections --}}
            <section
                id="struktur-ujian"
                class="relative overflow-hidden py-20 lg:min-h-[739px] lg:py-[87px]"
                style="background-image: linear-gradient(103.60deg, rgba(29, 117, 148, 0.8) 51.88%, rgba(253, 196, 51, 0.8) 103.06%);"
            >
                <div class="relative mx-auto max-w-[1440px] px-5 sm:px-10 xl:px-[87px]">
                    <img
                        src="{{ asset('images/landing/paper-plane-right.svg') }}"
                        alt=""
                        class="pointer-events-none absolute right-[185px] top-[5px] hidden h-[63px] w-[91px] rotate-[26.5deg] lg:block"
                    >

                    <div data-reveal class="reveal mx-auto mb-14 flex max-w-[678px] flex-col items-center gap-[16px] text-center text-white lg:mb-[76px]">
                        <h2 class="text-[28px] font-bold leading-[1.4] sm:text-[32px] sm:leading-[48px]">
                            IELTS Practice Sections
                        </h2>
                        <p class="text-[16px] font-medium leading-[27px] sm:text-[18px]">
                            Kenali format, durasi, dan jumlah soal pada keempat bagian tes IELTS agar kamu siap mengatur strategi pengerjaan.
                        </p>
                    </div>

                    @php
                        $sections = [
                            [
                                'title' => 'Listening',
                                'color' => 'text-[#6f55c4]',
                                'badgeBg' => 'bg-[#6f55c4]/15 border-[#6f55c4] text-[#6f55c4]',
                                'buttonBg' => 'bg-[#6f55c4] hover:bg-[#5b42ad]',
                                'timeIcon' => 'icon-time-listening.svg',
                                'taskIcon' => 'icon-task-listening.svg',
                                'duration' => '30 Minutes',
                                'score' => 'Score: 6.5/7',
                                'description' => 'Practice with authentic audio materials and develop your listening comprehension skills - New Beginnings themed content.',
                                'heroIcon' => 'icon-headphones.svg',
                                'heroIconClass' => 'right-5 top-5 size-[56px] xl:size-[62px]',
                            ],
                            [
                                'title' => 'Reading',
                                'color' => 'text-[#fdc433]',
                                'badgeBg' => 'bg-[#feebbb] border-[#e8a702] text-[#e8a702]',
                                'buttonBg' => 'bg-[#fdc433] hover:bg-[#e8a702]',
                                'timeIcon' => 'icon-time-reading.svg',
                                'taskIcon' => 'icon-task-reading.svg',
                                'duration' => '60 minutes',
                                'score' => 'Score: 6.5/7',
                                'description' => 'Improve your reading comprehension with academic and general training passages - New Beginnings themed content.',
                                'heroIcon' => 'icon-books.svg',
                                'heroIconClass' => 'right-5 top-5 size-[56px] xl:size-[62px]',
                            ],
                            [
                                'title' => 'Writing',
                                'color' => 'text-[#457ace]',
                                'badgeBg' => 'bg-[#457ace]/15 border-[#457ace] text-[#457ace]',
                                'buttonBg' => 'bg-[#457ace] hover:bg-[#3566b5]',
                                'timeIcon' => 'icon-time-writing.svg',
                                'taskIcon' => 'icon-task-writing.svg',
                                'duration' => '60 minutes',
                                'score' => 'Score: 6.5/7',
                                'description' => 'Practice academic and general writing tasks with detailed scoring criteria - New Beginnings themed content.',
                                'heroIcon' => 'icon-writing-hand.svg',
                                'heroIconClass' => 'right-5 top-5 size-[56px] xl:size-[62px]',
                            ],
                            [
                                'title' => 'Speaking',
                                'color' => 'text-[#ea750e]',
                                'badgeBg' => 'bg-[#ee8f3b]/15 border-[#ee8f3b] text-[#ea750e]',
                                'buttonBg' => 'bg-[#ea750e] hover:bg-[#d16609]',
                                'timeIcon' => 'icon-time-speaking.svg',
                                'taskIcon' => 'icon-task-speaking.svg',
                                'duration' => '11-14 minutes',
                                'score' => 'Score: 6.5/7',
                                'description' => 'Record your responses and get AI-powered feedback on pronunciation and fluency - New Beginnings themed content.',
                                'heroIcon' => 'icon-speaking-head.svg',
                                'heroIconClass' => 'right-5 top-5 size-[54px] xl:size-[60px]',
                            ],
                        ];
                    @endphp

                    <div class="mx-auto grid max-w-[1266px] grid-cols-1 justify-items-center gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($sections as $sectionIndex => $section)
                            <article data-reveal class="reveal reveal-delay-{{ $sectionIndex + 1 }} relative flex min-h-[372px] w-full max-w-[303px] flex-col justify-between rounded-[8px] bg-white px-[22px] pb-[22px] pt-[28px] shadow-[0px_4px_12px_rgba(0,0,0,0.15)] transition-transform duration-300 hover:-translate-y-1.5">
                                <img
                                    src="{{ asset('images/landing/' . $section['heroIcon']) }}"
                                    alt=""
                                    class="pointer-events-none absolute {{ $section['heroIconClass'] }}"
                                >

                                <div class="flex flex-1 flex-col justify-between border-b border-[#d9d9d9] pb-[22px]">
                                    <div class="flex flex-col gap-[22px]">
                                        <h3 class="text-[26px] font-bold leading-[39px] {{ $section['color'] }}">
                                            {{ $section['title'] }}
                                        </h3>

                                        <div class="flex flex-col gap-[16px]">
                                            <div class="flex flex-nowrap items-center gap-[6px]">
                                                <span class="inline-flex h-[26px] items-center justify-center gap-[4px] whitespace-nowrap rounded-[8px] border {{ $section['badgeBg'] }} px-[8px] text-[10px] font-semibold leading-[18px] min-[1440px]:px-[10px] min-[1440px]:text-[11px]">
                                                    <img src="{{ asset('images/landing/' . $section['timeIcon']) }}" alt="" class="size-[13px] shrink-0 min-[1440px]:size-[14px]">
                                                    {{ $section['duration'] }}
                                                </span>
                                                <span class="inline-flex h-[26px] items-center justify-center gap-[4px] whitespace-nowrap rounded-[8px] border {{ $section['badgeBg'] }} px-[8px] text-[10px] font-semibold leading-[18px] min-[1440px]:px-[10px] min-[1440px]:text-[11px]">
                                                    <img src="{{ asset('images/landing/' . $section['taskIcon']) }}" alt="" class="size-[13px] shrink-0 min-[1440px]:size-[14px]">
                                                    {{ $section['score'] }}
                                                </span>
                                            </div>

                                            <p class="text-[14px] leading-[22px] text-[#353535]">
                                                {{ $section['description'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-[18px]">
                                    <button
                                        type="button"
                                        data-open-free-modal
                                        class="inline-flex h-[42px] w-full cursor-pointer items-center justify-center rounded-[8px] {{ $section['buttonBg'] }} font-['Roboto'] text-[14px] font-semibold leading-[20px] text-white shadow-[0px_4px_10px_rgba(0,0,0,0.15)] transition"
                                    >
                                        Free Practice
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Complete January Series Simulation --}}
            <section class="bg-white pb-6 pt-16 lg:pb-[24px] lg:pt-[88px] min-[1440px]:pt-[108px]">
                <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[56px] min-[1440px]:px-[76px]">
                    <div data-reveal class="reveal-scale grid grid-cols-1 items-center gap-10 rounded-[20px] bg-[#1d7594] px-6 py-10 text-white sm:px-12 lg:min-h-[420px] lg:grid-cols-12 lg:px-[60px] lg:py-[52px] min-[1440px]:min-h-[474px] min-[1440px]:px-[76px]">
                        <div class="flex max-w-[540px] flex-col items-start gap-[22px] lg:col-span-6">
                            <h2 class="text-[26px] font-bold leading-[1.35] text-white sm:text-[30px] min-[1440px]:text-[32px] min-[1440px]:leading-[44px]">
                                Complete January Series
                                <br class="hidden sm:inline">
                                Simulation
                            </h2>

                            <p class="text-[14px] font-normal leading-[24px] text-white/95 sm:text-[15px] min-[1440px]:text-[16px] min-[1440px]:leading-[26px]">
                                Take the full IELTS test with January themed content and new beginnings focused scenarios. Experience real exam conditions with comprehensive feedback.
                            </p>

                            <div class="flex flex-wrap items-center gap-x-[24px] gap-y-3 text-[13px] font-medium text-white sm:text-[14px]">
                                <div class="flex items-center gap-[8px]">
                                    <svg class="size-[18px] shrink-0 text-[#fdc433]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                    </svg>
                                    <span>3 hours total</span>
                                </div>
                                <div class="flex items-center gap-[8px]">
                                    <svg class="size-[18px] shrink-0 text-[#fdc433]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h6" />
                                    </svg>
                                    <span>All 4 sections</span>
                                </div>
                                <div class="flex items-center gap-[8px]">
                                    <svg class="size-[18px] shrink-0 text-[#fdc433]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v16h16M8 16v-4m4 4V8m4 8v-6" />
                                    </svg>
                                    <span>Detailed analysis</span>
                                </div>
                            </div>

                            <button
                                type="button"
                                class="mt-2 inline-flex h-[46px] cursor-pointer items-center justify-center rounded-[8px] bg-[#fdc433] px-[22px] font-['Roboto'] text-[14px] font-semibold leading-[20px] text-[#192a3d] shadow-[0px_4px_14px_rgba(0,0,0,0.2)] transition hover:bg-[#e8a702] min-[1440px]:h-[48px] min-[1440px]:px-[24px] min-[1440px]:text-[15px]"
                            >
                                Start January Full Test
                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-[16px] sm:grid-cols-2 lg:col-span-6 min-[1440px]:gap-[20px]">
                            @foreach ([
                                ['title' => 'Listening', 'icon' => 'icon-headphones.svg'],
                                ['title' => 'Reading', 'icon' => 'icon-books.svg'],
                                ['title' => 'Writing', 'icon' => 'icon-writing-hand.svg'],
                                ['title' => 'Speaking', 'icon' => 'icon-speaking-head.svg'],
                            ] as $item)
                                <div class="flex items-center justify-center gap-[16px] rounded-[12px] bg-white px-[24px] py-[20px] shadow-[0px_4px_14px_rgba(0,0,0,0.12)] sm:justify-start min-[1440px]:h-[92px]">
                                    <img
                                        src="{{ asset('images/landing/' . $item['icon']) }}"
                                        alt=""
                                        class="size-[42px] shrink-0 object-contain min-[1440px]:size-[46px]"
                                    >
                                    <span class="text-[18px] font-bold leading-[27px] text-[#192a3d] min-[1440px]:text-[20px]">
                                        {{ $item['title'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- Katalog Paket (Figma: cards 403x670, center 403x703, gap 37px) --}}
            <section id="katalog" class="bg-white py-20 lg:pb-[130px] lg:pt-[80px] min-[1440px]:pb-[153px] min-[1440px]:pt-[85px]">
                <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[56px] min-[1440px]:px-[78px]">
                    <div data-reveal class="reveal mx-auto mb-14 flex max-w-[809px] flex-col items-center gap-[16px] text-center lg:mb-[76px] min-[1440px]:mb-[94px]">
                        <h2 class="text-[26px] font-bold leading-[1.4] text-[#192a3d] sm:text-[28px] min-[1440px]:text-[32px] min-[1440px]:leading-[48px]">
                            Pilih paket <span class="text-[#1d7594]">IELTS</span> Simulation
                        </h2>
                        <p class="text-[15px] font-medium leading-[25px] text-[#353535] sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Bandingkan fitur dan pilih paket untuk latihan mandiri atau simulasi penuh.
                        </p>
                    </div>

                    <div class="mx-auto grid max-w-[1284px] grid-cols-1 items-end justify-items-center gap-8 lg:grid-cols-3 lg:gap-[24px] min-[1440px]:gap-[37px]">
                        {{-- Package 1: Practice Starter Pack (403 x 670) --}}
                        <article data-reveal class="reveal reveal-delay-1 flex h-full w-full max-w-[403px] flex-col overflow-hidden rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:-translate-y-1.5 lg:min-h-[630px] min-[1440px]:min-h-[670px]">
                            <div
                                class="relative shrink-0 min-h-[212px] overflow-hidden rounded-[20px] px-[22px] pb-[24px] pt-[32px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] min-[1440px]:min-h-[232px] min-[1440px]:pt-[35px]"
                                style="background-image: linear-gradient(229.29deg, rgb(38, 122, 135) 13.69%, rgb(59, 171, 187) 78.81%);"
                            >
                                <img
                                    src="{{ asset('images/landing/card-badge-corner.svg') }}"
                                    alt=""
                                    class="pointer-events-none absolute right-[12px] top-[10px] h-[89px] w-[80px]"
                                >

                                <div class="relative z-10 flex flex-col gap-[13px]">
                                    <span class="inline-flex h-[22px] w-fit items-center justify-center rounded-[12px] bg-white/40 px-3 text-[10px] font-bold leading-[18px] text-white">
                                        Mode Practice
                                    </span>
                                    <h3 class="text-[22px] font-bold leading-[33px] text-white min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">Practice Starter Pack</h3>
                                    <img src="{{ asset('images/landing/card-divider.svg') }}" alt="" class="h-px w-full">
                                </div>

                                <div class="relative z-10 mt-[20px] flex items-center gap-[11px] font-bold text-white min-[1440px]:mt-[25px]">
                                    <span class="text-[30px] leading-[44px] sm:text-[34px] sm:leading-[50px] min-[1440px]:text-[38px] min-[1440px]:leading-[57px]">RP 75.000</span>
                                    <span class="text-[18px] leading-[27px] sm:text-[20px] sm:leading-[30px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">/ Paket</span>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col justify-between px-[20px] pb-[36px] pt-[30px] min-[1440px]:pb-[44px] min-[1440px]:pt-[34px]">
                                <ul class="flex flex-col gap-[18px] min-[1440px]:gap-[20px]">
                                    @foreach ([
                                        'Akses Mode Practice (4 Skill)',
                                        'Waktu fleksibel & fitur pause',
                                        'Pilih latihan per bagian soal',
                                        'Pembahasan & kunci jawaban lengkap',
                                        'Masa Aktif 30 Hari',
                                    ] as $feature)
                                        <li class="flex items-center gap-[12px]">
                                            <img src="{{ asset('images/landing/icon-check-task.svg') }}" alt="" class="size-[22px] shrink-0 min-[1440px]:size-[24px]">
                                            <span class="text-[15px] font-medium leading-[21px] text-[#353535] min-[1440px]:text-[16px]">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <a
                                    href="{{ route('student.packages.index') }}"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </a>
                            </div>
                        </article>

                        {{-- Package 2: Complete Mastery Bundle (403 x 703) --}}
                        <article data-reveal class="reveal reveal-delay-2 relative flex h-full w-full max-w-[403px] flex-col rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:-translate-y-1.5 lg:min-h-[660px] min-[1440px]:min-h-[703px]">
                            <div class="absolute -top-[16px] left-1/2 z-20 inline-flex h-[30px] w-[137px] -translate-x-1/2 rotate-[2.74deg] items-center justify-center gap-[10px] rounded-[20px] border border-white bg-[#f37021] shadow-sm">
                                <img src="{{ asset('images/landing/icon-star.svg') }}" alt="" class="size-[16px]">
                                <span class="text-[12px] font-bold leading-[24px] text-white">BEST SELLER</span>
                            </div>

                            <div
                                class="relative shrink-0 min-h-[245px] overflow-hidden rounded-[20px] px-[22px] pb-[24px] pt-[44px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] min-[1440px]:min-h-[265px] min-[1440px]:pt-[50px]"
                                style="background-image: linear-gradient(227.52deg, rgb(0, 105, 169) -32.15%, rgb(111, 85, 196) 97.69%);"
                            >
                                <img
                                    src="{{ asset('images/landing/card-badge-corner.svg') }}"
                                    alt=""
                                    class="pointer-events-none absolute right-[12px] top-[10px] h-[89px] w-[80px]"
                                >

                                <div class="relative z-10 flex flex-col gap-[13px]">
                                    <span class="inline-flex h-[22px] w-fit items-center justify-center rounded-[12px] bg-white/40 px-3 text-[10px] font-bold leading-[18px] text-white">
                                        Practice + Simulation
                                    </span>
                                    <h3 class="text-[22px] font-bold leading-[33px] text-white min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">Complete Mastery Bundle</h3>
                                    <img src="{{ asset('images/landing/card-divider.svg') }}" alt="" class="h-px w-full">
                                </div>

                                <div class="relative z-10 mt-[20px]">
                                    <div class="flex items-center gap-[10px]">
                                        <span class="text-[16px] font-semibold leading-[24px] text-white line-through min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">RP 200.000</span>
                                        <span class="inline-flex h-[26px] w-[103px] items-center justify-center rounded-[20px] bg-[#9ee1af]/30 text-[10px] font-bold leading-[18px] text-[#46ff9d]">
                                            Diskon Bundling
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-[11px] font-bold text-white">
                                        <span class="text-[30px] leading-[44px] sm:text-[34px] sm:leading-[50px] min-[1440px]:text-[38px] min-[1440px]:leading-[57px]">RP 165.000</span>
                                        <span class="text-[18px] leading-[27px] sm:text-[20px] sm:leading-[30px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">/ Paket</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col justify-between px-[20px] pb-[36px] pt-[28px] min-[1440px]:pb-[44px] min-[1440px]:pt-[32px]">
                                <ul class="flex flex-col gap-[18px] min-[1440px]:gap-[20px]">
                                    @foreach ([
                                        'Semua fitur Mode Practice (5x attempt)',
                                        'Semua fitur Mode Simulation (3x attempt)',
                                        'Laporan & Analisis Band Score lengkap',
                                        'Prioritas bantuan kendala via admin',
                                        'Sertifikat hasil simulasi digital',
                                        'Masa Aktif 60 Hari',
                                    ] as $feature)
                                        <li class="flex items-center gap-[12px]">
                                            <img src="{{ asset('images/landing/icon-check-task.svg') }}" alt="" class="size-[22px] shrink-0 min-[1440px]:size-[24px]">
                                            <span class="text-[15px] font-medium leading-[21px] text-[#353535] min-[1440px]:text-[16px]">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <a
                                    href="{{ route('student.packages.index') }}"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </a>
                            </div>
                        </article>

                        {{-- Package 3: Simulation Pro Pack (403 x 670) --}}
                        <article data-reveal class="reveal reveal-delay-3 flex h-full w-full max-w-[403px] flex-col overflow-hidden rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition-transform duration-300 hover:-translate-y-1.5 lg:min-h-[630px] min-[1440px]:min-h-[670px]">
                            <div
                                class="relative shrink-0 min-h-[212px] overflow-hidden rounded-[20px] px-[22px] pb-[24px] pt-[32px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] min-[1440px]:min-h-[232px] min-[1440px]:pt-[35px]"
                                style="background-image: linear-gradient(208.03deg, rgb(232, 167, 2) 15.69%, rgb(237, 192, 79) 75.98%);"
                            >
                                <img
                                    src="{{ asset('images/landing/card-badge-corner.svg') }}"
                                    alt=""
                                    class="pointer-events-none absolute right-[12px] top-[10px] h-[89px] w-[80px]"
                                >

                                <div class="relative z-10 flex flex-col gap-[13px]">
                                    <span class="inline-flex h-[22px] w-fit items-center justify-center rounded-[12px] bg-white/40 px-3 text-[10px] font-bold leading-[18px] text-white">
                                        Mode Simulation
                                    </span>
                                    <h3 class="text-[22px] font-bold leading-[33px] text-white min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">Simulation Pro Pack</h3>
                                    <img src="{{ asset('images/landing/card-divider.svg') }}" alt="" class="h-px w-full">
                                </div>

                                <div class="relative z-10 mt-[20px] flex items-center gap-[11px] font-bold text-white min-[1440px]:mt-[25px]">
                                    <span class="text-[30px] leading-[44px] sm:text-[34px] sm:leading-[50px] min-[1440px]:text-[38px] min-[1440px]:leading-[57px]">RP 125.000</span>
                                    <span class="text-[18px] leading-[27px] sm:text-[20px] sm:leading-[30px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">/ Paket</span>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col justify-between px-[20px] pb-[36px] pt-[30px] min-[1440px]:pb-[44px] min-[1440px]:pt-[34px]">
                                <ul class="flex flex-col gap-[18px] min-[1440px]:gap-[20px]">
                                    @foreach ([
                                        'Akses Full Simulation (4 Skill berurutan)',
                                        'Strict timer 2 jam 40 menit seperti test asli',
                                        'Estimasi prediksi Band Score otomatis',
                                        'Sertifikat hasil simulasi digital',
                                        'Masa Aktif 45 Hari',
                                    ] as $feature)
                                        <li class="flex items-center gap-[12px]">
                                            <img src="{{ asset('images/landing/icon-check-task.svg') }}" alt="" class="size-[22px] shrink-0 min-[1440px]:size-[24px]">
                                            <span class="text-[15px] font-medium leading-[21px] text-[#353535] min-[1440px]:text-[16px]">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <a
                                    href="{{ route('student.packages.index') }}"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Testimonials (What Test Takers Are Saying) --}}
            <section
                id="testimoni"
                class="relative overflow-hidden py-16 lg:py-[88px]"
                style="background-image: linear-gradient(103.60deg, rgba(29, 117, 148, 0.85) 51.88%, rgba(253, 196, 51, 0.85) 103.06%);"
            >
                <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[56px] min-[1440px]:px-[78px]">
                    <div data-reveal class="reveal mx-auto mb-12 text-center lg:mb-[54px]">
                        <h2 class="text-[28px] font-bold leading-[1.4] text-white sm:text-[32px] sm:leading-[48px]">
                            What <span class="text-[#fdc433]">Test Takers</span> Are Saying
                        </h2>
                    </div>

                    @php
                        $testimonials = [
                            [
                                'name' => 'Amira',
                                'role' => 'Student',
                                'initial' => 'A',
                                'quoteColor' => '#f59e0b',
                                'avatarBg' => '#f4b829',
                                'quote' => '"The free IELTS practice tests helped me understand my weak points before the real exam. The feedback feature is so clear — I improved my Writing score from 6.0 to 7.0 in just a month!"',
                            ],
                            [
                                'name' => 'Daniel',
                                'role' => 'IELTS Test Taker',
                                'initial' => 'D',
                                'quoteColor' => '#6f55c4',
                                'avatarBg' => '#6f55c4',
                                'quote' => '"Being able to take 3 tests every month made my preparation so much more structured. I could actually see my improvement — that\'s really motivating!"',
                            ],
                            [
                                'name' => 'Anita',
                                'role' => 'LPDP Scholarship awardee',
                                'initial' => 'A',
                                'quoteColor' => '#2596be',
                                'avatarBg' => '#2596be',
                                'quote' => '"With consistent practice and detailed feedback, I boosted my band score from 6.5 to 8.0. The progress tracker made it easy to stay focused and confident."',
                            ],
                            [
                                'name' => 'Rizky',
                                'role' => 'Master\'s Applicant',
                                'initial' => 'R',
                                'quoteColor' => '#457ace',
                                'avatarBg' => '#457ace',
                                'quote' => '"The simulation timer and sequential sections felt just like the real computer-delivered IELTS test. It really helped me manage my pacing under pressure."',
                            ],
                            [
                                'name' => 'Nadia',
                                'role' => 'Undergraduate Student',
                                'initial' => 'N',
                                'quoteColor' => '#ea750e',
                                'avatarBg' => '#ea750e',
                                'quote' => '"Having both Practice and Simulation modes in one platform saved me so much time. The detailed explanations made every mistake a clear learning step."',
                            ],
                        ];
                    @endphp

                    <div
                        data-reveal
                        data-testimonial-viewport
                        class="reveal reveal-delay-1 overflow-hidden pb-4 pt-2"
                    >
                        <div
                            data-testimonial-track
                            class="flex cursor-grab gap-[20px] transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] select-none will-change-transform active:cursor-grabbing lg:gap-[24px]"
                        >
                            @foreach ($testimonials as $testimonial)
                                <article
                                    data-testimonial-card
                                    class="flex min-h-[280px] w-full shrink-0 flex-col justify-between rounded-[16px] bg-white p-[28px] shadow-[0px_6px_20px_rgba(0,0,0,0.12)] transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-[0px_14px_28px_rgba(0,0,0,0.18)] sm:w-[calc((100%-20px)/2)] lg:w-[calc((100%-48px)/3)] min-[1440px]:min-h-[300px] min-[1440px]:p-[32px]"
                                >
                                    <div class="flex flex-col gap-[16px]">
                                        <svg
                                            class="h-[24px] w-[28px] shrink-0"
                                            viewBox="0 0 28 24"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                            aria-hidden="true"
                                        >
                                            <path
                                                d="M11.6 13.4V23.2H1.8V13.4C1.8 6.4 5.2 2.1 11.1 0.8L12.5 3.9C9.1 4.9 7.3 7.5 7.1 11.2H11.6V13.4ZM26.2 13.4V23.2H16.4V13.4C16.4 6.4 19.8 2.1 25.7 0.8L27.1 3.9C23.7 4.9 21.9 7.5 21.7 11.2H26.2V13.4Z"
                                                fill="{{ $testimonial['quoteColor'] }}"
                                            />
                                        </svg>

                                        <p class="text-[14px] leading-[22px] text-[#353535] min-[1440px]:text-[15px] min-[1440px]:leading-[24px]">
                                            {{ $testimonial['quote'] }}
                                        </p>
                                    </div>

                                    <div class="mt-6 flex items-center gap-[14px]">
                                        <div
                                            class="flex size-[44px] shrink-0 items-center justify-center rounded-full text-[18px] font-bold text-white"
                                            style="background-color: {{ $testimonial['avatarBg'] }};"
                                        >
                                            {{ $testimonial['initial'] }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[15px] font-bold leading-[22px] text-[#192a3d]">
                                                {{ $testimonial['name'] }}
                                            </span>
                                            <span class="text-[13px] leading-[18px] text-[#555555]">
                                                {{ $testimonial['role'] }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    {{-- Carousel Dots --}}
                    <div class="mt-6 flex items-center justify-center gap-[10px]" data-testimonial-dots>
                        @foreach ($testimonials as $index => $testimonial)
                            <button
                                type="button"
                                data-testimonial-dot="{{ $index }}"
                                aria-label="Lihat testimoni {{ $index + 1 }}"
                                class="h-[12px] cursor-pointer rounded-full transition-all duration-300 ease-out {{ $index === 0 ? 'w-[28px] bg-[#b5c2c9]' : 'w-[12px] bg-white hover:bg-white/80' }}"
                            ></button>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Watch Our Free IELTS Class Recording --}}
            <section id="class-recording" class="bg-white pb-6 pt-20 lg:pb-[24px] lg:pt-[96px]">
                <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[72px] xl:px-[90px] min-[1440px]:px-[102px]">
                    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12 min-[1440px]:gap-[64px]">
                        {{-- Video Embed --}}
                        <div data-reveal class="reveal-left lg:col-span-6">
                            <div class="aspect-video w-full overflow-hidden rounded-[12px] bg-black shadow-[0px_8px_24px_rgba(0,0,0,0.12)]">
                                <iframe
                                    class="size-full"
                                    width="560"
                                    height="315"
                                    src="https://www.youtube.com/embed/YkO8pA8ykik?si=Yif0526S3PMS8SB5"
                                    title="YouTube video player"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        </div>

                        {{-- Right Content --}}
                        <div data-reveal class="reveal-right reveal-delay-1 flex max-w-[520px] flex-col items-start gap-[18px] lg:col-span-6 min-[1440px]:gap-[20px]">
                            <h2 class="text-[26px] font-bold leading-[1.35] text-[#192a3d] sm:text-[30px] min-[1440px]:text-[32px] min-[1440px]:leading-[44px]">
                                Watch Our <span class="text-[#1d7594]">Free IELTS</span>
                                <br>
                                <span class="text-[#1d7594]">Class</span> Recording
                            </h2>

                            <p class="text-[15px] font-normal leading-[24px] text-[#353535] sm:text-[16px] min-[1440px]:text-[17px] min-[1440px]:leading-[26px]">
                                Get a preview of our teaching methodology and expert tips. This 45-minute session covers essential IELTS strategies.
                            </p>

                            <div class="flex flex-col gap-[14px]">
                                <h3 class="text-[15px] font-bold leading-[22px] text-[#192a3d] sm:text-[16px]">
                                    What You'll Learn:
                                </h3>

                                <ul class="flex flex-col gap-[12px]">
                                    <li class="flex items-center gap-[12px]">
                                        <img src="{{ asset('images/landing/icon-check-task.svg') }}" alt="" class="size-[22px] shrink-0">
                                        <span class="text-[14px] leading-[22px] text-[#353535] sm:text-[15px]">Essay planning techniques</span>
                                    </li>
                                    <li class="flex items-center gap-[12px]">
                                        <img src="{{ asset('images/landing/icon-check-task.svg') }}" alt="" class="size-[22px] shrink-0">
                                        <span class="text-[14px] leading-[22px] text-[#353535] sm:text-[15px]">Coherence and cohesion strategies</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section id="faq" class="bg-white py-20 lg:pb-[130px] lg:pt-[84px] min-[1440px]:pb-[156px] min-[1440px]:pt-[96px]">
                <div class="mx-auto max-w-[1098px] px-5 sm:px-10 lg:px-0 min-[1440px]:max-w-[1236px]">
                    <div data-reveal class="reveal mx-auto mb-14 flex max-w-[720px] flex-col items-center gap-[14px] text-center lg:mb-[80px] min-[1440px]:mb-[96px] min-[1440px]:max-w-[809px] min-[1440px]:gap-[16px]">
                        <h2 class="text-[26px] font-bold leading-[1.4] text-black sm:text-[28px] min-[1440px]:text-[32px] min-[1440px]:leading-[48px]">
                            Frequently Asked <span class="text-[#1d7594]">Question</span>
                        </h2>
                        <p class="text-[15px] font-medium leading-[24px] text-black sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Temukan jawaban tentang mode tes, sertifikat, dan kebijakan refund.
                        </p>
                    </div>

                    @php
                        $faqs = [
                            [
                                'question' => 'Apa bedanya Practice dan Simulation?',
                                'answer' => 'Practice berfokus pada bagian yang ingin kamu latih. Simulation mencakup Listening, Reading, Writing, dan Speaking dalam satu rangkaian tes.',
                            ],
                            [
                                'question' => 'Bagaimana cara membeli paket dan mendapatkan akun Study First?',
                                'answer' => 'Pilih paket yang kamu inginkan lalu hubungi admin Study First melalui WhatsApp. Admin akan memproses pembayaran, membuatkan akun login, dan memberikan kode voucher unik untuk diredeem di dashboard peserta.',
                            ],
                            [
                                'question' => 'Apakah sertifikat dari simulasi ini merupakan sertifikat IELTS resmi?',
                                'answer' => 'Tidak. Platform ini merupakan simulasi tidak resmi dari Study First (PT Ankara Gala Wisesa). Sertifikat digital yang diterbitkan berfungsi sebagai laporan evaluasi hasil simulasi persiapanmu.',
                            ],
                            [
                                'question' => 'Bagaimana ketentuan refund jika ada kendala pada pesanan?',
                                'answer' => 'Konsultasi maupun pengajuan refund dapat disampaikan langsung kepada admin Study First melalui WhatsApp sebelum kode voucher diredeem dan digunakan pada sesi ujian.',
                            ],
                        ];
                    @endphp

                    <div class="flex flex-col gap-[16px] min-[1440px]:gap-[18px]" data-faq-list>
                        @foreach ($faqs as $index => $faq)
                            @php $isOpen = $index === 0; @endphp
                            <div data-reveal class="reveal reveal-delay-{{ min(4, $index + 1) }} overflow-hidden rounded-[12px]" data-faq-item>
                                <button
                                    type="button"
                                    data-faq-toggle
                                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                                    class="flex min-h-[78px] w-full cursor-pointer items-center justify-between gap-4 bg-[#1d7594] px-6 py-5 text-left text-white transition hover:bg-[#196782] sm:px-[38px] sm:py-[24px] min-[1440px]:min-h-[90px] min-[1440px]:pl-[44px] min-[1440px]:pr-[31px] min-[1440px]:py-[28px]"
                                >
                                    <span class="text-[15px] font-medium leading-[24px] sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                                        {{ $faq['question'] }}
                                    </span>
                                    <img
                                        src="{{ asset('images/landing/icon-chevron-down.svg') }}"
                                        alt=""
                                        data-faq-icon
                                        class="size-[22px] shrink-0 transition-transform duration-200 min-[1440px]:size-[26px] {{ $isOpen ? 'rotate-180' : '' }}"
                                    >
                                </button>
                                <div
                                    data-faq-content
                                    class="{{ $isOpen ? '' : 'hidden' }} bg-[#b0dff0]/40 px-6 py-5 text-[14px] leading-[22px] text-black sm:px-[38px] sm:py-[22px] min-[1440px]:min-h-[90px] min-[1440px]:pl-[44px] min-[1440px]:pr-[46px] min-[1440px]:py-[24px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                                >
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer id="kontak" class="bg-[#1d7594] text-white">
            <div data-reveal class="reveal mx-auto flex max-w-[1440px] flex-col justify-between gap-10 px-5 pb-14 pt-16 sm:px-10 lg:min-h-[320px] lg:flex-row lg:items-start lg:pb-10 lg:pt-[80px] xl:px-[110px] min-[1440px]:min-h-[360px] min-[1440px]:px-[134px] min-[1440px]:pt-[98px]">
                <div class="flex flex-col gap-10 sm:flex-row lg:w-[380px] lg:justify-between min-[1440px]:w-[431px]">
                    <div class="flex flex-col gap-[18px] min-[1440px]:gap-[22px]">
                        <h3 class="text-[18px] font-bold leading-[27px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">IELTS Simulation</h3>
                        <ul class="flex flex-col gap-[8px] text-[14px] leading-[22px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            <li><a href="#beranda" class="transition hover:underline">Beranda</a></li>
                            <li><a href="#perbandingan" class="transition hover:underline">Practice vs Simulation</a></li>
                            <li><a href="#struktur-ujian" class="transition hover:underline">IELTS Test</a></li>
                        </ul>
                    </div>

                    <div class="flex flex-col gap-[18px] min-[1440px]:gap-[22px]">
                        <h3 class="text-[18px] font-bold leading-[27px] min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">Informasi</h3>
                        <ul class="flex flex-col gap-[8px] text-[14px] leading-[22px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]">
                            <li><a href="#katalog" class="transition hover:underline">Katalog</a></li>
                            <li><a href="#kontak" class="transition hover:underline">Kontak</a></li>
                            <li><a href="#faq" class="transition hover:underline">FAQ</a></li>
                        </ul>
                    </div>
                </div>

                @if ($socialLinks)
                <div class="flex flex-col items-start gap-[14px] lg:w-[200px] lg:items-center lg:pt-[36px] min-[1440px]:w-[216px] min-[1440px]:gap-[18px] min-[1440px]:pt-[45px]">
                    <h3 class="text-[18px] font-bold leading-[27px] lg:text-center min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">Connect With Us</h3>
                    <div class="flex items-center gap-[10px] min-[1440px]:gap-[12px]">
                        @foreach ($socialLinks as $platform => $url)
                            <a href="{{ $url }}" class="transition hover:opacity-80" aria-label="{{ ucfirst($platform) }}">
                                <img src="{{ asset('images/landing/social-'.$platform.'.svg') }}" alt="" class="size-[22px] min-[1440px]:size-[26px]">
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex items-center lg:pt-[36px] min-[1440px]:pt-[46px]">
                    @if ($contactUrl)
                        <a
                            href="{{ $contactUrl }}"
                            class="inline-flex cursor-pointer items-center gap-[12px] transition hover:opacity-90 min-[1440px]:gap-[16px]"
                        >
                            <span class="inline-flex h-[44px] w-[170px] items-center justify-center rounded-[50px] bg-white px-4 text-[15px] font-semibold leading-[24px] text-[#192a3d] min-[1440px]:h-[52px] min-[1440px]:w-[205px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                                Butuh bantuan?
                            </span>
                            <img src="{{ asset('images/landing/icon-whatsapp-float.svg') }}" alt="WhatsApp Admin" class="size-[50px] min-[1440px]:size-[62px]">
                        </a>
                    @else
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-[12px] transition hover:opacity-90 min-[1440px]:gap-[16px]"
                        >
                            <span class="inline-flex h-[44px] w-[170px] items-center justify-center rounded-[50px] bg-white px-4 text-[15px] font-semibold leading-[24px] text-[#192a3d] min-[1440px]:h-[52px] min-[1440px]:w-[205px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                                Butuh bantuan?
                            </span>
                            <img src="{{ asset('images/landing/icon-whatsapp-float.svg') }}" alt="WhatsApp Admin" class="size-[50px] min-[1440px]:size-[62px]">
                        </button>
                    @endif
                </div>
            </div>

            <div class="flex min-h-[60px] items-center justify-center border-t border-white px-4 py-[16px] text-center min-[1440px]:min-h-[68px] min-[1440px]:py-[20px]">
                <p class="text-[13px] font-medium leading-[22px] text-white sm:text-[15px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                    PT Ankara Gala Wisesa (Study First) - Nomor Izin Berusaha Kemenkumham: 1110230126914
                </p>
            </div>
        </footer>

        {{-- Modal: Lengkapi Data IELTS Free --}}
        <div
            id="free-test-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="free-test-modal-title"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 ease-out"
        >
            <div
                data-free-modal-panel
                class="relative grid w-full max-w-[960px] translate-y-4 scale-95 grid-cols-1 overflow-hidden rounded-[20px] bg-white opacity-0 shadow-2xl transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] md:grid-cols-12"
            >
                {{-- Left Promo Panel --}}
                <div
                    class="relative flex flex-col justify-between overflow-hidden px-7 pt-8 text-white md:col-span-5 md:px-8 md:pt-10"
                    style="background-image: linear-gradient(135deg, rgba(29, 117, 148, 0.92) 45%, rgba(253, 196, 51, 0.85) 100%);"
                >
                    <div class="relative z-10 flex flex-col gap-3">
                        <h2 id="free-test-modal-title" class="text-[24px] font-bold leading-[32px] sm:text-[28px] sm:leading-[38px]">
                            Lengkapi data dirimu dulu, ya!
                        </h2>
                        <p class="text-[14px] font-normal leading-[21px] text-white/95 sm:text-[15px]">
                            Setelah itu kamu bisa langsung mengerjakan test gratisnya.
                        </p>
                    </div>

                    <div class="relative z-10 mt-6 flex justify-center">
                        <img
                            src="{{ asset('images/landing/hero-student.png') }}"
                            alt="Ilustrasi peserta IELTS"
                            class="h-auto w-full max-w-[260px] object-contain md:max-w-[320px]"
                        >
                    </div>
                </div>

                {{-- Right Form Panel --}}
                <div class="relative flex flex-col justify-center px-6 py-8 sm:px-10 sm:py-10 md:col-span-7">
                    <button
                        type="button"
                        data-close-free-modal
                        aria-label="Tutup modal"
                        class="absolute right-5 top-5 flex size-[36px] cursor-pointer items-center justify-center rounded-full border border-[#9a9a9a] text-[#353535] transition hover:bg-slate-100"
                    >
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <form data-free-test-form class="mt-4 flex flex-col gap-5">
                        <div class="flex flex-col gap-2">
                            <label for="lead_name" class="text-[14px] font-bold text-[#192a3d]">
                                Nama Lengkap
                            </label>
                            <input
                                id="lead_name"
                                name="name"
                                type="text"
                                placeholder="Tuliskan nama lengkap kamu"
                                class="h-[46px] w-full rounded-[8px] border border-[#dadbd5] bg-white px-4 text-[14px] text-[#353535] placeholder:text-[#9a9a9a] focus:border-[#1d7594] focus:outline-none"
                            >
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label for="lead_email" class="text-[14px] font-bold text-[#192a3d]">
                                    Email
                                </label>
                                <input
                                    id="lead_email"
                                    name="email"
                                    type="email"
                                    placeholder="contoh@gmail.com"
                                    class="h-[46px] w-full rounded-[8px] border border-[#dadbd5] bg-white px-4 text-[14px] text-[#353535] placeholder:text-[#9a9a9a] focus:border-[#1d7594] focus:outline-none"
                                >
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="lead_phone" class="text-[14px] font-bold text-[#192a3d]">
                                    No. Telepon
                                </label>
                                <input
                                    id="lead_phone"
                                    name="phone"
                                    type="tel"
                                    placeholder="08xxxxxxxxxxx"
                                    class="h-[46px] w-full rounded-[8px] border border-[#dadbd5] bg-white px-4 text-[14px] text-[#353535] placeholder:text-[#9a9a9a] focus:border-[#1d7594] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label for="lead_education" class="text-[14px] font-bold text-[#192a3d]">
                                    Pendidikan
                                </label>
                                <select
                                    id="lead_education"
                                    name="education"
                                    class="h-[46px] w-full rounded-[8px] border border-[#dadbd5] bg-white px-3 text-[14px] text-[#353535] focus:border-[#1d7594] focus:outline-none"
                                >
                                    <option value="">Pilih pendidikan</option>
                                    <option value="sma">SMA / SMK</option>
                                    <option value="d3">D3</option>
                                    <option value="s1">S1</option>
                                    <option value="s2">S2 / S3</option>
                                    <option value="umum">Umum</option>
                                </select>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="lead_goal" class="text-[14px] font-bold text-[#192a3d]">
                                    Tujuan ikut IELTS
                                </label>
                                <select
                                    id="lead_goal"
                                    name="goal"
                                    class="h-[46px] w-full rounded-[8px] border border-[#dadbd5] bg-white px-3 text-[14px] text-[#353535] focus:border-[#1d7594] focus:outline-none"
                                >
                                    <option value="">Pilih tujuan</option>
                                    <option value="studi">Studi / Beasiswa</option>
                                    <option value="karier">Pekerjaan / Karier</option>
                                    <option value="imigrasi">Imigrasi</option>
                                    <option value="latihan">Evaluasi Kemampuan</option>
                                </select>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="mt-2 inline-flex h-[48px] w-full cursor-pointer items-center justify-center rounded-[8px] bg-[#fdc433] font-['Roboto'] text-[15px] font-bold text-[#192a3d] shadow-[0px_4px_12px_rgba(0,0,0,0.12)] transition hover:bg-[#e8a702]"
                        >
                            Mulai Test
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const revealElements = document.querySelectorAll('[data-reveal]');

                if ('IntersectionObserver' in window && revealElements.length > 0) {
                    const revealObserver = new IntersectionObserver(
                        (entries, observer) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('is-visible');
                                    observer.unobserve(entry.target);
                                }
                            });
                        },
                        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
                    );

                    revealElements.forEach((el) => revealObserver.observe(el));
                } else {
                    revealElements.forEach((el) => el.classList.add('is-visible'));
                }

                const freeModal = document.getElementById('free-test-modal');
                const freeModalPanel = freeModal?.querySelector('[data-free-modal-panel]');
                const openFreeModalButtons = document.querySelectorAll('[data-open-free-modal]');
                const closeFreeModalButtons = document.querySelectorAll('[data-close-free-modal]');
                const freeTestForm = document.querySelector('[data-free-test-form]');

                if (freeModal && freeModalPanel) {
                    let closeTimer = null;

                    const openModal = () => {
                        window.clearTimeout(closeTimer);
                        freeModal.classList.remove('hidden');
                        freeModal.classList.add('flex');
                        document.body.classList.add('overflow-hidden');

                        window.requestAnimationFrame(() => {
                            window.requestAnimationFrame(() => {
                                freeModal.classList.remove('opacity-0');
                                freeModal.classList.add('opacity-100');
                                freeModalPanel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                                freeModalPanel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
                            });
                        });
                    };

                    const closeModal = () => {
                        freeModal.classList.remove('opacity-100');
                        freeModal.classList.add('opacity-0');
                        freeModalPanel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
                        freeModalPanel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

                        window.clearTimeout(closeTimer);
                        closeTimer = window.setTimeout(() => {
                            freeModal.classList.add('hidden');
                            freeModal.classList.remove('flex');
                            document.body.classList.remove('overflow-hidden');
                        }, 300);
                    };

                    openFreeModalButtons.forEach((btn) => {
                        btn.addEventListener('click', openModal);
                    });

                    closeFreeModalButtons.forEach((btn) => {
                        btn.addEventListener('click', closeModal);
                    });

                    freeModal.addEventListener('click', (event) => {
                        if (event.target === freeModal) {
                            closeModal();
                        }
                    });

                    document.addEventListener('keydown', (event) => {
                        if (event.key === 'Escape' && !freeModal.classList.contains('hidden')) {
                            closeModal();
                        }
                    });

                    if (freeTestForm) {
                        freeTestForm.addEventListener('submit', (event) => {
                            event.preventDefault();
                        });
                    }
                }
                const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
                const mobileNav = document.getElementById('mobile-nav');

                if (mobileToggle && mobileNav) {
                    mobileToggle.addEventListener('click', () => {
                        const isHidden = mobileNav.classList.toggle('hidden');
                        mobileToggle.setAttribute('aria-expanded', String(!isHidden));
                    });

                    mobileNav.querySelectorAll('a').forEach((link) => {
                        link.addEventListener('click', () => {
                            mobileNav.classList.add('hidden');
                            mobileToggle.setAttribute('aria-expanded', 'false');
                        });
                    });
                }

                document.querySelectorAll('[data-faq-item]').forEach((item) => {
                    const button = item.querySelector('[data-faq-toggle]');
                    const content = item.querySelector('[data-faq-content]');
                    const icon = item.querySelector('[data-faq-icon]');

                    if (!button || !content || !icon) {
                        return;
                    }

                    button.addEventListener('click', () => {
                        const isExpanded = button.getAttribute('aria-expanded') === 'true';
                        button.setAttribute('aria-expanded', String(!isExpanded));
                        content.classList.toggle('hidden', isExpanded);
                        icon.classList.toggle('rotate-180', !isExpanded);
                    });
                });

                const viewport = document.querySelector('[data-testimonial-viewport]');
                const track = document.querySelector('[data-testimonial-track]');
                const cards = Array.from(document.querySelectorAll('[data-testimonial-card]'));
                const dots = Array.from(document.querySelectorAll('[data-testimonial-dot]'));

                if (viewport && track && cards.length > 0 && dots.length > 0) {
                    let currentIndex = 0;
                    let currentOffset = 0;
                    let autoPlayTimer = null;

                    const getMaxOffset = () => Math.max(0, track.scrollWidth - viewport.clientWidth);

                    const getOffsetForIndex = (idx) => {
                        const card = cards[idx];
                        if (!card) {
                            return 0;
                        }
                        return Math.min(getMaxOffset(), card.offsetLeft);
                    };

                    const setActiveDot = (activeIndex) => {
                        currentIndex = activeIndex;
                        dots.forEach((dot, idx) => {
                            const isActive = idx === activeIndex;
                            dot.classList.toggle('w-[28px]', isActive);
                            dot.classList.toggle('bg-[#b5c2c9]', isActive);
                            dot.classList.toggle('w-[12px]', !isActive);
                            dot.classList.toggle('bg-white', !isActive);
                        });
                    };

                    const applyTransform = (offset, animate = true) => {
                        currentOffset = Math.max(0, Math.min(getMaxOffset(), offset));
                        track.style.transition = animate ? 'transform 700ms cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
                        track.style.transform = `translate3d(-${currentOffset}px, 0, 0)`;
                    };

                    const goToSlide = (idx) => {
                        const maxOffset = getMaxOffset();
                        const targetOffset = getOffsetForIndex(idx);
                        applyTransform(targetOffset, true);
                        setActiveDot(maxOffset <= 0 ? 0 : idx);
                    };

                    const startAutoPlay = () => {
                        window.clearInterval(autoPlayTimer);
                        autoPlayTimer = window.setInterval(() => {
                            const maxOffset = getMaxOffset();
                            if (maxOffset <= 0) {
                                return;
                            }
                            const nextIndex = currentOffset >= maxOffset - 4 ? 0 : (currentIndex + 1) % cards.length;
                            goToSlide(nextIndex);
                        }, 4000);
                    };

                    const stopAutoPlay = () => {
                        window.clearInterval(autoPlayTimer);
                    };

                    dots.forEach((dot, idx) => {
                        dot.addEventListener('click', () => {
                            stopAutoPlay();
                            goToSlide(idx);
                            startAutoPlay();
                        });
                    });

                    viewport.addEventListener('mouseenter', stopAutoPlay);
                    viewport.addEventListener('mouseleave', startAutoPlay);

                    let isDragging = false;
                    let startX = 0;
                    let dragStartOffset = 0;

                    const getNearestIndex = (offset) => {
                        let nearest = 0;
                        let smallestDiff = Infinity;
                        cards.forEach((card, idx) => {
                            const diff = Math.abs(Math.min(getMaxOffset(), card.offsetLeft) - offset);
                            if (diff < smallestDiff) {
                                smallestDiff = diff;
                                nearest = idx;
                            }
                        });
                        return nearest;
                    };

                    const onDragStart = (clientX) => {
                        stopAutoPlay();
                        isDragging = true;
                        startX = clientX;
                        dragStartOffset = currentOffset;
                        track.style.transition = 'none';
                    };

                    const onDragMove = (clientX) => {
                        if (!isDragging) {
                            return;
                        }
                        const delta = startX - clientX;
                        applyTransform(dragStartOffset + delta, false);
                    };

                    const onDragEnd = () => {
                        if (!isDragging) {
                            return;
                        }
                        isDragging = false;
                        const nearest = getNearestIndex(currentOffset);
                        goToSlide(nearest);
                        startAutoPlay();
                    };

                    track.addEventListener('mousedown', (event) => {
                        event.preventDefault();
                        onDragStart(event.clientX);
                    });

                    window.addEventListener('mousemove', (event) => {
                        onDragMove(event.clientX);
                    });

                    window.addEventListener('mouseup', onDragEnd);

                    track.addEventListener('touchstart', (event) => {
                        if (event.touches[0]) {
                            onDragStart(event.touches[0].clientX);
                        }
                    }, { passive: true });

                    track.addEventListener('touchmove', (event) => {
                        if (event.touches[0]) {
                            onDragMove(event.touches[0].clientX);
                        }
                    }, { passive: true });

                    track.addEventListener('touchend', onDragEnd, { passive: true });

                    window.addEventListener('resize', () => {
                        applyTransform(getOffsetForIndex(currentIndex), false);
                    });

                    startAutoPlay();
                }
            });
        </script>
    </body>
</html>
