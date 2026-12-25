<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Pendaftaran Mitra | {{ $mission->title }}</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #FBFBFA; color: #0F172A; }
        .font-display-editorial { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#FBFBFA] flex flex-col justify-between antialiased">
    <header class="pt-4 sm:pt-6 px-4 sm:px-6">
        <div class="max-w-[1040px] mx-auto flex items-center justify-between gap-3 bg-white border border-[#C2CDFF] rounded-tl-[4px] rounded-tr-[28px] rounded-br-[28px] rounded-bl-[28px] px-5 py-2.5">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[11px] font-bold shrink-0">Mitra Resmi</span>
                <span class="font-display-editorial font-semibold text-[15px] text-[#000B7F] truncate">{{ $mission->resolvedPartnerName() }}</span>
            </div>
            <a href="{{ route('missions.index') }}" class="px-4 py-2 min-h-[44px] rounded-full hover:bg-[#EEF5FF] text-[#000B7F] font-semibold text-[13px] transition-colors inline-flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_back</span>
                <span>Katalog Quest</span>
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-[1040px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-10">
        @if(session('registered'))
            <div role="alert" class="mb-6 p-4 rounded-2xl bg-[#E8F8F5] border border-[#047857]/30 text-[#047857] text-[14px] font-medium flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                    <span>{{ session('registered') }}</span>
                </div>
                <a href="{{ route('submissions.index') }}" class="px-4 py-2 min-h-[44px] rounded-full bg-[#047857] text-white text-[12px] font-semibold inline-flex items-center justify-center shrink-0">
                    Ke Pengajuan Bukti
                </a>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-2xl bg-[#FFDAD6] text-[#93000A] text-[13px] font-medium">
                Mohon lengkapi nama, NIM, dan email kampus yang valid.
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-6 bg-white border border-[#C2CDFF] rounded-[28px] overflow-hidden">
                <div class="aspect-[16/9] bg-[#EEF5FF]">
                    <img src="{{ asset($mission->resolvedImagePath()) }}"
                         alt="{{ $mission->title }}"
                         width="640"
                         height="360"
                         fetchpriority="high"
                         class="w-full h-full object-cover"/>
                </div>
                <div class="p-6 sm:p-7 space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-0.5 rounded-full bg-[#FFF0D9] text-[#5C3400] text-[12px] font-semibold">{{ $mission->category }}</span>
                        <span class="px-3 py-0.5 rounded-full bg-[#CBF36A] text-[#143D2D] text-[12px] font-bold">+{{ $mission->xp_reward }} XP</span>
                    </div>
                    <h1 class="font-display-editorial font-semibold text-[24px] sm:text-[28px] leading-snug text-[#000B7F]">
                        {{ $mission->title }}
                    </h1>
                    <p class="text-[14px] text-[#334155] leading-relaxed">
                        {{ $mission->description }}
                    </p>
                    <p class="text-[13px] font-medium text-[#0047BB] pt-1">
                        Penyelenggara: {{ $mission->resolvedPartnerName() }} • Batas daftar {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                    </p>
                </div>
            </section>

            <section class="lg:col-span-6 bg-white border border-[#C2CDFF] rounded-[28px] p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="font-display-editorial font-semibold text-[22px] text-[#000B7F]">Formulir Pendaftaran Peserta</h2>
                    <p class="text-[13px] text-[#334155] mt-1">
                        Halaman pendaftaran mitra pihak ketiga terhubung dengan CampusQuest.
                    </p>
                </div>

                <form method="POST" action="{{ route('missions.register.store', $mission) }}" class="space-y-4" id="partnerRegForm">
                    @csrf
                    <div>
                        <label for="participant_name" class="block text-[13px] font-semibold text-[#000B7F] mb-1.5">Nama Lengkap</label>
                        <input id="participant_name" name="participant_name" type="text" required placeholder="Masukkan nama lengkap Anda" value="{{ old('participant_name') }}" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors"/>
                    </div>
                    <div>
                        <label for="participant_nim" class="block text-[13px] font-semibold text-[#000B7F] mb-1.5">NIM Mahasiswa</label>
                        <input id="participant_nim" name="participant_nim" type="text" required placeholder="Contoh: 103032400035" value="{{ old('participant_nim') }}" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors"/>
                    </div>
                    <div>
                        <label for="participant_email" class="block text-[13px] font-semibold text-[#000B7F] mb-1.5">Email Kampus</label>
                        <input id="participant_email" name="participant_email" type="email" required placeholder="nama@student.telkomuniversity.ac.id" value="{{ old('participant_email') }}" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors"/>
                    </div>
                    <button id="partnerRegBtn" type="submit" class="group relative overflow-hidden w-full py-3.5 pl-11 pr-6 min-h-[48px] rounded-[50px] bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-semibold text-[14px] transition-colors inline-flex items-center justify-center">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-6 h-11 rounded-r-full bg-[#0047BB] group-hover:w-7 transition-all" aria-hidden="true"></span>
                        <span id="partnerRegBtnText">Daftar Kegiatan Sekarang</span>
                    </button>
                </form>
            </section>
        </div>
    </main>

    <footer class="px-6 py-4 text-center text-[12px] text-[#334155]">
        Halaman pendaftaran mitra penyelenggara • Terintegrasi dengan CampusQuest Telkom University
    </footer>

    <script>
        document.getElementById('partnerRegForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('partnerRegBtn');
            const text = document.getElementById('partnerRegBtnText');
            if (btn) btn.disabled = true;
            if (text) text.textContent = 'Mengirim Pendaftaran...';
        });
    </script>
</body>
</html>
