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

                    <button
                        type="button"
                        class="inline-flex h-[40px] w-[84px] cursor-pointer items-center justify-center rounded-[8px] border border-[#dadbd5] bg-[#1d7594] px-[14px] py-[8px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[96px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                    >
                        Login
                    </button>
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
                    <button
                        type="button"
                        class="mt-2 inline-flex cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-4 py-2.5 font-['Roboto'] text-[15px] font-semibold text-white"
                    >
                        Login
                    </button>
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
                <div class="relative mx-auto h-full max-w-[1440px] px-5 pt-10 pb-28 sm:px-10 lg:px-[72px] lg:pt-[64px] lg:pb-0 xl:px-[88px] min-[1440px]:px-[102px] min-[1440px]:pt-[81px]">
                    {{-- Left Content (Figma: w 625px, gap 22px) --}}
                    <div class="relative z-30 flex max-w-[500px] flex-col gap-[18px] xl:max-w-[545px] xl:gap-[20px] min-[1440px]:max-w-[625px] min-[1440px]:gap-[22px]">
                        <h1 class="text-[32px] font-bold leading-[1.35] text-white sm:text-[36px] lg:text-[36px] lg:leading-[52px] xl:text-[40px] xl:leading-[58px] min-[1440px]:text-[46px] min-[1440px]:leading-[69px]">
                            Persiapan <span class="text-[#fdc433]">IELTS</span>, dari latihan hingga simulasi.
                        </h1>

                        <p class="max-w-[480px] text-[15px] font-medium leading-[24px] text-white sm:text-[16px] min-[1440px]:max-w-[535px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Latih kemampuan per bagian dengan Practice atau coba alur tes lengkap dengan Simulation.
                        </p>

                        <div class="flex flex-wrap items-center gap-[12px]">
                            <button
                                type="button"
                                class="inline-flex h-[44px] w-[166px] cursor-pointer items-center justify-center rounded-[8px] bg-[#fdc433] px-[14px] py-[10px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#e8a702] min-[1440px]:h-[48px] min-[1440px]:w-[180px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                            >
                                Pilih Paket Simulasi
                            </button>
                            <button
                                type="button"
                                class="inline-flex h-[46px] w-[140px] cursor-pointer items-center justify-center rounded-[8px] border-2 border-[#1d7594] bg-white px-[14px] py-[10px] font-['Roboto'] text-[14px] font-semibold leading-[22px] tracking-[0.15px] text-[#1d7594] shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-slate-50 min-[1440px]:h-[52px] min-[1440px]:w-[151px] min-[1440px]:px-[17px] min-[1440px]:py-[12px] min-[1440px]:text-[16px] min-[1440px]:leading-[24px]"
                            >
                                Hubungi Admin
                            </button>
                        </div>
                    </div>

                    {{-- Right Illustration (Figma: left calc(50%+7px), top 11-81 = -70px, size 698px) --}}
                    <div class="relative z-10 mt-6 flex justify-center lg:pointer-events-none lg:absolute lg:right-4 lg:top-[-35px] lg:mt-0 lg:block lg:size-[530px] xl:right-6 xl:top-[-45px] xl:size-[570px] min-[1440px]:left-[calc(50%+7px)] min-[1440px]:right-auto min-[1440px]:top-[-70px] min-[1440px]:size-[698px]">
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
                        <div class="flex w-full max-w-[470px] shrink-0 flex-col items-start gap-[36px] lg:w-[410px] lg:gap-[48px] lg:pt-[32px] xl:w-[435px] min-[1440px]:w-[470px] min-[1440px]:gap-[60px] min-[1440px]:pt-[41px]">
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
                            <div class="flex w-full max-w-[343px] flex-col overflow-hidden rounded-[12px] bg-white shadow-[0px_1px_10px_rgba(0,0,0,0.25)] lg:min-h-[365px] min-[1440px]:min-h-[385px]">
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
                            <div class="relative flex w-full max-w-[343px] flex-col rounded-[12px] bg-white shadow-[0px_1px_10px_rgba(0,0,0,0.25)] lg:min-h-[365px] min-[1440px]:min-h-[385px]">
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

            {{-- Struktur Ujian IELTS --}}
            <section
                id="struktur-ujian"
                class="relative overflow-hidden py-20 lg:min-h-[730px] lg:py-[87px]"
                style="background-image: linear-gradient(103.60deg, rgba(29, 117, 148, 0.8) 51.88%, rgba(253, 196, 51, 0.8) 103.06%);"
            >
                <div class="relative mx-auto max-w-[1440px] px-5 sm:px-10 xl:px-[87px]">
                    <img
                        src="{{ asset('images/landing/paper-plane-right.svg') }}"
                        alt=""
                        class="pointer-events-none absolute right-[185px] top-[5px] hidden h-[63px] w-[91px] rotate-[26.5deg] lg:block"
                    >

                    <div class="mx-auto mb-14 flex max-w-[678px] flex-col items-center gap-[16px] text-center text-white lg:mb-[91px]">
                        <h2 class="text-[28px] font-bold leading-[1.4] sm:text-[32px] sm:leading-[48px]">
                            Struktur Ujian IELTS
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
                                'badgeBg' => 'bg-[#6f55c4]/20 border-[#6f55c4] text-[#6f55c4]',
                                'timeIcon' => 'icon-time-listening.svg',
                                'taskIcon' => 'icon-task-listening.svg',
                                'duration' => '30 Menit',
                                'questions' => '40 Soal',
                                'description' => '4 rekaman audio percakapan & monolog dengan berbagai aksen.',
                                'footer' => 'Fokus Pemahaman Audio',
                                'dotIcon' => 'dot-listening.svg',
                                'heroIcon' => 'icon-headphones.svg',
                                'heroIconClass' => 'right-5 top-4 size-[56px] xl:size-[64px]',
                            ],
                            [
                                'title' => 'Reading',
                                'color' => 'text-[#e8a702]',
                                'badgeBg' => 'bg-[#feebbb] border-[#e8a702] text-[#e8a702]',
                                'timeIcon' => 'icon-time-reading.svg',
                                'taskIcon' => 'icon-task-reading.svg',
                                'duration' => '30 Menit',
                                'questions' => '40 Soal',
                                'description' => '3 bacaan panjang akademik dengan variasi tipe soal',
                                'footer' => 'Analisis Teks & Detail',
                                'dotIcon' => 'dot-reading.svg',
                                'heroIcon' => 'icon-books.svg',
                                'heroIconClass' => 'right-5 top-5 size-[60px] xl:size-[68px]',
                            ],
                            [
                                'title' => 'Writing',
                                'color' => 'text-[#457ace]',
                                'badgeBg' => 'bg-[#457ace]/20 border-[#457ace] text-[#457ace]',
                                'timeIcon' => 'icon-time-writing.svg',
                                'taskIcon' => 'icon-task-writing.svg',
                                'duration' => '30 Menit',
                                'questions' => '40 Soal',
                                'description' => 'Task 1 (deskripsi grafik/data atau surat) & Task 2 (esai argumentatis)',
                                'footer' => 'Struktur & Tata Bahasa',
                                'dotIcon' => 'dot-writing.svg',
                                'heroIcon' => 'icon-writing-hand.svg',
                                'heroIconClass' => 'right-5 top-4 size-[60px] xl:size-[68px]',
                            ],
                            [
                                'title' => 'Speaking',
                                'color' => 'text-[#ea750e]',
                                'badgeBg' => 'bg-[#ee8f3b]/20 border-[#ee8f3b] text-[#ee8f3b]',
                                'timeIcon' => 'icon-time-speaking.svg',
                                'taskIcon' => 'icon-task-speaking.svg',
                                'duration' => '30 Menit',
                                'questions' => '40 Soal',
                                'description' => 'Sesi wawancara terstruktur untuk mengukur kelancaran & kosakata',
                                'footer' => 'Kelancaran & Pelafalan',
                                'dotIcon' => 'dot-speaking.svg',
                                'heroIcon' => 'icon-speaking-head.svg',
                                'heroIconClass' => 'right-5 top-4 size-[56px] xl:size-[63px]',
                            ],
                        ];
                    @endphp

                    <div class="mx-auto grid max-w-[1266px] grid-cols-1 justify-items-center gap-[18px] sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($sections as $section)
                            <article class="relative flex min-h-[312px] w-full max-w-[303px] flex-col justify-between rounded-[8px] bg-white pb-[20px] pl-[25px] pr-[20px] pt-[10px] drop-shadow-[0px_1px_5px_rgba(0,0,0,0.25)]">
                                <img
                                    src="{{ asset('images/landing/' . $section['heroIcon']) }}"
                                    alt=""
                                    class="pointer-events-none absolute {{ $section['heroIconClass'] }}"
                                >

                                <div class="flex flex-col gap-[25px] border-b border-[#9a9a9a] py-[30px]">
                                    <h3 class="text-[26px] font-bold leading-[39px] {{ $section['color'] }}">
                                        {{ $section['title'] }}
                                    </h3>

                                    <div class="flex flex-col gap-[18px]">
                                        <div class="flex flex-wrap items-center gap-[5px]">
                                            <span class="inline-flex h-[26px] w-[95px] items-center justify-center gap-[6px] rounded-[8px] border {{ $section['badgeBg'] }} text-[10px] font-bold leading-[18px]">
                                                <img src="{{ asset('images/landing/' . $section['timeIcon']) }}" alt="" class="size-[16px]">
                                                {{ $section['duration'] }}
                                            </span>
                                            <span class="inline-flex h-[26px] w-[95px] items-center justify-center gap-[6px] rounded-[8px] border {{ $section['badgeBg'] }} text-[10px] font-bold leading-[18px]">
                                                <img src="{{ asset('images/landing/' . $section['taskIcon']) }}" alt="" class="size-[16px]">
                                                {{ $section['questions'] }}
                                            </span>
                                        </div>

                                        <p class="text-[14px] leading-[21px] text-[#353535]">
                                            {{ $section['description'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-[14px] font-semibold leading-[24px] {{ $section['color'] }}">
                                        {{ $section['footer'] }}
                                    </span>
                                    <img src="{{ asset('images/landing/' . $section['dotIcon']) }}" alt="" class="size-[12px]">
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Katalog Paket (Figma: cards 403x670, center 403x703, gap 37px) --}}
            <section id="katalog" class="bg-white py-20 lg:pb-[130px] lg:pt-[80px] min-[1440px]:pb-[153px] min-[1440px]:pt-[85px]">
                <div class="mx-auto max-w-[1440px] px-5 sm:px-10 lg:px-[56px] min-[1440px]:px-[78px]">
                    <div class="mx-auto mb-14 flex max-w-[809px] flex-col items-center gap-[16px] text-center lg:mb-[76px] min-[1440px]:mb-[94px]">
                        <h2 class="text-[26px] font-bold leading-[1.4] text-[#192a3d] sm:text-[28px] min-[1440px]:text-[32px] min-[1440px]:leading-[48px]">
                            Pilih paket <span class="text-[#1d7594]">IELTS</span> Simulation
                        </h2>
                        <p class="text-[15px] font-medium leading-[25px] text-[#353535] sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Bandingkan fitur dan pilih paket untuk latihan mandiri atau simulasi penuh.
                        </p>
                    </div>

                    <div class="mx-auto grid max-w-[1284px] grid-cols-1 items-end justify-items-center gap-8 lg:grid-cols-3 lg:gap-[24px] min-[1440px]:gap-[37px]">
                        {{-- Package 1: Practice Starter Pack (403 x 670) --}}
                        <article class="flex h-full w-full max-w-[403px] flex-col overflow-hidden rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] lg:min-h-[630px] min-[1440px]:min-h-[670px]">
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

                                <button
                                    type="button"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </button>
                            </div>
                        </article>

                        {{-- Package 2: Complete Mastery Bundle (403 x 703) --}}
                        <article class="relative flex h-full w-full max-w-[403px] flex-col rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] lg:min-h-[660px] min-[1440px]:min-h-[703px]">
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

                                <button
                                    type="button"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </button>
                            </div>
                        </article>

                        {{-- Package 3: Simulation Pro Pack (403 x 670) --}}
                        <article class="flex h-full w-full max-w-[403px] flex-col overflow-hidden rounded-[20px] border border-[#cdcdcd] bg-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] lg:min-h-[630px] min-[1440px]:min-h-[670px]">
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

                                <button
                                    type="button"
                                    class="mx-auto mt-8 inline-flex h-[46px] w-[240px] cursor-pointer items-center justify-center rounded-[8px] bg-[#1d7594] px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-white shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-[#17607a] min-[1440px]:h-[48px] min-[1440px]:w-[259px] min-[1440px]:text-[16px]"
                                >
                                    Beli Paket
                                </button>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- CTA Banner (#StudyFirstAjaDulu, Figma: h 445px) --}}
            <section
                id="kontak"
                class="relative overflow-hidden lg:h-[395px] min-[1440px]:h-[445px]"
                style="background-image: linear-gradient(111.65deg, rgba(29, 117, 148, 0.8) 51.88%, rgba(253, 196, 51, 0.8) 103.06%);"
            >
                <div class="relative mx-auto flex h-full max-w-[1440px] flex-col items-start justify-between gap-8 px-5 pt-14 sm:px-10 lg:flex-row lg:items-center lg:px-[72px] lg:pt-0 xl:px-[90px] min-[1440px]:px-[102px]">
                    <div class="relative z-10 flex max-w-[620px] flex-col items-start gap-[18px] pb-6 lg:pb-0 min-[1440px]:max-w-[702px] min-[1440px]:gap-[22px]">
                        <p class="text-[26px] font-bold leading-[1.4] text-white sm:text-[28px] min-[1440px]:text-[32px] min-[1440px]:leading-[48px]">
                            #StudyFirstAjaDulu
                        </p>
                        <h2 class="text-[21px] font-bold leading-[1.4] text-white sm:text-[23px] min-[1440px]:text-[26px] min-[1440px]:leading-[39px]">
                            Mulai Langkah Sukses Kamu Bersama Kami
                        </h2>
                        <p class="text-[15px] font-medium leading-[24px] text-white sm:text-[16px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Konsultasikan Kebutuhanmu Sekarang Juga!
                        </p>
                        <button
                            type="button"
                            class="inline-flex h-[46px] w-[184px] cursor-pointer items-center justify-center rounded-[8px] border-2 border-[#1d7594] bg-white px-[17px] py-[12px] font-['Roboto'] text-[15px] font-semibold leading-[24px] tracking-[0.15px] text-[#1d7594] shadow-[0px_1px_20px_0px_rgba(0,0,0,0.25)] transition hover:bg-slate-50 min-[1440px]:h-[52px] min-[1440px]:w-[207px] min-[1440px]:text-[16px]"
                        >
                            Hubungi Admin
                        </button>
                    </div>

                    <div class="flex w-full justify-center self-end lg:pointer-events-none lg:absolute lg:bottom-0 lg:right-0 lg:block lg:h-[380px] lg:w-[602px] xl:h-[390px] xl:w-[618px] min-[1440px]:h-[432px] min-[1440px]:w-[685px]">
                        <img
                            src="{{ asset('images/landing/cta-student.png') }}"
                            alt="Tim Study First"
                            class="h-auto w-full max-w-[500px] object-contain lg:size-full lg:max-w-none"
                        >
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section id="faq" class="bg-white py-20 lg:pb-[130px] lg:pt-[84px] min-[1440px]:pb-[156px] min-[1440px]:pt-[96px]">
                <div class="mx-auto max-w-[1098px] px-5 sm:px-10 lg:px-0 min-[1440px]:max-w-[1236px]">
                    <div class="mx-auto mb-14 flex max-w-[720px] flex-col items-center gap-[14px] text-center lg:mb-[80px] min-[1440px]:mb-[96px] min-[1440px]:max-w-[809px] min-[1440px]:gap-[16px]">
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
                                'question' => 'Bagaimana cara mendapatkan akun dan kode voucher?',
                                'answer' => 'Setelah memilih paket dan menghubungi admin melalui WhatsApp, admin akan membuatkan akun peserta beserta kode voucher unik yang dapat langsung kamu redeem di dashboard.',
                            ],
                            [
                                'question' => 'Apakah sertifikat simulasi bisa digunakan untuk keperluan resmi?',
                                'answer' => 'Sertifikat yang diterbitkan merupakan laporan hasil simulasi digital resmi dari Study First sebagai evaluasi persiapan, bukan sertifikat resmi IELTS British Council/IDP.',
                            ],
                            [
                                'question' => 'Bagaimana kebijakan refund jika terjadi kendala?',
                                'answer' => 'Pembeli dapat mengajukan konsultasi atau klaim kendala teknis melalui admin WhatsApp sebelum kode voucher diredeem dan digunakan pada sesi ujian.',
                            ],
                        ];
                    @endphp

                    <div class="flex flex-col gap-[16px] min-[1440px]:gap-[18px]" data-faq-list>
                        @foreach ($faqs as $index => $faq)
                            @php $isOpen = $index === 0; @endphp
                            <div class="overflow-hidden rounded-[12px]" data-faq-item>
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
        <footer class="bg-[#1d7594] text-white">
            <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-10 px-5 pb-14 pt-16 sm:px-10 lg:min-h-[320px] lg:flex-row lg:items-start lg:pb-10 lg:pt-[80px] xl:px-[110px] min-[1440px]:min-h-[360px] min-[1440px]:px-[134px] min-[1440px]:pt-[98px]">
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

                <div class="flex flex-col items-start gap-[14px] lg:w-[200px] lg:items-center lg:pt-[36px] min-[1440px]:w-[216px] min-[1440px]:gap-[18px] min-[1440px]:pt-[45px]">
                    <h3 class="text-[18px] font-bold leading-[27px] lg:text-center min-[1440px]:text-[22px] min-[1440px]:leading-[33px]">Connect With Us</h3>
                    <div class="flex items-center gap-[10px] min-[1440px]:gap-[12px]">
                        <button type="button" aria-label="Instagram" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-instagram.svg') }}" alt="Instagram" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                        <button type="button" aria-label="WhatsApp" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-whatsapp.svg') }}" alt="WhatsApp" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                        <button type="button" aria-label="TikTok" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-tiktok.svg') }}" alt="TikTok" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                        <button type="button" aria-label="YouTube" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-youtube.svg') }}" alt="YouTube" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                        <button type="button" aria-label="LinkedIn" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-linkedin.svg') }}" alt="LinkedIn" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                        <button type="button" aria-label="Facebook" class="cursor-pointer transition hover:opacity-80">
                            <img src="{{ asset('images/landing/social-facebook.svg') }}" alt="Facebook" class="size-[22px] min-[1440px]:size-[26px]">
                        </button>
                    </div>
                </div>

                <div class="flex items-center lg:pt-[36px] min-[1440px]:pt-[46px]">
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center gap-[12px] transition hover:opacity-90 min-[1440px]:gap-[16px]"
                    >
                        <span class="inline-flex h-[44px] w-[170px] items-center justify-center rounded-[50px] bg-white px-4 text-[15px] font-semibold leading-[24px] text-[#192a3d] min-[1440px]:h-[52px] min-[1440px]:w-[205px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                            Butuh bantuan?
                        </span>
                        <img src="{{ asset('images/landing/icon-whatsapp-float.svg') }}" alt="WhatsApp Admin" class="size-[50px] min-[1440px]:size-[62px]">
                    </button>
                </div>
            </div>

            <div class="flex min-h-[60px] items-center justify-center border-t border-white px-4 py-[16px] text-center min-[1440px]:min-h-[68px] min-[1440px]:py-[20px]">
                <p class="text-[13px] font-medium leading-[22px] text-white sm:text-[15px] min-[1440px]:text-[18px] min-[1440px]:leading-[27px]">
                    PT Ankara Gala Wisesa (Study First) - Nomor Izin Berusaha Kemenkumham: 1110230126914
                </p>
            </div>
        </footer>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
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
            });
        </script>
    </body>
</html>
