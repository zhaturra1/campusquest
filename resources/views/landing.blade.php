<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>CampusQuest | Portofolio &amp; Gamifikasi Prestasi Mahasiswa Telkom University</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/dc0614010b.js" crossorigin="anonymous"></script>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #FBFBFA;
            color: #111827;
            font-family: 'Inter', system-ui, sans-serif;
        }
        .font-display-editorial {
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
        }

        /* YMHC-inspired kinetic micro-interactions (pure CSS, GPU-composited) */
        :root {
            --cq-ease-emphasis: cubic-bezier(0.22, 1, 0.36, 1);
            --cq-ease-soft: cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* 1. Smart Floating Header auto-hide on scroll down */
        .cq-header-bar {
            transition: transform 400ms var(--cq-ease-soft);
            will-change: transform;
        }
        .cq-header-bar.is-hidden {
            transform: translateY(-160%);
        }

        /* 2. Nav link geometric shape pop-up from below */
        .cq-nav-link {
            position: relative;
        }
        .cq-nav-shape {
            position: absolute;
            left: 50%;
            bottom: 3px;
            opacity: 0;
            transform: translate(-50%, 14px) scale(0.6);
            transition: transform 460ms var(--cq-ease-emphasis), opacity 300ms ease;
            pointer-events: none;
        }
        .cq-nav-link:hover .cq-nav-shape,
        .cq-nav-link:focus-visible .cq-nav-shape {
            opacity: 1;
            transform: translate(-50%, 0) scale(1);
        }

        /* 3. Header Outline Pill CTA: sliding arrow badge reveal */
        .cq-btn-slide-badge {
            position: relative;
            overflow: hidden;
            padding-left: 22px;
            padding-right: 22px;
            transition: padding 480ms var(--cq-ease-emphasis),
                        background-color 240ms ease,
                        border-color 240ms ease,
                        color 240ms ease,
                        transform 200ms var(--cq-ease-emphasis);
        }
        .cq-btn-slide-badge .cq-slide-orb {
            position: absolute;
            left: 5px;
            top: 50%;
            width: 32px;
            height: 32px;
            border-radius: 9999px;
            background-color: #CBF36A;
            color: #000B7F;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transform: translate3d(-44px, -50%, 0) rotate(-40deg) scale(0.8);
            opacity: 0;
            transition: transform 520ms var(--cq-ease-emphasis), opacity 260ms ease;
            pointer-events: none;
        }
        .cq-btn-slide-badge:hover,
        .cq-btn-slide-badge:focus-visible {
            padding-left: 44px;
            padding-right: 18px;
            background-color: #000B7F;
            border-color: #000B7F;
            color: #FFFFFF;
        }
        .cq-btn-slide-badge:hover .cq-slide-orb,
        .cq-btn-slide-badge:focus-visible .cq-slide-orb {
            transform: translate3d(0, -50%, 0) rotate(0deg) scale(1);
            opacity: 1;
        }
        .cq-btn-slide-badge:active {
            transform: scale(0.97);
        }

        /* 4. Tilted dual-line kinetic label roll (YMHC Get in touch / Subscribe feel) */
        .cq-roll-wrap {
            position: relative;
            display: inline-block;
            overflow: hidden;
            height: 1.35em;
            line-height: 1.35em;
            vertical-align: middle;
        }
        .cq-roll-line {
            display: block;
            transition: transform 420ms var(--cq-ease-emphasis);
            will-change: transform;
        }
        .cq-roll-line--top {
            transform: translateY(0) rotate(0deg);
        }
        .cq-roll-line--bottom {
            position: absolute;
            left: 0;
            top: 100%;
            width: 100%;
            transform: translateY(0) rotate(4.5deg);
            transform-origin: left center;
        }
        .group:hover .cq-roll-line--top,
        .group:focus-visible .cq-roll-line--top {
            transform: translateY(-108%) rotate(-4.5deg);
        }
        .group:hover .cq-roll-line--bottom,
        .group:focus-visible .cq-roll-line--bottom {
            transform: translateY(-100%) rotate(0deg);
        }

        /* Primary CTA: kinetic sheen sweep + lift + press */
        .cq-btn-primary {
            position: relative;
            overflow: hidden;
            transition: transform 240ms var(--cq-ease-emphasis),
                        box-shadow 240ms var(--cq-ease-emphasis),
                        background-color 180ms ease;
        }
        .cq-btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.45) 50%, transparent 75%);
            transform: translateX(-130%);
            transition: transform 620ms var(--cq-ease-emphasis);
            pointer-events: none;
        }
        .cq-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -8px rgba(203, 243, 106, 0.48);
        }
        .cq-btn-primary:hover::after {
            transform: translateX(130%);
        }
        .cq-btn-primary:active {
            transform: translateY(0) scale(0.97);
        }

        .cq-btn-lift {
            transition: transform 220ms var(--cq-ease-emphasis),
                        box-shadow 220ms var(--cq-ease-emphasis),
                        background-color 180ms ease,
                        border-color 180ms ease,
                        color 180ms ease;
        }
        .cq-btn-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -10px rgba(0, 11, 127, 0.28);
        }
        .cq-btn-lift:active {
            transform: translateY(0) scale(0.97);
        }

        .cq-card-lift {
            transition: transform 260ms var(--cq-ease-emphasis),
                        box-shadow 260ms var(--cq-ease-emphasis),
                        border-color 200ms ease;
        }
        .cq-card-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px -18px rgba(0, 11, 127, 0.22);
        }

        .cq-hero-scrim {
            background: linear-gradient(96deg, rgba(0, 11, 127, 0.94) 0%, rgba(0, 11, 127, 0.80) 42%, rgba(0, 11, 127, 0.26) 72%, rgba(0, 11, 127, 0.12) 100%);
        }
        @media (max-width: 1023px) {
            .cq-hero-scrim {
                background: linear-gradient(180deg, rgba(0, 11, 127, 0.86) 0%, rgba(0, 11, 127, 0.72) 55%, rgba(0, 11, 127, 0.92) 100%);
            }
        }

        @keyframes cqHeroDrift {
            0% { transform: scale(1.02) translate3d(0, 0, 0); }
            50% { transform: scale(1.06) translate3d(-1%, -0.5%, 0); }
            100% { transform: scale(1.02) translate3d(0, 0, 0); }
        }
        .cq-hero-photo {
            animation: cqHeroDrift 22s ease-in-out infinite;
            will-change: transform;
        }

        .cq-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 520ms var(--cq-ease-emphasis),
                        transform 520ms var(--cq-ease-emphasis);
        }
        .cq-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .cq-hero-photo { animation: none; }
            .cq-reveal { opacity: 1; transform: none; transition: none; }
            .cq-header-bar, .cq-nav-shape, .cq-btn-slide-badge, .cq-btn-slide-badge .cq-slide-orb,
            .cq-roll-line, .cq-btn-primary, .cq-btn-primary::after, .cq-btn-lift, .cq-card-lift {
                transition: none;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#FBFBFA] text-[#111827] antialiased selection:bg-[#CBF36A] selection:text-[#000B7F]">
    <header id="landingHeader" class="cq-header-bar sticky top-0 z-40 pt-4 sm:pt-6 px-4 sm:px-6 pointer-events-none">
        <div class="max-w-[1360px] mx-auto flex flex-col items-center">
            <nav aria-label="Navigasi Utama" class="pointer-events-auto w-full lg:w-fit bg-[#FBFBFA]/95 backdrop-blur-md border border-[#C2CDFF] rounded-tl-[4px] rounded-tr-[32px] rounded-br-[32px] rounded-bl-[32px] px-4 sm:px-8 py-3 flex items-center justify-between gap-2 lg:gap-14">
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 min-h-[44px]">
                        <div class="w-9 h-9 rounded-full bg-[#0096FF] flex items-center justify-center shrink-0" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 4L4 10L16 16L28 10L16 4Z" fill="#000B7F"/>
                                <path d="M8 13.5V21C8 24 11.58 26.5 16 26.5C20.42 26.5 24 24 24 21V13.5L16 17.5L8 13.5Z" fill="#FFFFFF"/>
                            </svg>
                        </div>
                        <span class="font-display-editorial font-semibold text-[16px] text-[#000B7F] tracking-tight">CampusQuest</span>
                    </a>
                    <span class="hidden sm:inline-block h-6 w-px bg-[#D1D5DB]" aria-hidden="true"></span>
                    <span class="hidden sm:inline-block text-[12px] font-medium text-[#334155]">Telkom University</span>
                </div>

                <div class="hidden lg:flex items-center gap-7 text-[14px] font-medium text-[#111827]">
                    <a href="#fakta-kampus" class="cq-nav-link min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">
                        <span>Ringkasan</span>
                        <span class="cq-nav-shape w-2 h-2 rounded-full bg-[#0096FF]" aria-hidden="true"></span>
                    </a>
                    <a href="#misi-terbuka" class="cq-nav-link min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">
                        <span>Misi</span>
                        <span class="cq-nav-shape w-2.5 h-2.5 rotate-45 rounded-[2px] bg-[#A6D13E]" aria-hidden="true"></span>
                    </a>
                    <a href="#modul-kelompok" class="cq-nav-link min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">
                        <span>Modul</span>
                        <span class="cq-nav-shape w-3.5 h-1.5 rounded-full bg-[#000B7F]" aria-hidden="true"></span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="cq-nav-link min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">
                        <span>Dashboard</span>
                        <span class="cq-nav-shape w-2 h-2 rounded-full bg-[#0047BB]" aria-hidden="true"></span>
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="cq-btn-slide-badge py-2.5 min-h-[44px] rounded-[50px] border-[1.5px] border-[#0077E6] text-[#000B7F] font-semibold text-[13px] whitespace-nowrap inline-flex items-center justify-center">
                        <span class="cq-slide-orb" aria-hidden="true">
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                        <span>Masuk SSO</span>
                    </a>
                    <button type="button" id="landingMenuBtn" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="landingMobileDrawer" onclick="toggleLandingMenu()" class="lg:hidden w-11 h-11 min-w-[44px] min-h-[44px] rounded-full border border-[#C2CDFF] bg-white text-[#000B7F] inline-flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                </div>
            </nav>

            <div id="landingMobileDrawer" class="pointer-events-auto hidden lg:hidden w-full mt-2 bg-white border border-[#C2CDFF] rounded-[24px] p-4 flex-col gap-1">
                <a href="#fakta-kampus" onclick="closeLandingMenu()" class="px-4 py-2.5 min-h-[44px] rounded-xl text-[14px] font-medium text-[#000B7F] hover:bg-[#EEF5FF] flex items-center">Ringkasan</a>
                <a href="#misi-terbuka" onclick="closeLandingMenu()" class="px-4 py-2.5 min-h-[44px] rounded-xl text-[14px] font-medium text-[#000B7F] hover:bg-[#EEF5FF] flex items-center">Misi</a>
                <a href="#modul-kelompok" onclick="closeLandingMenu()" class="px-4 py-2.5 min-h-[44px] rounded-xl text-[14px] font-medium text-[#000B7F] hover:bg-[#EEF5FF] flex items-center">Modul</a>
                <a href="{{ route('dashboard') }}" onclick="closeLandingMenu()" class="px-4 py-2.5 min-h-[44px] rounded-xl text-[14px] font-medium text-[#000B7F] hover:bg-[#EEF5FF] flex items-center">Dashboard</a>
            </div>
        </div>
    </header>

    <main class="max-w-[1360px] mx-auto px-4 sm:px-6 flex flex-col gap-6 sm:gap-8">
        <section class="relative mt-2 rounded-[36px] overflow-hidden bg-[#000B7F] min-h-[520px] sm:min-h-[580px] lg:min-h-[610px] flex items-center">
            <img
                src="{{ asset('images/landing/hero-campus-quest.jpg') }}"
                alt="Mahasiswa Telkom University berkolaborasi membawa laptop di area kampus"
                width="1408"
                height="768"
                fetchpriority="high"
                class="cq-hero-photo absolute inset-0 w-full h-full object-cover object-[70%_25%] sm:object-right select-none"
            >
            <div class="cq-hero-scrim absolute inset-0" aria-hidden="true"></div>

            <div class="relative z-10 w-full px-6 py-12 sm:px-12 lg:px-16 lg:py-16 flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                <div class="max-w-[560px]">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 backdrop-blur-md border border-white/20 text-[#CBF36A] text-[12px] font-semibold">
                        <span class="w-2 h-2 rounded-full bg-[#CBF36A]" aria-hidden="true"></span>
                        <span>Telkom University • Portofolio &amp; Gamifikasi</span>
                    </div>

                    <h1 class="mt-5 font-display-editorial font-semibold text-[34px] sm:text-[46px] lg:text-[54px] leading-[1.14] tracking-[-0.02em] text-white">
                        Ubah keaktifan kampus menjadi <span class="text-[#CBF36A]">portofolio prestasi</span>
                    </h1>

                    <p class="mt-4 text-[15px] sm:text-[17px] leading-[1.6] text-[#E2E8F0] max-w-[480px]">
                        Catat kegiatan akademik, lomba, dan kepanitiaan resmi menjadi XP, lencana, serta CV digital siap cetak.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('dashboard') }}" class="cq-btn-primary group px-7 py-3.5 min-h-[50px] rounded-[50px] bg-[#CBF36A] hover:bg-[#d8fa82] text-[#091128] font-semibold text-[14px] inline-flex items-center justify-center gap-2.5">
                            <span class="cq-roll-wrap">
                                <span class="cq-roll-line cq-roll-line--top">Buka Dashboard</span>
                                <span class="cq-roll-line cq-roll-line--bottom" aria-hidden="true">Buka Dashboard</span>
                            </span>
                            <span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}" class="cq-btn-lift group px-7 py-3.5 min-h-[50px] rounded-[50px] bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white font-semibold text-[14px] inline-flex items-center justify-center gap-2">
                            <span class="cq-roll-wrap">
                                <span class="cq-roll-line cq-roll-line--top">Masuk Portal SSO</span>
                                <span class="cq-roll-line cq-roll-line--bottom" aria-hidden="true">Masuk Portal SSO</span>
                            </span>
                            <span class="material-symbols-outlined text-[17px] transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                        </a>
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-4 px-5 py-4 rounded-[24px] bg-[#000B7F]/75 backdrop-blur-md border border-white/20 text-white shrink-0">
                    <div class="w-11 h-11 rounded-full bg-[#CBF36A] text-[#091128] flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="material-symbols-outlined text-[22px]">workspace_premium</span>
                    </div>
                    <div>
                        <p class="font-display-editorial font-bold text-[22px] leading-none text-white">
                            {{ number_format($totalXp ?? 0) }} <span class="text-[#CBF36A] text-[14px] font-semibold">XP</span>
                        </p>
                        <p class="mt-1 text-[12px] text-[#D6DDFB]">
                            Terverifikasi • {{ $studentCount ?? 0 }} mahasiswa aktif
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="fakta-kampus" aria-label="Fakta dan Data CampusQuest" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="rounded-[36px] bg-[#CBF36A] text-[#143D2D] p-8 sm:p-12 min-h-[320px] flex flex-col items-center justify-center text-center">
                <span class="px-3.5 py-1 rounded-full bg-[#A6D13E] text-[#143D2D] text-[12px] font-semibold">
                    Total XP Aktif
                </span>
                <div class="font-display-editorial font-medium text-[56px] sm:text-[84px] leading-[1.08] tracking-[-0.03em] mt-4">
                    {{ number_format($totalXp ?? 0) }}
                </div>
                <p class="mt-3 text-[16px] font-medium max-w-[260px] leading-snug">
                    XP terverifikasi dari {{ $studentCount ?? 0 }} mahasiswa aktif
                </p>
            </div>

            <div class="group rounded-[36px] bg-[#000B7F] text-white overflow-hidden min-h-[340px] flex flex-col justify-between">
                <div class="relative h-44 sm:h-48 overflow-hidden">
                    <img
                        src="{{ asset('images/landing/showcase-collaboration.jpg') }}"
                        alt="Mahasiswa menyusun portofolio digital bersama di ruang kolaborasi kampus"
                        width="1408"
                        height="768"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#000B7F] via-[#000B7F]/35 to-transparent" aria-hidden="true"></div>
                    <div class="absolute top-4 left-5 right-5 flex flex-wrap items-center justify-between gap-2">
                        <span class="px-3.5 py-1 rounded-full bg-[#000B7F]/80 backdrop-blur-md border border-white/20 text-white text-[12px] font-semibold">
                            Portofolio Digital Terverifikasi
                        </span>
                        <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[11px] font-bold">
                            Siap Cetak A4 / PDF
                        </span>
                    </div>
                </div>

                <div class="px-7 pb-7 pt-3 flex flex-col gap-5">
                    <div>
                        <h2 class="font-display-editorial font-semibold text-[22px] sm:text-[25px] leading-snug text-white">
                            Rekam jejak kegiatan kampus otomatis tersusun jadi CV ATS
                        </h2>
                        <p class="mt-1.5 text-[13px] text-[#D6DDFB]">
                            Data prestasi bersifat privat dan hanya dapat diakses penuh setelah masuk dengan akun SSO kampus.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center">
                                <img src="{{ asset('/images/badges/badge-campus-pioneer.svg') }}" alt="Lencana Campus Pioneer" width="24" height="24" class="w-[24px] h-[24px] object-contain">
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center">
                                <img src="{{ asset('/images/badges/badge-social-warrior.svg') }}" alt="Lencana Social Warrior" width="24" height="24" class="w-[24px] h-[24px] object-contain">
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center">
                                <img src="{{ asset('/images/badges/badge-hackathon-champion.svg') }}" alt="Lencana Hackathon Champion" width="24" height="24" class="w-[24px] h-[24px] object-contain">
                            </div>
                        </div>
                        <a href="{{ route('portfolio.index') }}" class="cq-btn-lift group/btn px-5 py-2.5 min-h-[44px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] font-semibold text-[13px] inline-flex items-center gap-1.5">
                            <span>Buka Portofolio Digital</span>
                            <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="rounded-[36px] bg-[#D6DDFB] text-[#000B7F] p-8 sm:p-12 min-h-[280px] flex flex-col items-center justify-center text-center">
                <span class="px-3.5 py-1 rounded-full bg-[#BAC5F7] text-[#000B7F] text-[12px] font-semibold">
                    Validasi Misi
                </span>
                <div class="font-display-editorial font-medium text-[54px] sm:text-[76px] leading-[1.1] tracking-[-0.03em] mt-4">
                    {{ $approvedCount ?? 0 }} / {{ $missionCount ?? 0 }}
                </div>
                <p class="mt-3 text-[15px] font-medium max-w-[260px] leading-snug">
                    Bukti kegiatan disetujui verifikator
                </p>
            </div>

            <div class="group rounded-[36px] bg-[#EEF5FF] border border-[#C2CDFF] text-[#000B7F] overflow-hidden min-h-[300px] flex flex-col justify-between">
                <div class="relative h-40 sm:h-44 overflow-hidden">
                    <img
                        src="{{ asset('images/landing/mission-community.jpg') }}"
                        alt="Mahasiswa kepanitiaan dan relawan berkolaborasi di area kampus"
                        width="1408"
                        height="768"
                        loading="lazy"
                        class="w-full h-full object-cover object-[50%_22%] transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#EEF5FF] via-transparent to-transparent" aria-hidden="true"></div>
                    <span class="absolute top-4 left-5 px-3.5 py-1 rounded-full bg-white/90 backdrop-blur-md border border-[#C2CDFF] text-[#000B7F] text-[12px] font-semibold">
                        Skuad Kolaborasi
                    </span>
                </div>

                <div class="px-7 pb-7 pt-2 flex flex-col gap-5">
                    <h2 class="font-display-editorial font-semibold text-[24px] sm:text-[28px] leading-[1.28]">
                        {{ $teamCount ?? 0 }} skuad lintas fakultas aktif berkolaborasi
                    </h2>

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-10 rounded-full bg-white border border-[#C2CDFF] flex items-center justify-center">
                                <img src="{{ asset('/images/badges/role-captain.svg') }}" alt="Peran Captain" width="22" height="22" class="w-[22px] h-[22px] object-contain">
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white border border-[#C2CDFF] flex items-center justify-center">
                                <img src="{{ asset('/images/badges/role-strategist.svg') }}" alt="Peran Strategist" width="22" height="22" class="w-[22px] h-[22px] object-contain">
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white border border-[#C2CDFF] flex items-center justify-center">
                                <img src="{{ asset('/images/badges/role-builder.svg') }}" alt="Peran Builder" width="22" height="22" class="w-[22px] h-[22px] object-contain">
                            </div>
                            <div class="w-10 h-10 rounded-full bg-white border border-[#C2CDFF] flex items-center justify-center">
                                <img src="{{ asset('/images/badges/role-researcher.svg') }}" alt="Peran Researcher" width="22" height="22" class="w-[22px] h-[22px] object-contain">
                            </div>
                        </div>
                        <a href="{{ route('teams.index') }}" class="cq-btn-lift group/btn px-5 py-2.5 min-h-[44px] rounded-[50px] border-[1.5px] border-[#0057D9] text-[#000B7F] hover:bg-[#000B7F] hover:border-[#000B7F] hover:text-white font-semibold text-[13px] inline-flex items-center gap-1.5">
                            <span>Kelola Skuad Tim</span>
                            <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover/btn:translate-x-0.5" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="misi-terbuka" class="cq-reveal rounded-[40px] bg-[#0047BB] text-white px-6 py-12 sm:px-12 sm:py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="max-w-xl">
                    <p class="text-[13px] font-semibold text-[#CBF36A]">Katalog Kegiatan Kampus</p>
                    <h2 class="font-display-editorial font-medium text-[30px] sm:text-[38px] leading-[1.28] mt-1.5">
                        Misi kegiatan yang terbuka untuk diikuti pekan ini
                    </h2>
                </div>
                <a href="{{ route('missions.index') }}" class="cq-btn-lift group px-6 py-3 min-h-[48px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] font-semibold text-[14px] inline-flex items-center justify-center gap-2 shrink-0 self-start md:self-auto">
                    <span>Buka Seluruh Katalog ({{ $missionCount ?? 5 }} Misi)</span>
                    <span class="material-symbols-outlined text-[17px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @php
                $missionPhotos = [
                    'images/landing/showcase-collaboration.jpg',
                    'images/landing/mission-community.jpg',
                    'images/landing/hero-campus-quest.jpg',
                ];
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse(($featuredMissions ?? collect()) as $idx => $mission)
                    @php
                        $photoPath = $missionPhotos[$idx % count($missionPhotos)];
                    @endphp
                    <article class="cq-card-lift group rounded-[28px] bg-[#EEF5FF] text-[#000B7F] overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#000B7F]">
                                <img
                                    src="{{ asset($photoPath) }}"
                                    alt="Ilustrasi kegiatan {{ $mission->title }}"
                                    width="1408"
                                    height="768"
                                    loading="lazy"
                                    class="w-full h-full object-cover object-top transition-transform duration-500 ease-out group-hover:scale-[1.05]"
                                >
                                <div class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-[#000B7F]/65 to-transparent" aria-hidden="true"></div>
                                <div class="absolute top-3.5 left-4 right-4 flex items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-full bg-white/92 backdrop-blur-sm text-[#000B7F] text-[12px] font-semibold">
                                        {{ $mission->category }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[12px] font-bold">
                                        +{{ $mission->xp_reward }} XP
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 space-y-2.5">
                                <h3 class="font-display-editorial font-semibold text-[19px] leading-[1.32] text-[#000B7F]">
                                    {{ $mission->title }}
                                </h3>
                                <p class="text-[13px] font-medium text-[#334155]">
                                    Batas {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-1 flex items-end justify-between">
                            <a href="{{ route('missions.index') }}" class="group/btn bg-white hover:bg-[#CBF36A] text-[#000B7F] hover:text-[#143D2D] rounded-tr-[24px] px-6 py-3.5 min-h-[48px] font-semibold text-[13px] transition-colors inline-flex items-center gap-2">
                                <span>Ajukan Bukti Misi</span>
                                <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover/btn:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-[28px] bg-white/10 p-8 text-center">
                        <p class="text-[15px] font-medium">Belum ada misi aktif pada semester ini. Silakan periksa kembali melalui Katalog Misi.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section id="modul-kelompok" class="cq-reveal py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-5">
                <div class="group relative rounded-[28px] overflow-hidden border border-[#C2CDFF] bg-[#000B7F] aspect-[16/10]">
                    <img
                        src="{{ asset('images/landing/showcase-collaboration.jpg') }}"
                        alt="Tim mahasiswa Telkom University berdiskusi mengerjakan proyek bersama di ruang kolaborasi"
                        width="1408"
                        height="768"
                        loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]"
                    >
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#000B7F]/85 to-transparent flex items-end p-4">
                        <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-[12px] font-semibold">
                            Kolaborasi Lintas Fakultas
                        </span>
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="text-[13px] font-semibold text-[#0047BB]">Ekosistem Terintegrasi</p>
                    <h2 class="font-display-editorial font-medium text-[28px] sm:text-[34px] leading-[1.26] text-[#000B7F]">
                        Enam modul terhubung dari pengajuan hingga portofolio resmi
                    </h2>
                    <p class="text-[15px] text-[#1E293B] leading-relaxed">
                        Setiap modul saling tersinkronisasi pada satu basis data agar progres kegiatan langsung tercatat ke portofolio.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('login') }}" class="cq-btn-lift group px-6 py-3 min-h-[48px] rounded-[50px] bg-[#000B7F] hover:bg-[#0047BB] text-white font-semibold text-[14px] inline-flex items-center gap-2">
                            <span>Masuk untuk Menguji Modul</span>
                            <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">login</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-3.5">
                @php
                    $epics = [
                        ['num' => 'Modul 1', 'title' => 'Pengajuan & Validasi Bukti Misi', 'route' => route('submissions.index'), 'cta' => 'Buka Form Pengajuan', 'accent' => 'bg-[#EEF5FF] text-[#000B7F]'],
                        ['num' => 'Modul 2', 'title' => 'Dashboard Gamifikasi, XP & Leveling', 'route' => route('dashboard'), 'cta' => 'Buka Dashboard', 'accent' => 'bg-[#CBF36A] text-[#143D2D]'],
                        ['num' => 'Modul 3', 'title' => 'Papan Peringkat & Klasemen Fakultas', 'route' => route('leaderboard'), 'cta' => 'Buka Leaderboard', 'accent' => 'bg-[#D6DDFB] text-[#000B7F]'],
                        ['num' => 'Modul 4', 'title' => 'Katalog Misi & Eksplorasi Kampus', 'route' => route('missions.index'), 'cta' => 'Buka Katalog Misi', 'accent' => 'bg-[#FFF0D9] text-[#5C3400]'],
                        ['num' => 'Modul 5', 'title' => 'Manajemen Skuad & Kolaborasi Tim', 'route' => route('teams.index'), 'cta' => 'Buka Modul Tim', 'accent' => 'bg-[#EEF5FF] text-[#000B7F]'],
                        ['num' => 'Modul 6', 'title' => 'Portofolio Digital Prestasi & Cetak PDF', 'route' => route('portfolio.index'), 'cta' => 'Buka Portofolio', 'accent' => 'bg-[#CBF36A] text-[#143D2D]'],
                    ];
                @endphp

                @foreach($epics as $epic)
                    <a href="{{ $epic['route'] }}" class="cq-card-lift group rounded-[26px] bg-white border border-[#C2CDFF] hover:border-[#0047BB] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-bold {{ $epic['accent'] }}">
                                {{ $epic['num'] }}
                            </span>
                            <h3 class="font-display-editorial font-semibold text-[19px] text-[#000B7F] group-hover:text-[#0047BB] transition-colors">
                                {{ $epic['title'] }}
                            </h3>
                        </div>
                        <span class="px-4 py-2.5 min-h-[44px] rounded-[50px] bg-[#FBFBFA] border border-[#C2CDFF] group-hover:bg-[#0096FF] group-hover:border-[#0096FF] text-[#000B7F] group-hover:text-[#091128] font-semibold text-[13px] transition-colors inline-flex items-center justify-center gap-1.5 shrink-0 self-start sm:self-center">
                            <span>{{ $epic['cta'] }}</span>
                            <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="max-w-[1360px] mx-auto px-4 sm:px-6 mt-10 pb-8">
        <div class="rounded-[36px] bg-[#000B7F] text-white p-8 sm:p-12 flex flex-col gap-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-8 border-b border-white/15">
                <div class="max-w-lg space-y-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-[#0096FF] flex items-center justify-center" aria-hidden="true">
                            <span class="font-bold text-[#000B7F] text-[13px]">CQ</span>
                        </div>
                        <span class="font-display-editorial font-semibold text-[18px]">CampusQuest Telkom University</span>
                    </div>
                    <p class="text-[14px] text-[#D6DDFB] leading-relaxed">
                        Dikembangkan oleh Kelompok 5 S1 Teknologi Informasi (Nayla, Nathasya, Syadira, Naira, Anggita, Fathurrahman).
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="https://github.com/zhaturra1/campusquest" target="_blank" rel="noopener noreferrer" aria-label="GitHub CampusQuest" class="cq-btn-lift w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center">
                        <i class="fa-brands fa-github text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.instagram.com/telkomuniversity" target="_blank" rel="noopener noreferrer" aria-label="Instagram Telkom University" class="cq-btn-lift w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center">
                        <i class="fa-brands fa-instagram text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com/school/telkom-university" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Telkom University" class="cq-btn-lift w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center">
                        <i class="fa-brands fa-linkedin text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('login') }}" class="cq-btn-primary group px-6 py-3 min-h-[48px] rounded-[50px] bg-[#CBF36A] hover:bg-[#d7f788] text-[#143D2D] font-semibold text-[14px] inline-flex items-center justify-center gap-2">
                        <span class="cq-roll-wrap">
                            <span class="cq-roll-line cq-roll-line--top">Masuk Portal Mahasiswa</span>
                            <span class="cq-roll-line cq-roll-line--bottom" aria-hidden="true">Masuk Portal Mahasiswa</span>
                        </span>
                        <span class="material-symbols-outlined text-[17px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[13px] text-[#D6DDFB]">
                <p>© 2026 CampusQuest Kelompok 5 • S1 Teknologi Informasi Telkom University</p>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Dashboard</a>
                    <a href="{{ route('missions.index') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Katalog Misi</a>
                    <a href="{{ route('submissions.index') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Pengajuan</a>
                    <a href="{{ route('leaderboard') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Leaderboard</a>
                    <a href="{{ route('teams.index') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Tim &amp; Skuad</a>
                    <a href="{{ route('portfolio.index') }}" class="px-2.5 min-h-[44px] inline-flex items-center hover:text-white transition-colors">Portofolio</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleLandingMenu() {
            const drawer = document.getElementById('landingMobileDrawer');
            const btn = document.getElementById('landingMenuBtn');
            if (!drawer || !btn) return;
            const isHidden = drawer.classList.contains('hidden');
            drawer.classList.toggle('hidden', !isHidden);
            drawer.classList.toggle('flex', isHidden);
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        }

        function closeLandingMenu() {
            const drawer = document.getElementById('landingMobileDrawer');
            const btn = document.getElementById('landingMenuBtn');
            if (!drawer || !btn) return;
            drawer.classList.add('hidden');
            drawer.classList.remove('flex');
            btn.setAttribute('aria-expanded', 'false');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeLandingMenu();
            }
        });

        // Smart floating header auto-hide on scroll down, reveal on scroll up
        (function () {
            const header = document.getElementById('landingHeader');
            if (!header || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            let lastY = window.scrollY;
            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                const drawer = document.getElementById('landingMobileDrawer');
                const drawerOpen = drawer && !drawer.classList.contains('hidden');
                if (!drawerOpen && y > 260 && y > lastY + 6) {
                    header.classList.add('is-hidden');
                } else if (y < lastY - 4 || y <= 120) {
                    header.classList.remove('is-hidden');
                }
                lastY = y;
            }, { passive: true });
        })();

        // Subtle scroll-reveal for landing sections
        (function () {
            const targets = document.querySelectorAll('.cq-reveal');
            if (!targets.length) return;
            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                targets.forEach((el) => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            targets.forEach((el) => observer.observe(el));
        })();
    </script>
</body>
</html>
