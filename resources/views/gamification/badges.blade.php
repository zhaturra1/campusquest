<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Kelola Badge Admin | CampusQuest</title>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-[#FBFBFA] font-body-md text-text-primary antialiased overflow-x-hidden">
    <aside aria-label="Navigasi Admin" class="fixed left-0 top-0 h-full w-72 bg-[#000B7F] text-white z-40 hidden lg:flex flex-col justify-between p-6">
        <div class="flex flex-col gap-6">
            <a href="{{ route('admin.submissions') }}" class="flex items-center gap-3">
                <x-campusquest-logo />
                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm text-white font-bold tracking-tight">CampusQuest</span>
                    <span class="font-label-sm text-[11px] text-[#CBF36A] uppercase tracking-wider font-semibold">Admin Portal</span>
                </div>
            </a>
            <nav class="flex flex-col gap-2" aria-label="Menu Admin">
                <a href="{{ route('admin.submissions') }}" class="flex items-center gap-3 px-4 py-2.5 min-h-[44px] rounded-full text-[#C2CDFF] hover:bg-white/10 hover:text-white transition-all font-label-lg">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                    <span>Antrean Validasi</span>
                </a>
                <a href="{{ route('admin.badges.index') }}" class="flex items-center gap-3 px-4 py-2.5 min-h-[44px] rounded-full bg-[#CBF36A] text-[#143D2D] font-label-lg font-bold">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">military_tech</span>
                    <span>Kelola Badge</span>
                </a>
                <div class="my-2 border-t border-white/15"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 min-h-[44px] rounded-full text-[#C2CDFF] hover:bg-white/10 hover:text-white transition-all font-label-lg text-left">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span>Keluar Admin</span>
                    </button>
                </form>
            </nav>
        </div>
        <div class="p-3.5 rounded-2xl bg-white/10 flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px] text-[#CBF36A]" aria-hidden="true">admin_panel_settings</span>
            <span class="font-label-sm text-label-sm text-[#C2CDFF]">Portal Khusus Verifikator</span>
        </div>
    </aside>

    <div class="lg:pl-72 min-h-screen">
        <main class="max-w-5xl mx-auto px-4 sm:px-8 py-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-[#000B7F] font-bold tracking-tight">Kelola Master Badge</h1>
                    <p class="font-body-md text-body-md text-text-muted mt-0.5">Buat atau ubah syarat XP badge; perubahan otomatis disinkronkan ke seluruh mahasiswa.</p>
                </div>
                <a href="{{ route('admin.submissions') }}" class="lg:hidden inline-flex items-center gap-1.5 px-4 py-2 min-h-[44px] rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-md font-semibold self-start">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Antrean Validasi</span>
                </a>
            </div>

            @if(session('success'))
                <div role="alert" class="px-4 py-3 rounded-2xl bg-[#CBF36A] text-[#143D2D] font-label-md text-label-md font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="px-4 py-3 rounded-2xl bg-[#FFDAD6] text-[#93000A] font-body-sm text-body-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-3">
                @foreach($badges->concat([new \App\Models\Badge]) as $badge)
                    <form method="POST"
                          action="{{ $badge->exists ? route('admin.badges.update', $badge) : route('admin.badges.store') }}"
                          class="bg-white rounded-[20px] p-4 border border-border-subtle flex flex-wrap items-center gap-3">
                        @csrf
                        @if($badge->exists) @method('PUT') @endif
                        <input name="icon" value="{{ $badge->icon ?? '🏅' }}" aria-label="Ikon" class="w-16 text-center px-3 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-md" required>
                        <input name="name" value="{{ $badge->name }}" placeholder="Nama badge baru" aria-label="Nama badge" class="flex-[2_1_180px] px-3.5 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-sm" required>
                        <input name="description" value="{{ $badge->description }}" placeholder="Deskripsi kriteria" aria-label="Deskripsi badge" class="flex-[4_1_240px] px-3.5 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-sm" required>
                        <input type="number" min="0" name="min_xp" value="{{ $badge->min_xp }}" placeholder="Min XP" aria-label="Minimal XP" class="flex-[1_1_110px] px-3.5 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-sm" required>
                        <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-full {{ $badge->exists ? 'bg-[#000B7F] hover:bg-[#0047BB] text-white' : 'bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D]' }} font-label-md font-bold transition-colors shrink-0">
                            {{ $badge->exists ? 'Simpan' : 'Tambah' }}
                        </button>
                    </form>
                @endforeach
            </div>
        </main>
    </div>
</body>
</html>
