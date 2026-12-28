<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Masuk SSO Kampus | CampusQuest Telkom University</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #FBFBFA;
            color: #111827;
        }
        .font-display-editorial {
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FBFBFA] flex flex-col justify-between selection:bg-[#CBF36A] selection:text-[#000B7F]">
    <header class="pt-4 sm:pt-6 px-4 sm:px-6">
        <div class="max-w-[1120px] mx-auto flex justify-center">
            <nav aria-label="Navigasi Halaman Login" class="w-full sm:w-fit bg-[#FBFBFA] border border-[#C2CDFF] rounded-tl-[4px] rounded-tr-[32px] rounded-br-[32px] rounded-bl-[32px] px-5 sm:px-8 py-2.5 flex items-center justify-between sm:gap-12">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 min-h-[44px]">
                    <div class="w-9 h-9 rounded-full bg-[#0096FF] flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 4L4 10L16 16L28 10L16 4Z" fill="#000B7F"/>
                            <path d="M8 13.5V21C8 24 11.58 26.5 16 26.5C20.42 26.5 24 24 24 21V13.5L16 17.5L8 13.5Z" fill="#FFFFFF"/>
                        </svg>
                    </div>
                    <span class="font-display-editorial font-semibold text-[16px] text-[#000B7F]">CampusQuest</span>
                </a>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="px-4 py-2 min-h-[44px] rounded-[50px] text-[13px] font-medium text-[#000B7F] hover:bg-[#EEF5FF] transition-colors inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_back</span>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 min-h-[44px] rounded-[50px] border border-[#C2CDFF] text-[13px] font-semibold text-[#000B7F] hover:bg-[#EEF5FF] transition-colors inline-flex items-center gap-1.5">
                        <span>Daftar Akun</span>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-[1040px] w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 flex items-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <section class="lg:col-span-5 rounded-[36px] bg-[#0047BB] text-white p-8 sm:p-10 flex flex-col justify-between gap-8">
                <div class="space-y-3">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] text-[12px] font-bold">
                        SSO Telkom University
                    </span>
                    <h1 class="font-display-editorial font-medium text-[30px] sm:text-[34px] leading-[1.25]">
                        Masuk ke CampusQuest
                    </h1>
                    <p class="text-[14px] text-[#EEF5FF] leading-relaxed">
                        Kelola misi, XP, tim kolaborasi, dan portofolio prestasi dalam satu akun.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="rounded-[24px] bg-white/10 border border-white/15 p-4 space-y-2.5">
                        <p class="text-[12px] font-semibold text-[#CBF36A]">Akses Cepat Demo</p>
                        <p class="text-[13px] text-white" id="demo-account-hint">Gunakan NIM/Email terdaftar &amp; kata sandi: password123</p>
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <button type="button" onclick="fillDemo('mahasiswa')" class="px-4 py-2 min-h-[44px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] text-[12px] font-semibold transition-colors">
                                Isi Akun Mahasiswa
                            </button>
                            <button type="button" onclick="fillDemo('admin')" class="px-4 py-2 min-h-[44px] rounded-[50px] border border-white/30 hover:bg-white/10 text-white text-[12px] font-semibold transition-colors">
                                Isi Akun Admin
                            </button>
                        </div>
                    </div>
                    <p class="text-[12px] text-[#D6DDFB]">
                        {{ $studentCount ?? 6 }} mahasiswa terdaftar &bull; {{ number_format($totalXp ?? 9820) }} XP terakumulasi &bull; {{ $approvedCount ?? 2 }} bukti disetujui
                    </p>
                </div>
            </section>

            <section class="lg:col-span-7 rounded-[36px] bg-white border border-[#C2CDFF] p-7 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="mb-6">
                        <h2 class="font-display-editorial font-semibold text-[24px] text-[#000B7F]">
                            Masuk akun kampus
                        </h2>
                        <p class="text-[13.5px] text-[#64748B] mt-1">
                            Otomatis diarahkan ke Portal Mahasiswa atau Admin Portal sesuai peran akun Anda.
                        </p>
                    </div>

                    @if($errors->any())
                        <div role="alert" class="mb-5 p-3.5 rounded-2xl bg-[#FFDAD6] text-[#93000A] text-[13px] font-medium">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form class="space-y-4" id="manualLoginForm" action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div>
                            <label class="block text-[13px] font-semibold text-[#000B7F] mb-1.5" for="identifier">
                                NIM atau Email Kampus
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#334155] text-[19px] pointer-events-none" aria-hidden="true">badge</span>
                                <input class="w-full pl-11 pr-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors font-medium" id="identifier" name="identifier" placeholder="Contoh: 103032400035 atau email@student.telkomuniversity.ac.id" value="{{ old('identifier') }}" required type="text" autocomplete="username">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[13px] font-semibold text-[#000B7F] mb-1.5" for="password">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#334155] text-[19px] pointer-events-none" aria-hidden="true">lock</span>
                                <input class="w-full pl-11 pr-12 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors font-medium" id="password" name="password" placeholder="Masukkan kata sandi" required type="password" autocomplete="current-password">
                                <button aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 pr-3 min-w-[44px] min-h-[44px] flex items-center justify-center text-[#334155] hover:text-[#000B7F]" onclick="togglePassword()" type="button">
                                    <span class="material-symbols-outlined text-[19px]" id="eye-icon" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2.5 cursor-pointer text-[13px] text-[#334155] select-none min-h-[44px]" for="remember-device">
                                <input id="remember-device" name="remember" value="1" class="w-4 h-4 rounded accent-[#0047BB]" type="checkbox">
                                <span>Ingat sesi saya</span>
                            </label>
                        </div>

                        <div class="space-y-3 pt-1">
                            <button id="loginSubmitBtn" class="cq-cta-sheen group w-full py-3.5 px-6 min-h-[48px] rounded-[50px] bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-semibold text-[14px] flex items-center justify-center gap-2" type="submit">
                                <span id="btn-submit-text">Masuk Portal</span>
                                <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </button>

                            <p class="text-center text-[13px] text-[#475569] pt-1">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="text-[#0047BB] font-semibold hover:underline">Daftar Mahasiswa</a>
                            </p>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>

    <footer class="w-full px-6 py-4 text-[12px] text-[#334155]">
        <div class="max-w-[1040px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>&copy; 2026 CampusQuest &bull; Telkom University</p>
            <div class="flex flex-wrap items-center gap-2">
                <a class="hover:text-[#0047BB] transition-colors min-h-[44px] inline-flex items-center px-2" href="{{ route('home') }}">Beranda</a>
                <a class="hover:text-[#0047BB] transition-colors min-h-[44px] inline-flex items-center px-2" href="{{ route('register') }}">Daftar</a>
            </div>
        </div>
    </footer>

    <script>
        function fillDemo(role) {
            const idInput = document.getElementById('identifier');
            const passInput = document.getElementById('password');
            if (idInput) idInput.value = role === 'admin' ? 'NIP-99001' : '103032400035';
            if (passInput) passInput.value = 'password123';
        }

        function togglePassword() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (!passInput || !eyeIcon) return;
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            eyeIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
        }

        document.getElementById('manualLoginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            const label = document.getElementById('btn-submit-text');
            if (btn) btn.disabled = true;
            if (label) label.textContent = 'Memverifikasi...';
        });
    </script>
</body>
</html>
