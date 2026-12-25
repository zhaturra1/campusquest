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
        .role-tab-active {
            background-color: #000B7F;
            color: #FFFFFF;
        }
        .role-tab-inactive {
            background-color: transparent;
            color: #1E293B;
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
                    <button type="button" onclick="openInfoModal('Pusat Bantuan SSO', 'Gunakan NIM mahasiswa Kelompok 5 (contoh: 103032400035) atau NIP Admin (NIP-99001) dengan kata sandi password123 untuk masuk ke sistem CampusQuest.')" class="px-4 py-2 min-h-[44px] rounded-[50px] border border-[#C2CDFF] text-[13px] font-semibold text-[#000B7F] hover:bg-[#EEF5FF] transition-colors inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">help</span>
                        <span>Bantuan</span>
                    </button>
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
                        Kelola misi, XP, skuad, dan portofolio prestasi dalam satu akun.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="rounded-[24px] bg-white/10 border border-white/15 p-4 space-y-2">
                        <p class="text-[12px] font-semibold text-[#CBF36A]">Akun Demo Kelompok 5</p>
                        <p class="text-[13px] text-white" id="demo-account-hint">Mahasiswa: 103032400035 (Fathur) / password123</p>
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <button type="button" onclick="fillDemo()" class="px-4 py-2 min-h-[44px] rounded-[50px] bg-white text-[#000B7F] hover:bg-[#CBF36A] hover:text-[#143D2D] text-[12px] font-semibold transition-colors">
                                Isi Kredensial Otomatis
                            </button>
                            <button type="button" onclick="openInfoModal('Daftar Akun Mahasiswa Kelompok 5', '1. Nathasya Yuan Maharani (103032400001) - Epic 2 Gamifikasi\n2. Fathurrahman Alfarizi (103032400035) - Epic 6 Portofolio\n3. Anggita Cahyati Hidayat (103032400041) - Epic 5 Team Quest\n4. Nayla Assyifa (103032400078) - Epic 1 Pengajuan & Validasi\n5. Naira Cahaya Putri D. S. (103032400100) - Epic 4 Katalog Quest\n6. Nur Syadira (103032400123) - Epic 3 Leaderboard\n\nAdmin Kemahasiswaan: NIP-99001')" class="px-4 py-2 min-h-[44px] rounded-[50px] border border-white/30 hover:bg-white/10 text-white text-[12px] font-semibold transition-colors">
                                Lihat 6 NIM Kelompok 5
                            </button>
                        </div>
                    </div>
                    <p class="text-[12px] text-[#D6DDFB]">
                        {{ $studentCount ?? 6 }} mahasiswa terdaftar • {{ number_format($totalXp ?? 9820) }} XP terakumulasi • {{ $approvedCount ?? 2 }} bukti disetujui
                    </p>
                </div>
            </section>

            <section class="lg:col-span-7 rounded-[36px] bg-white border border-[#C2CDFF] p-7 sm:p-10 flex flex-col justify-between">
                <div>
                    <div class="mb-6">
                        <h2 class="font-display-editorial font-semibold text-[24px] text-[#000B7F]">
                            Masuk akun kampus
                        </h2>
                    </div>

                    <div class="p-1 rounded-[50px] bg-[#EDF0FD] border border-[#C2CDFF] flex items-center mb-6" role="tablist" aria-label="Pilih Peran Pengguna">
                        <button role="tab" aria-selected="true" class="flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-active transition-colors flex items-center justify-center gap-2" id="tab-mahasiswa" onclick="selectRole('mahasiswa')" type="button">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
                            <span>Mahasiswa</span>
                        </button>
                        <button role="tab" aria-selected="false" class="flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-inactive transition-colors flex items-center justify-center gap-2" id="tab-verifikator" onclick="selectRole('verifikator')" type="button">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified_user</span>
                            <span>Admin / Verifikator</span>
                        </button>
                    </div>

                    <div id="loginErrorAlert" role="alert" class="hidden mb-4 p-3.5 rounded-2xl bg-[#FFDAD6] text-[#93000A] text-[13px] font-medium">
                        Mohon lengkapi NIM/NIP dan kata sandi terlebih dahulu.
                    </div>

                    <form class="space-y-4" id="manualLoginForm" onsubmit="handleLoginSubmit(event)">
                        <div>
                            <label class="block text-[13px] font-semibold text-[#000B7F] mb-1.5" for="user-id" id="input-label-id">
                                Nomor Induk Mahasiswa (NIM)
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#334155] text-[19px] pointer-events-none" id="input-icon-id" aria-hidden="true">badge</span>
                                <input class="w-full pl-11 pr-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors font-medium" id="user-id" name="user-id" placeholder="Contoh: 103032400035" required type="text" value="103032400035">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-[13px] font-semibold text-[#000B7F]" for="password">
                                    Kata Sandi
                                </label>
                                <button type="button" onclick="openInfoModal('Reset Kata Sandi SSO', 'Untuk mengatur ulang kata sandi akun mahasiswa atau verifikator, silakan hubungi layanan Helpdesk PuTI Telkom University atau gunakan tombol Isi Kredensial Otomatis pada panel kiri.')" class="text-[12px] text-[#0047BB] hover:underline font-semibold min-h-[44px] inline-flex items-center px-1">
                                    Lupa kata sandi?
                                </button>
                            </div>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#334155] text-[19px] pointer-events-none" aria-hidden="true">lock</span>
                                <input class="w-full pl-11 pr-12 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[#111827] text-[14px] placeholder:text-[#64748B] focus:border-[#0047BB] focus:bg-white transition-colors font-medium" id="password" name="password" placeholder="Masukkan kata sandi SSO" required type="password" value="password123">
                                <button aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 pr-3 min-w-[44px] min-h-[44px] flex items-center justify-center text-[#334155] hover:text-[#000B7F]" onclick="togglePassword()" type="button">
                                    <span class="material-symbols-outlined text-[19px]" id="eye-icon" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2.5 cursor-pointer text-[13px] text-[#334155] select-none min-h-[44px]" for="remember-device">
                                <input checked id="remember-device" class="w-4 h-4 rounded accent-[#0047BB]" type="checkbox">
                                <span>Ingat perangkat ini selama 30 hari</span>
                            </label>
                        </div>

                        <div class="space-y-3 pt-1">
                            <button id="loginSubmitBtn" class="group relative overflow-hidden w-full py-3.5 pl-11 pr-6 min-h-[48px] rounded-[50px] bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-semibold text-[14px] transition-colors flex items-center justify-center gap-2" type="submit">
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-6 h-11 rounded-r-full bg-[#0047BB] group-hover:w-7 transition-all" aria-hidden="true"></span>
                                <span id="btn-submit-text">Masuk ke Portal Mahasiswa</span>
                            </button>

                            <button onclick="fillDemo(); handleLoginSubmit(event);" class="w-full py-3 px-5 min-h-[48px] rounded-[50px] bg-[#FBFBFA] hover:bg-[#EEF5FF] text-[#000B7F] font-semibold text-[13px] border border-[#C2CDFF] transition-colors flex items-center justify-center gap-2.5" type="button">
                                <svg class="w-4 h-4 shrink-0" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
                                </svg>
                                <span id="sso-label">Masuk Instan via Email Kampus (@student.telkomuniversity.ac.id)</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>

    <footer class="w-full px-6 py-4 text-[12px] text-[#334155]">
        <div class="max-w-[1040px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>© 2026 CampusQuest Kelompok 5 • Telkom University</p>
            <div class="flex flex-wrap items-center gap-2">
                <a class="hover:text-[#0047BB] transition-colors min-h-[44px] inline-flex items-center px-2" href="{{ route('home') }}">Beranda</a>
                <a class="hover:text-[#0047BB] transition-colors min-h-[44px] inline-flex items-center px-2" href="{{ route('missions.index') }}">Katalog Misi</a>
                <a class="hover:text-[#0047BB] transition-colors min-h-[44px] inline-flex items-center px-2" href="{{ route('portfolio.index') }}">Portofolio Digital</a>
            </div>
        </div>
    </footer>

    <div id="infoModal" role="dialog" aria-modal="true" aria-labelledby="infoModalTitle" class="fixed inset-0 bg-slate-900/50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white border border-[#C2CDFF] rounded-[28px] max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 id="infoModalTitle" class="font-display-editorial text-[17px] font-semibold text-[#000B7F]">Informasi CampusQuest</h3>
                <button type="button" onclick="closeInfoModal()" aria-label="Tutup Dialog" class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full hover:bg-[#EEF5FF] flex items-center justify-center text-[#000B7F]">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>
            <p id="infoModalBody" class="text-[13px] text-[#1E293B] whitespace-pre-line leading-relaxed"></p>
            <div class="flex justify-end pt-2">
                <button type="button" onclick="closeInfoModal()" class="px-6 py-2.5 min-h-[44px] rounded-[50px] bg-[#000B7F] text-white text-[13px] font-semibold hover:bg-[#0047BB] transition-colors">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentRole = 'mahasiswa';

        function selectRole(role) {
            currentRole = role;
            const tabMahasiswa = document.getElementById('tab-mahasiswa');
            const tabVerifikator = document.getElementById('tab-verifikator');
            const inputLabelId = document.getElementById('input-label-id');
            const inputUserId = document.getElementById('user-id');
            const inputIconId = document.getElementById('input-icon-id');
            const ssoLabel = document.getElementById('sso-label');
            const btnSubmit = document.getElementById('btn-submit-text');
            const demoHint = document.getElementById('demo-account-hint');

            if (role === 'mahasiswa') {
                tabMahasiswa.className = 'flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-active transition-colors flex items-center justify-center gap-2';
                tabMahasiswa.setAttribute('aria-selected', 'true');
                tabVerifikator.className = 'flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-inactive transition-colors flex items-center justify-center gap-2';
                tabVerifikator.setAttribute('aria-selected', 'false');

                inputLabelId.innerText = 'Nomor Induk Mahasiswa (NIM)';
                inputUserId.placeholder = 'Contoh: 103032400035';
                inputUserId.value = '103032400035';
                inputIconId.innerText = 'badge';
                ssoLabel.innerText = 'Masuk Instan via Email Kampus (@student.telkomuniversity.ac.id)';
                btnSubmit.innerText = 'Masuk ke Portal Mahasiswa';
                demoHint.innerText = 'Mahasiswa: 103032400035 (Fathur) / password123';
            } else {
                tabVerifikator.className = 'flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-active transition-colors flex items-center justify-center gap-2';
                tabVerifikator.setAttribute('aria-selected', 'true');
                tabMahasiswa.className = 'flex-1 py-2.5 px-4 min-h-[44px] text-[13px] font-semibold rounded-[50px] role-tab-inactive transition-colors flex items-center justify-center gap-2';
                tabMahasiswa.setAttribute('aria-selected', 'false');

                inputLabelId.innerText = 'Nomor Induk Pegawai (NIP / Kode Verifikator)';
                inputUserId.placeholder = 'Contoh: NIP-99001';
                inputUserId.value = 'NIP-99001';
                inputIconId.innerText = 'verified_user';
                ssoLabel.innerText = 'Masuk via SSO Direktorat Kemahasiswaan (@telkomuniversity.ac.id)';
                btnSubmit.innerText = 'Masuk ke Panel Verifikator';
                demoHint.innerText = 'Admin: NIP-99001 / password123';
            }
        }

        function togglePassword() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.innerText = 'visibility_off';
            } else {
                pwdInput.type = 'password';
                eyeIcon.innerText = 'visibility';
            }
        }

        function fillDemo() {
            const inputUserId = document.getElementById('user-id');
            const pwdInput = document.getElementById('password');
            if (currentRole === 'mahasiswa') {
                inputUserId.value = '103032400035';
                pwdInput.value = 'password123';
            } else {
                inputUserId.value = 'NIP-99001';
                pwdInput.value = 'password123';
            }
        }

        function handleLoginSubmit(e) {
            if (e) e.preventDefault();
            const inputUserId = document.getElementById('user-id');
            const pwdInput = document.getElementById('password');
            const errorBox = document.getElementById('loginErrorAlert');
            const submitBtn = document.getElementById('loginSubmitBtn');

            if (!inputUserId.value.trim() || !pwdInput.value.trim()) {
                errorBox.classList.remove('hidden');
                return;
            }
            errorBox.classList.add('hidden');

            if (submitBtn) {
                submitBtn.disabled = true;
                document.getElementById('btn-submit-text').innerText = 'Memproses Sesi...';
            }

            if (currentRole === 'mahasiswa') {
                window.location.href = '{{ route("dashboard") }}';
            } else {
                window.location.href = '{{ route("admin.submissions") }}';
            }
        }

        function openInfoModal(title, body) {
            document.getElementById('infoModalTitle').innerText = title;
            document.getElementById('infoModalBody').innerText = body;
            document.getElementById('infoModal').classList.remove('hidden');
        }

        function closeInfoModal() {
            document.getElementById('infoModal').classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeInfoModal();
            }
        });
    </script>
</body>
</html>
