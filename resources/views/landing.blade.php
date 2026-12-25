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
    </style>
</head>
<body class="min-h-screen bg-[#FBFBFA] text-[#111827] antialiased selection:bg-[#CBF36A] selection:text-[#000B7F]">
    @php
        $leadStudent = ($topStudents ?? collect())->first();
    @endphp

    <header class="sticky top-0 z-40 pt-4 sm:pt-6 px-4 sm:px-6 pointer-events-none">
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
                    <a href="#fakta-kampus" class="min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">Ringkasan</a>
                    <a href="#misi-terbuka" class="min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">Misi</a>
                    <a href="#modul-kelompok" class="min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">Modul</a>
                    <a href="{{ route('dashboard') }}" class="min-h-[44px] inline-flex items-center hover:text-[#0047BB] transition-colors">Dashboard</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-4 sm:px-6 py-2.5 min-h-[44px] rounded-[50px] border-[1.5px] border-[#0077E6] text-[#000B7F] hover:bg-[#0096FF] hover:border-[#0096FF] hover:text-[#091128] font-semibold text-[13px] whitespace-nowrap transition-colors inline-flex items-center justify-center">
                        Masuk SSO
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
        <section class="relative pt-14 pb-16 sm:pt-20 sm:pb-24 flex flex-col items-center text-center overflow-hidden">
            <svg class="hidden xl:block absolute top-6 left-1/2 -translate-x-1/2 w-[1060px] h-[310px] pointer-events-none" width="1060" height="310" viewBox="0 0 1060 310" fill="none" aria-hidden="true">
                <path d="M95 54 C 185 110, 225 225, 260 272 C 365 95, 650 12, 955 70" stroke="#B6C3FF" stroke-width="1.5" stroke-dasharray="2.5 5.5" stroke-linecap="round"/>
            </svg>

            <span class="hidden xl:inline-block absolute top-8 left-[5%] font-display-editorial font-semibold text-[15px] text-[#434EDB]" aria-hidden="true">
                Bukti resmi
            </span>
            <span class="hidden xl:inline-block absolute bottom-16 left-[21%] font-display-editorial font-semibold text-[15px] text-[#434EDB]" aria-hidden="true">
                tervalidasi
            </span>
            <span class="hidden xl:inline-block absolute top-12 right-[4%] font-display-editorial font-semibold text-[15px] text-[#434EDB]" aria-hidden="true">
                portofolio PDF
            </span>

            <h1 class="relative z-10 font-display-editorial font-medium text-[36px] sm:text-[48px] lg:text-[56px] leading-[1.22] tracking-[-0.02em] text-[#000B7F] max-w-[820px] mx-auto">
                Ubah <span class="text-[#0057D9]">keaktifan</span>
                <span class="inline-flex items-center justify-center align-middle w-11 h-11 sm:w-14 sm:h-14 rounded-full bg-[#EEF5FF] border border-[#C2CDFF] mx-1">
                    <img src="{{ asset('/images/badges/badge-academic-maestro.svg') }}" alt="Lencana Akademik" width="32" height="32" fetchpriority="high" class="w-7 h-7 sm:w-8 sm:h-8 object-contain">
                </span>
                kampus menjadi <span class="text-[#0057D9]">portofolio</span>
                <span class="inline-flex items-center justify-center align-middle w-11 h-11 sm:w-14 sm:h-14 rounded-[18px] bg-[#CBF36A] -rotate-6 mx-1">
                    <img src="{{ asset('/images/badges/role-crest-shield.svg') }}" alt="Perisai Skuad" width="30" height="30" class="w-6 h-6 sm:w-7 sm:h-7 object-contain">
                </span>
                prestasi,
                <span class="inline-flex items-center justify-center align-middle px-3.5 py-1 rounded-[16px] bg-[#0047BB] text-white text-[16px] sm:text-[20px] font-semibold rotate-3 mx-1">
                    +XP
                </span>
                bersama
            </h1>

            <p class="relative z-10 mt-6 text-[16px] sm:text-[18px] leading-[1.6] text-[#1E293B] max-w-[500px] mx-auto">
                Catat kegiatan akademik, lomba, dan kepanitiaan Telkom University menjadi portofolio terverifikasi.
            </p>

            <div class="relative z-10 mt-9 flex flex-wrap items-center justify-center gap-3.5">
                <a href="{{ route('dashboard') }}" class="group relative overflow-hidden pl-11 pr-7 py-3.5 min-h-[48px] rounded-[50px] bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-semibold text-[14px] transition-colors inline-flex items-center justify-center">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-6 h-11 rounded-r-full bg-[#0047BB] group-hover:w-7 transition-all" aria-hidden="true"></span>
                    <span>Buka Dashboard</span>
                </a>
                <a href="{{ route('login') }}" class="px-7 py-3.5 min-h-[48px] rounded-[50px] border-[1.5px] border-[#0057D9] text-[#000B7F] hover:bg-[#EEF5FF] font-semibold text-[14px] transition-colors inline-flex items-center justify-center">
                    Masuk Portal SSO
                </a>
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
                    XP terverifikasi dari {{ $studentCount ?? 0 }} mahasiswa Kelompok 5
                </p>
            </div>

            <div class="rounded-[36px] bg-[#000B7F] text-white p-8 sm:p-10 min-h-[340px] flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="px-3.5 py-1 rounded-full bg-white/15 text-white text-[12px] font-semibold">
                        Cuplikan Portofolio Terverifikasi
                    </span>
                    <span class="text-[12px] text-[#C2CDFF] font-medium">
                        Siap Cetak A4 / PDF
                    </span>
                </div>

                @if($leadStudent)
                    @php
                        $leadInit = collect(explode(' ', $leadStudent->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <div class="my-6 p-5 rounded-[24px] bg-white/10 border border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-full bg-[#CBF36A] text-[#143D2D] font-display-editorial font-bold text-[16px] flex items-center justify-center shrink-0" aria-hidden="true">
                                {{ $leadInit }}
                            </div>
                            <div>
                                <p class="font-display-editorial font-semibold text-[18px] text-white leading-tight">{{ $leadStudent->name }}</p>
                                <p class="text-[13px] text-[#D6DDFB] mt-0.5">NIM {{ $leadStudent->nim }} • {{ $leadStudent->faculty }}</p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[12px] font-bold">
                                Level {{ $leadStudent->level }} • {{ number_format($leadStudent->xp) }} XP
                            </span>
                        </div>
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('/images/badges/badge-campus-pioneer.svg') }}" alt="Lencana Campus Pioneer" width="26" height="26" class="w-[26px] h-[26px] object-contain">
                        </div>
                        <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('/images/badges/badge-social-warrior.svg') }}" alt="Lencana Social Warrior" width="26" height="26" class="w-[26px] h-[26px] object-contain">
                        </div>
                        <div class="w-11 h-11 rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('/images/badges/badge-hackathon-champion.svg') }}" alt="Lencana Hackathon Champion" width="26" height="26" class="w-[26px] h-[26px] object-contain">
                        </div>
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="px-5 py-2.5 min-h-[44px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] font-semibold text-[13px] transition-colors inline-flex items-center gap-1.5">
                        <span>Buka Portofolio Digital</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_outward</span>
                    </a>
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

            <div class="rounded-[36px] bg-[#EEF5FF] border border-[#C2CDFF] text-[#000B7F] p-8 sm:p-10 min-h-[280px] flex flex-col justify-between">
                <div>
                    <span class="px-3.5 py-1 rounded-full bg-white border border-[#C2CDFF] text-[#000B7F] text-[12px] font-semibold">
                        Skuad Kolaborasi
                    </span>
                    <h2 class="font-display-editorial font-semibold text-[26px] sm:text-[32px] leading-[1.3] mt-4">
                        {{ $teamCount ?? 0 }} skuad lintas fakultas
                    </h2>
                </div>

                <div class="pt-6 flex flex-wrap items-center justify-between gap-4">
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
                    <a href="{{ route('teams.index') }}" class="px-5 py-2.5 min-h-[44px] rounded-[50px] border-[1.5px] border-[#0057D9] text-[#000B7F] hover:bg-white font-semibold text-[13px] transition-colors inline-flex items-center">
                        Kelola Skuad Tim
                    </a>
                </div>
            </div>
        </section>

        <section id="misi-terbuka" class="rounded-[40px] bg-[#0047BB] text-white px-6 py-12 sm:px-12 sm:py-16">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="max-w-xl">
                    <p class="text-[13px] font-semibold text-[#CBF36A]">Katalog Kegiatan Kampus</p>
                    <h2 class="font-display-editorial font-medium text-[30px] sm:text-[38px] leading-[1.28] mt-1.5">
                        Misi kegiatan yang terbuka untuk diikuti pekan ini
                    </h2>
                </div>
                <a href="{{ route('missions.index') }}" class="px-6 py-3 min-h-[48px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] font-semibold text-[14px] transition-colors inline-flex items-center justify-center shrink-0 self-start md:self-auto">
                    Buka Seluruh Katalog ({{ $missionCount ?? 5 }} Misi)
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse(($featuredMissions ?? collect()) as $mission)
                    <article class="rounded-[28px] bg-[#EEF5FF] text-[#000B7F] overflow-hidden flex flex-col justify-between min-h-[300px]">
                        <div class="p-6 sm:p-7 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="px-3.5 py-1 rounded-full bg-[#FFF0D9] text-[#5C3400] text-[12px] font-semibold">
                                    {{ $mission->category }}
                                </span>
                                <span class="px-3.5 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[12px] font-bold">
                                    +{{ $mission->xp_reward }} XP
                                </span>
                            </div>
                            <h3 class="font-display-editorial font-semibold text-[20px] leading-[1.32] text-[#000B7F]">
                                {{ $mission->title }}
                            </h3>
                            <p class="text-[13px] font-medium text-[#334155]">
                                {{ $mission->location }} • Batas {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="pt-2 flex items-end justify-between">
                            <a href="{{ route('missions.index') }}" class="bg-white hover:bg-[#CBF36A] text-[#000B7F] hover:text-[#143D2D] rounded-tr-[24px] px-6 py-3.5 min-h-[48px] font-semibold text-[13px] transition-colors inline-flex items-center gap-2">
                                <span>Ajukan Bukti Misi</span>
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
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

        <section id="modul-kelompok" class="py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-4">
                <p class="text-[13px] font-semibold text-[#0047BB]">Arsitektur Modul Kelompok 5</p>
                <h2 class="font-display-editorial font-medium text-[30px] sm:text-[38px] leading-[1.28] text-[#000B7F]">
                    Enam modul terhubung dari pengajuan hingga portofolio resmi
                </h2>
                <p class="text-[15px] text-[#1E293B] leading-relaxed">
                    Setiap anggota Kelompok 5 S1 Teknologi Informasi mengelola satu modul inti yang saling terintegrasi pada basis data yang sama.
                </p>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="px-6 py-3 min-h-[48px] rounded-[50px] bg-[#000B7F] hover:bg-[#0047BB] text-white font-semibold text-[14px] transition-colors inline-flex items-center gap-2">
                        <span>Masuk untuk Menguji Modul</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-3.5">
                @php
                    $epics = [
                        ['num' => 'Epic 1', 'title' => 'Pengajuan & Validasi Bukti Misi', 'pic' => 'Nayla Assyifa (103032400078)', 'route' => route('submissions.index'), 'cta' => 'Buka Form Pengajuan', 'accent' => 'bg-[#EEF5FF] text-[#000B7F]'],
                        ['num' => 'Epic 2', 'title' => 'Dashboard Gamifikasi, XP & Leveling', 'pic' => 'Nathasya Yuan Maharani (103032400001)', 'route' => route('dashboard'), 'cta' => 'Buka Dashboard', 'accent' => 'bg-[#CBF36A] text-[#143D2D]'],
                        ['num' => 'Epic 3', 'title' => 'Papan Peringkat & Klasemen Fakultas', 'pic' => 'Nur Syadira (103032400123)', 'route' => route('leaderboard'), 'cta' => 'Buka Leaderboard', 'accent' => 'bg-[#D6DDFB] text-[#000B7F]'],
                        ['num' => 'Epic 4', 'title' => 'Katalog Misi & Eksplorasi Kampus', 'pic' => 'Naira Cahaya P. D. Sinaga (103032400100)', 'route' => route('missions.index'), 'cta' => 'Buka Katalog Misi', 'accent' => 'bg-[#FFF0D9] text-[#5C3400]'],
                        ['num' => 'Epic 5', 'title' => 'Manajemen Skuad & Kolaborasi Tim', 'pic' => 'Anggita Cahyati Hidayat (103032400041)', 'route' => route('teams.index'), 'cta' => 'Buka Modul Tim', 'accent' => 'bg-[#EEF5FF] text-[#000B7F]'],
                        ['num' => 'Epic 6', 'title' => 'Portofolio Digital Prestasi & Cetak PDF', 'pic' => 'Fathurrahman Alfarizi (103032400035)', 'route' => route('portfolio.index'), 'cta' => 'Buka Portofolio', 'accent' => 'bg-[#CBF36A] text-[#143D2D]'],
                    ];
                @endphp

                @foreach($epics as $epic)
                    <a href="{{ $epic['route'] }}" class="group rounded-[26px] bg-white border border-[#C2CDFF] hover:border-[#0047BB] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-0.5 rounded-full text-[11px] font-bold {{ $epic['accent'] }}">
                                    {{ $epic['num'] }}
                                </span>
                                <span class="text-[12px] font-medium text-[#334155]">
                                    PIC: {{ $epic['pic'] }}
                                </span>
                            </div>
                            <h3 class="font-display-editorial font-semibold text-[19px] text-[#000B7F] group-hover:text-[#0047BB] transition-colors">
                                {{ $epic['title'] }}
                            </h3>
                        </div>
                        <span class="px-4 py-2.5 min-h-[44px] rounded-[50px] bg-[#FBFBFA] border border-[#C2CDFF] group-hover:bg-[#0096FF] group-hover:border-[#0096FF] text-[#000B7F] group-hover:text-[#091128] font-semibold text-[13px] transition-colors inline-flex items-center justify-center gap-1.5 shrink-0 self-start sm:self-center">
                            <span>{{ $epic['cta'] }}</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <section id="klasemen-mahasiswa" class="rounded-[36px] bg-[#EDF0FD] p-7 sm:p-11">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
                <div>
                    <p class="text-[13px] font-semibold text-[#0047BB]">Peringkat Mahasiswa Aktif</p>
                    <h2 class="font-display-editorial font-medium text-[26px] sm:text-[32px] text-[#000B7F] mt-1">
                        Tiga peraih XP tertinggi semester ini
                    </h2>
                </div>
                <a href="{{ route('leaderboard') }}" class="px-5 py-2.5 min-h-[44px] rounded-[50px] border-[1.5px] border-[#0057D9] text-[#000B7F] hover:bg-white font-semibold text-[13px] transition-colors inline-flex items-center justify-center self-start sm:self-auto">
                    Buka Klasemen Lengkap
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse(($topStudents ?? collect()) as $idx => $stu)
                    @php
                        $sInit = collect(explode(' ', $stu->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    @endphp
                    <div class="rounded-[24px] bg-white border border-[#C2CDFF] p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full {{ $idx === 0 ? 'bg-[#CBF36A] text-[#143D2D]' : 'bg-[#EEF5FF] text-[#000B7F]' }} text-[12px] font-bold">
                                Peringkat #{{ $idx + 1 }}
                            </span>
                            <span class="font-display-editorial font-bold text-[16px] text-[#0047BB]">
                                {{ number_format($stu->xp) }} XP
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#000B7F] text-white font-bold text-[14px] flex items-center justify-center shrink-0" aria-hidden="true">
                                {{ $sInit }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-display-editorial font-semibold text-[16px] text-[#000B7F] truncate">{{ $stu->name }}</h3>
                                <p class="text-[12px] text-[#334155] truncate">NIM {{ $stu->nim }} • Level {{ $stu->level }}</p>
                            </div>
                        </div>
                        <a href="{{ route('portfolio.index', ['nim' => $stu->nim]) }}" class="w-full py-2.5 px-4 min-h-[44px] rounded-[50px] bg-[#EEF5FF] hover:bg-[#0096FF] text-[#000B7F] hover:text-[#091128] font-semibold text-[13px] transition-colors inline-flex items-center justify-center">
                            Buka Portofolio {{ explode(' ', $stu->name)[0] }}
                        </a>
                    </div>
                @empty
                    <div class="col-span-full p-6 text-center text-[#334155] text-[14px]">
                        Belum ada data peringkat mahasiswa.
                    </div>
                @endforelse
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
                    <a href="https://github.com/zhaturra1/campusquest" target="_blank" rel="noopener noreferrer" aria-label="GitHub CampusQuest" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-github text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.instagram.com/telkomuniversity" target="_blank" rel="noopener noreferrer" aria-label="Instagram Telkom University" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-instagram text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com/school/telkom-university" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Telkom University" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-linkedin text-[18px]" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-3 min-h-[48px] rounded-[50px] bg-[#CBF36A] hover:bg-[#d7f788] text-[#143D2D] font-semibold text-[14px] transition-colors inline-flex items-center justify-center">
                        Masuk Portal Mahasiswa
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
    </script>
</body>
</html>
