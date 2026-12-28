<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Daftar Akun Mahasiswa | CampusQuest Telkom University</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#FBFBFA] flex flex-col justify-between selection:bg-[#CBF36A] selection:text-[#000B7F]">
    <header class="pt-4 sm:pt-6 px-4 sm:px-6">
        <div class="max-w-[1120px] mx-auto flex justify-center">
            <nav aria-label="Navigasi Pendaftaran" class="w-full sm:w-fit bg-[#FBFBFA] border border-[#C2CDFF] rounded-tl-[4px] rounded-tr-[32px] rounded-br-[32px] rounded-bl-[32px] px-5 sm:px-8 py-2.5 flex items-center justify-between sm:gap-12">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 min-h-[44px]">
                    <div class="w-9 h-9 rounded-full bg-[#0096FF] flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="font-bold text-[#000B7F] text-[13px]">CQ</span>
                    </div>
                    <span class="font-headline-sm font-semibold text-[16px] text-[#000B7F]">CampusQuest</span>
                </a>
                <a href="{{ route('login') }}" class="px-4 py-2 min-h-[44px] rounded-[50px] border border-[#C2CDFF] text-[13px] font-semibold text-[#000B7F] hover:bg-[#EEF5FF] transition-colors inline-flex items-center">
                    Sudah punya akun? Masuk
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-[600px] w-full mx-auto px-4 sm:px-6 py-8 flex items-center">
        <section class="w-full rounded-[32px] bg-white border border-[#C2CDFF] p-7 sm:p-9 space-y-5">
            <div>
                <h1 class="font-headline-lg text-[26px] font-bold text-[#000B7F]">Daftar Akun Mahasiswa</h1>
                <p class="text-[13.5px] text-[#64748B] mt-1">Akun baru otomatis dimulai dari Level 1 (0 XP).</p>
            </div>

            @if($errors->any())
                <div role="alert" class="p-3.5 rounded-2xl bg-[#FFDAD6] text-[#93000A] text-[13px] font-medium">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4" id="registerForm">
                @csrf
                <div>
                    <label for="name" class="block text-[13px] font-semibold text-[#000B7F] mb-1">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Contoh: Raka Pratama" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white"/>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-[13px] font-semibold text-[#000B7F] mb-1">NIM</label>
                        <input id="nim" name="nim" type="text" required value="{{ old('nim') }}" placeholder="Contoh: 103032400199" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white"/>
                    </div>
                    <div>
                        <label for="faculty" class="block text-[13px] font-semibold text-[#000B7F] mb-1">Fakultas</label>
                        <select id="faculty" name="faculty" required class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white">
                            @foreach(['Fakultas Informatika', 'Fakultas Teknik Elektro', 'Fakultas Rekayasa Industri', 'Fakultas Ekonomi & Bisnis', 'Fakultas Komunikasi & Ilmu Sosial', 'Fakultas Industri Kreatif', 'Fakultas Ilmu Terapan'] as $fac)
                                <option value="{{ $fac }}" {{ old('faculty') === $fac ? 'selected' : '' }}>{{ $fac }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-[13px] font-semibold text-[#000B7F] mb-1">Email Kampus</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="nama@student.telkomuniversity.ac.id" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white"/>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-[13px] font-semibold text-[#000B7F] mb-1">Kata Sandi</label>
                        <input id="password" name="password" type="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white"/>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-[13px] font-semibold text-[#000B7F] mb-1">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" placeholder="Ulangi kata sandi" class="w-full px-4 py-3 min-h-[48px] rounded-2xl bg-[#FBFBFA] border border-[#C2CDFF] text-[14px] focus:border-[#0047BB] focus:bg-white"/>
                    </div>
                </div>

                <button id="registerSubmitBtn" type="submit" class="cq-cta-sheen group w-full py-3.5 px-6 min-h-[48px] rounded-[50px] bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] font-bold text-[14px] inline-flex items-center justify-center gap-2">
                    <span>Buat Akun Mahasiswa</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </button>
            </form>
        </section>
    </main>

    <footer class="w-full px-6 py-4 text-[12px] text-[#334155] text-center">
        &copy; 2026 CampusQuest &bull; Telkom University
    </footer>
</body>
</html>
