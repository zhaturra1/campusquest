<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta content="web_dashboard" name="shell-type"/>
    <title>@yield('title', 'CampusQuest') | Portal Gamifikasi &amp; Portofolio Mahasiswa</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/dc0614010b.js" crossorigin="anonymous"></script>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"/>
    <style>
        html, body { margin: 0; padding: 0; }
        body { overscroll-behavior: none; }
        main > :first-child { margin-top: 0 !important; }
        main > :last-child { margin-bottom: 0 !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #d8dadb; border-radius: 9999px; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface-body font-body-md text-on-surface antialiased overflow-x-hidden">
    @php
        $navStudent = auth()->user() ?? \App\Models\User::where('role', 'mahasiswa')->orderByDesc('xp')->first();
        $navInitials = $navStudent ? collect(explode(' ', $navStudent->name))->filter()->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') : 'CQ';
        $hasNotifTable = \Illuminate\Support\Facades\Schema::hasTable('notifications');
        $navNotifications = ($navStudent && $hasNotifTable)
            ? \App\Models\UserNotification::where('user_id', $navStudent->id)->latest()->take(5)->get()
            : collect();
        $navUnreadCount = $navNotifications->where('is_read', false)->count();
    @endphp

    <div id="mobileSidebarBackdrop" onclick="closeMobileSidebar()" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden transition-opacity" aria-hidden="true"></div>

    <aside id="appSidebar" aria-label="Navigasi Utama" class="fixed left-4 lg:left-6 top-4 lg:top-6 bottom-4 lg:bottom-6 w-[280px] max-w-[calc(100vw-2rem)] bg-surface-sidebar border border-border-subtle rounded-tl-[6px] rounded-tr-[28px] rounded-br-[28px] rounded-bl-[28px] z-50 flex flex-col p-6 -translate-x-[120%] lg:translate-x-0 transition-transform duration-300">
        <div class="flex items-center justify-between px-2 mb-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-decoration-none">
                <x-campusquest-logo />
                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm text-text-primary tracking-tight leading-tight">CampusQuest</span>
                    <span class="font-label-sm text-label-sm text-text-muted">Telkom University</span>
                </div>
            </a>
            <button type="button" onclick="closeMobileSidebar()" aria-label="Tutup Menu Navigasi" class="lg:hidden min-w-[44px] min-h-[44px] rounded-full hover:bg-surface-card flex items-center justify-center text-text-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
            </button>
        </div>

        <nav class="flex-1 flex flex-col gap-1.5 overflow-y-auto" aria-label="Menu Modul CampusQuest">
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('dashboard*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">grid_view</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('missions*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('missions.index') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">explore</span>
                <span>Katalog Quest</span>
            </a>
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('submissions*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('submissions.index') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">upload_file</span>
                <span>Pengajuan Misi</span>
            </a>
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('leaderboard*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('leaderboard') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">emoji_events</span>
                <span>Leaderboard</span>
            </a>
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('portfolio*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('portfolio.index') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder_shared</span>
                <span>Portofolio Digital</span>
            </a>
            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full transition-all font-label-lg text-label-lg {{ request()->is('teams*') ? 'bg-primary-container text-on-primary-container shadow-md' : 'text-on-surface-variant hover:bg-pastel-lavender-start hover:text-primary' }}" href="{{ route('teams.index') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">group</span>
                <span>Tim &amp; Kolaborasi</span>
            </a>

            <div class="my-2 border-t border-outline-variant/40"></div>

            <a class="flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full text-on-surface-variant hover:bg-surface-card hover:text-primary transition-all font-label-lg text-label-lg" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">home</span>
                <span>Beranda Publik</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3.5 px-4 py-2.5 min-h-[44px] rounded-full text-on-surface-variant hover:bg-error-container/50 hover:text-error transition-all font-label-lg text-label-lg text-left">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>

        <div class="mt-auto pt-4">
            <div class="bg-surface-card border border-border-subtle rounded-[18px] p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-pastel-lavender-start flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
                    </div>
                    <div>
                        <p class="font-label-md text-label-md text-text-primary leading-tight">S1 Teknologi Informasi</p>
                        <p class="font-body-sm text-body-sm text-text-muted leading-tight">Telkom University</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-badge-violet text-[18px]" aria-hidden="true">verified</span>
            </div>
        </div>
    </aside>

    <div class="pl-4 pr-4 lg:pl-[328px] lg:pr-6">
        <header class="fixed top-4 lg:top-6 left-4 lg:left-[328px] right-4 lg:right-6 h-20 bg-surface-body/95 backdrop-blur-md border border-border-subtle rounded-tl-[6px] rounded-tr-[24px] rounded-br-[24px] rounded-bl-[24px] z-30 px-4 lg:px-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 flex-1 max-w-md">
                <button type="button" onclick="openMobileSidebar()" aria-label="Buka Menu Navigasi" aria-controls="appSidebar" aria-expanded="false" id="mobileMenuBtn" class="lg:hidden min-w-[44px] min-h-[44px] rounded-full bg-surface-sidebar hover:bg-pastel-lavender-start flex items-center justify-center text-text-primary shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
                </button>
                <form action="{{ route('missions.index') }}" method="GET" class="relative flex items-center w-full" role="search">
                    <label for="globalSearchInput" class="sr-only">Cari quest, aktivitas, atau rekan tim</label>
                    <span class="material-symbols-outlined absolute left-3.5 text-text-muted text-[20px]" aria-hidden="true">search</span>
                    <input id="globalSearchInput" name="q" value="{{ request('q') }}" class="w-full pl-10 pr-4 py-2 bg-surface-card border border-border-subtle text-text-primary placeholder:text-text-muted rounded-full font-body-md text-body-md focus:ring-2 focus:ring-primary transition-all" placeholder="Cari quest, aktivitas, atau rekan tim..." type="search"/>
                </form>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('dashboard') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 min-h-[44px] bg-secondary-fixed text-on-secondary-container rounded-full">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">workspace_premium</span>
                    <span class="font-label-md text-label-md font-bold">
                        Level {{ $navStudent->level ?? 8 }} • {{ number_format($navStudent->xp ?? 1950) }} XP
                    </span>
                </a>
                <div class="relative">
                    <button type="button" onclick="toggleNotifMenu()" aria-label="Notifikasi ({{ $navUnreadCount }} belum dibaca)" aria-expanded="false" id="notifMenuBtn" class="relative min-w-[44px] min-h-[44px] rounded-full bg-surface-sidebar border border-border-subtle hover:bg-pastel-lavender-start flex items-center justify-center text-text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications</span>
                        @if($navUnreadCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#0047BB] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">{{ $navUnreadCount }}</span>
                        @endif
                    </button>
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white border border-border-subtle rounded-2xl shadow-xl p-4 z-50 space-y-3">
                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-border-subtle">
                            <span class="font-label-md text-label-md text-[#000B7F] font-bold">Notifikasi</span>
                            @if($navUnreadCount > 0)
                                <form action="{{ route('notifications.read') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="font-label-sm text-[11px] text-[#0047BB] font-semibold hover:underline">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @forelse($navNotifications as $notif)
                                <div class="p-2.5 rounded-xl {{ $notif->is_read ? 'bg-[#FBFBFA]' : 'bg-[#EDF0FD]' }}">
                                    <p class="font-label-sm text-[12px] text-[#000B7F] font-bold">{{ $notif->title }}</p>
                                    <p class="font-body-sm text-[11.5px] text-text-muted mt-0.5 leading-snug">{{ $notif->message }}</p>
                                </div>
                            @empty
                                <p class="text-center text-text-muted font-body-sm text-[12px] py-3">Belum ada notifikasi baru.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <a href="{{ route('portfolio.index') }}" class="flex items-center gap-2.5 pl-2 py-1 pr-2 sm:pr-3 min-h-[44px] rounded-full hover:bg-surface-sidebar/70 transition-colors">
                    <div class="text-right hidden md:block">
                        <p class="font-label-md text-label-md text-text-primary leading-tight">{{ $navStudent->name ?? 'Nathasya Yuan Maharani' }}</p>
                        <p class="font-body-sm text-body-sm text-text-muted leading-tight">NIM {{ $navStudent->nim ?? '103032400001' }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-label-md text-label-md font-bold ring-2 ring-secondary-container shrink-0" aria-hidden="true">
                        {{ $navInitials }}
                    </div>
                </a>
            </div>
        </header>

        <main class="relative pt-28 w-full min-h-screen pb-10">
            @yield('content')
        </main>
    </div>

    <script>
        function openMobileSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            const btn = document.getElementById('mobileMenuBtn');
            if (sidebar) sidebar.classList.remove('-translate-x-[120%]');
            if (backdrop) backdrop.classList.remove('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            const btn = document.getElementById('mobileMenuBtn');
            if (sidebar) sidebar.classList.add('-translate-x-[120%]');
            if (backdrop) backdrop.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }

        function toggleNotifMenu() {
            const menu = document.getElementById('notifDropdown');
            const btn = document.getElementById('notifMenuBtn');
            if (!menu || !btn) return;
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileSidebar();
                document.getElementById('notifDropdown')?.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
