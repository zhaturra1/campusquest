@extends('layouts.app')

@section('title', 'Tim & Kolaborasi | CampusQuest')

@section('content')
@php
    $toHandle = fn ($user) => '@' . strtolower(explode('@', (string) ($user->email ?? 'mahasiswa'))[0]);
    $initials = fn (string $name) => collect(explode(' ', $name))->filter()->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    $activeTeam = $primaryTeam ?? $teams->first();
    $currentHandle = $currentPic ? $toHandle($currentPic) : '@anggita';
    $initialTab = (request()->has('team_id') || session('success') || $errors->any()) ? 'tim' : 'komunitas';
@endphp

<div class="flex flex-col w-full pb-12 gap-6">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="font-headline-xl text-[28px] sm:text-[34px] leading-tight font-extrabold text-[#000B7F] tracking-tight">
                Tim &amp; <span class="px-2.5 py-0.5 rounded-xl bg-[#CBF36A] text-[#143D2D]">Kolaborasi</span>
            </h1>
            <p class="font-body-md text-body-md text-text-muted">
                Cari rekan lewat komunitas chat, bentuk tim, dan undang cukup dengan @username.
            </p>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
            <div class="inline-flex items-center p-1 rounded-full bg-[#EDF0FD] border border-[#C2CDFF] shrink-0" role="tablist" aria-label="Pilih Tab Kolaborasi">
                <button type="button" role="tab" aria-selected="{{ $initialTab === 'komunitas' ? 'true' : 'false' }}" aria-controls="panel-komunitas" id="tab-komunitas"
                    onclick="switchTeamsTab('komunitas')"
                    class="tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap {{ $initialTab === 'komunitas' ? 'bg-[#000B7F] text-[#FFFFFF]' : 'bg-transparent text-[#000B7F] hover:bg-white/70' }}">
                    Komunitas Chat
                </button>
                <button type="button" role="tab" aria-selected="{{ $initialTab === 'tim' ? 'true' : 'false' }}" aria-controls="panel-tim" id="tab-tim"
                    onclick="switchTeamsTab('tim')"
                    class="tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap inline-flex items-center gap-1.5 {{ $initialTab === 'tim' ? 'bg-[#000B7F] text-[#FFFFFF]' : 'bg-transparent text-[#000B7F] hover:bg-white/70' }}">
                    <span>Tim Saya</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-[#CBF36A] text-[#143D2D] text-[11px] font-bold leading-none">{{ $teams->count() }}</span>
                </button>
            </div>

            <button type="button" onclick="toggleCreateTeamModal(true)" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-full bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] font-label-md text-label-md font-bold transition-colors whitespace-nowrap shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">group_add</span>
                <span>Buat Tim Baru</span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div role="alert" class="px-4 py-3 rounded-2xl bg-[#CBF36A] text-[#143D2D] font-label-md text-label-md font-semibold flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="px-4 py-3 rounded-2xl bg-error-container text-on-error-container font-body-sm text-body-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col gap-6">
        {{-- TAB 1 (FULL WIDTH): KOMUNITAS CHAT CARI REKAN TIM --}}
        <section id="panel-komunitas" role="tabpanel" aria-labelledby="tab-komunitas" class="{{ $initialTab === 'komunitas' ? '' : 'hidden' }} w-full bg-surface-card border border-border-subtle rounded-[24px] flex flex-col overflow-hidden">
            <div class="px-5 sm:px-6 pt-5 pb-4 border-b border-border-subtle space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-[#000B7F] text-[#CBF36A] flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">forum</span>
                        </span>
                        <div>
                            <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Komunitas Cari Tim</h2>
                            <p class="font-body-sm text-[12px] text-text-muted">Diskusi kebutuhan role &amp; ajak gabung langsung</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-[11px] font-bold">
                        <span class="w-2 h-2 rounded-full bg-[#143D2D] animate-pulse"></span>
                        {{ $students->count() }} Online
                    </span>
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5" role="tablist" aria-label="Filter Kategori Tim">
                    @foreach(['Semua', 'Proyek & Lomba', 'Olahraga', 'E-Sport', 'Organisasi', 'Siap Gabung'] as $idx => $tag)
                        <button type="button" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            onclick="filterChatTag('{{ $tag }}', this)"
                            class="chat-tag-btn px-3.5 py-1.5 min-h-[36px] rounded-full font-label-sm text-[12px] font-semibold shrink-0 {{ $idx === 0 ? 'bg-[#000B7F] text-[#FFFFFF]' : 'bg-[#EDF0FD] text-[#000B7F] hover:bg-[#C2CDFF]' }}">
                            {{ $tag }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="communityChatMessages" class="p-5 sm:p-6 space-y-3.5 max-h-[440px] overflow-y-auto bg-[#FBFBFA]"></div>

            <form id="communityChatForm" class="p-4 sm:p-5 bg-surface-card border-t border-border-subtle flex flex-col gap-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <label for="chatRoleTag" class="sr-only">Kategori Kegiatan</label>
                    <select id="chatRoleTag" class="px-3 py-2 rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-sm text-[12px] font-semibold cursor-pointer">
                        <option value="Proyek & Lomba">Proyek &amp; Lomba</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="E-Sport">E-Sport</option>
                        <option value="Organisasi">Organisasi</option>
                        <option value="Siap Gabung">Siap Gabung</option>
                    </select>
                    <span class="font-body-sm text-[12px] text-text-muted">Mengirim sebagai <strong class="text-[#000B7F]">{{ $currentHandle }}</strong></span>
                </div>
                <div class="flex items-center gap-2">
                    <label for="chatMessageInput" class="sr-only">Tulis pesan komunitas</label>
                    <input id="chatMessageInput" type="text" required placeholder="Misal: Butuh 1 pemain futsal, roamer MLBB, atau developer proyek..." class="flex-1 px-4 py-2.5 min-h-[44px] rounded-full bg-surface-container-low font-body-sm text-body-sm text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                    <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-full bg-[#0047BB] hover:bg-[#000B7F] text-white font-label-md text-label-md font-semibold transition-colors inline-flex items-center gap-1.5 shrink-0">
                        <span>Kirim</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">send</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- TAB 2 (FULL SPOTLIGHT): TIM AKTIF + UNDANG @USERNAME & UNDANGAN MASUK --}}
        <section id="panel-tim" role="tabpanel" aria-labelledby="tab-tim" class="{{ $initialTab === 'tim' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @if($activeTeam)
                <div class="lg:col-span-7 bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 space-y-5">
                    @if($teams->count() > 1)
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                            @foreach($teams as $t)
                                <a href="{{ route('teams.index', ['team_id' => $t->id]) }}"
                                   class="px-3.5 py-1.5 min-h-[36px] inline-flex items-center rounded-full font-label-sm text-[12px] font-semibold shrink-0 transition-colors {{ $t->id === $activeTeam->id ? 'bg-[#000B7F] text-white' : 'bg-[#EDF0FD] text-[#000B7F] hover:bg-[#C2CDFF]' }}">
                                    {{ $t->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="rounded-2xl bg-gradient-to-br from-[#000B7F] to-[#0047BB] text-white p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-headline-sm text-headline-sm text-white font-bold truncate">{{ $activeTeam->name }}</p>
                                <p class="font-body-sm text-[12px] text-[#C2CDFF] truncate mt-0.5">{{ $activeTeam->quest_target }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-[12px] font-bold shrink-0">
                                {{ number_format($activeTeam->total_xp) }} XP
                            </span>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-[11px] text-[#C2CDFF]">
                                <span>Progres Misi Tim</span>
                                <span class="font-bold text-[#CBF36A]">{{ $activeTeam->progress_percent ?? 0 }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-white/15 overflow-hidden" aria-hidden="true">
                                <div class="h-full rounded-full bg-[#CBF36A]" style="width: {{ min(100, max(8, (int) ($activeTeam->progress_percent ?? 0))) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-label-md text-label-md text-text-primary font-semibold">Anggota Tim</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-sm text-[11px] font-bold">{{ $activeTeam->members->count() }}/5 slot</span>
                        </div>
                        @php
                            $memberAvatarColors = [
                                'bg-[#000B7F] text-[#CBF36A]',
                                'bg-[#0096FF] text-[#091128]',
                                'bg-[#FFF0D9] text-[#5C3400]',
                                'bg-[#EDF0FD] text-[#0047BB]',
                            ];
                        @endphp
                        <div class="divide-y divide-border-subtle">
                            @foreach($activeTeam->members as $mIdx => $member)
                                @php
                                    $isLeader = str_contains(strtolower($member->pivot->role_in_team ?? ''), 'ketua');
                                @endphp
                                <div class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-9 h-9 rounded-full {{ $memberAvatarColors[$mIdx % count($memberAvatarColors)] }} flex items-center justify-center font-label-sm text-[12px] font-bold shrink-0" aria-hidden="true">
                                            {{ $initials($member->name) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-label-md text-label-md text-text-primary font-semibold truncate">{{ $toHandle($member) }}</p>
                                            <p class="font-body-sm text-[11px] text-text-muted truncate">{{ $member->name }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full {{ $isLeader ? 'bg-[#CBF36A] text-[#143D2D]' : 'bg-[#FFF0D9] text-[#5C3400]' }} font-label-sm text-[11px] font-semibold shrink-0">
                                        {{ $member->pivot->role_in_team ?? 'Anggota' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="lg:col-span-5 flex flex-col gap-5">
                @if($activeTeam)
                    <form action="{{ route('teams.members.store', $activeTeam) }}" method="POST" class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 space-y-3" id="inviteUsernameForm">
                        @csrf
                        <p class="font-headline-sm text-headline-sm text-[#000B7F]">Undang via @username</p>
                        <div class="flex flex-col gap-2.5">
                            <div>
                                <label for="inviteUsernameInput" class="sr-only">Username mahasiswa</label>
                                <input id="inviteUsernameInput" name="username" list="studentUsernameList" required placeholder="@username (misal: @syadira)" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25" type="text"/>
                                <datalist id="studentUsernameList">
                                    @foreach($availableStudents as $stu)
                                        <option value="{{ $toHandle($stu) }}">{{ $stu->name }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label for="inviteRoleInput" class="sr-only">Peran di tim</label>
                                <input id="inviteRoleInput" name="role_in_team" required placeholder="Peran bebas (misal: Developer, Kiper, Kapten)" class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25" type="text"/>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-full bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-label-md text-label-md font-bold transition-colors">
                            Undang ke {{ $activeTeam->name }}
                        </button>
                    </form>
                @endif

                <div class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-headline-sm text-headline-sm text-[#000B7F]">Undangan Masuk</h3>
                        <span class="px-2.5 py-0.5 rounded-full {{ $pendingInvites->isNotEmpty() ? 'bg-[#FFF0D9] text-[#5C3400]' : 'bg-[#EDF0FD] text-[#000B7F]' }} font-label-sm text-[11px] font-bold">
                            {{ $pendingInvites->count() }} Permintaan
                        </span>
                    </div>

                    @forelse($pendingInvites as $invite)
                        <div class="p-3.5 rounded-2xl bg-[#FBFBFA] border border-border-subtle flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-label-md text-label-md text-text-primary font-semibold truncate">{{ $invite->name }}</p>
                                <p class="font-body-sm text-[12px] text-text-muted truncate">{{ $invite->quest_target }}</p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <form action="{{ route('teams.respond', $invite) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="accept"/>
                                    <button type="submit" class="px-3.5 py-1.5 min-h-[38px] rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-[12px] font-bold">
                                        Terima
                                    </button>
                                </form>
                                <form action="{{ route('teams.respond', $invite) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="decline"/>
                                    <button type="submit" class="px-3.5 py-1.5 min-h-[38px] rounded-full bg-surface-container-low text-text-muted hover:text-error font-label-sm text-[12px] font-semibold">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-sm text-text-muted py-1">Tidak ada undangan tim yang menunggu.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</div>

{{-- MODAL BUAT TIM BARU --}}
<div id="createTeamModal" role="dialog" aria-modal="true" aria-labelledby="createTeamTitle" class="hidden fixed inset-0 z-50 bg-black/45 flex items-center justify-center p-4">
    <div class="bg-surface-card border border-border-subtle rounded-[24px] max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h2 id="createTeamTitle" class="font-headline-sm text-headline-sm text-[#000B7F]">Buat Tim Baru</h2>
            <button type="button" onclick="toggleCreateTeamModal(false)" aria-label="Tutup" class="w-10 h-10 rounded-full hover:bg-[#EDF0FD] flex items-center justify-center text-text-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
            </button>
        </div>
        <form action="{{ route('teams.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div class="space-y-1.5">
                <label for="newTeamName" class="font-label-sm text-label-sm text-text-primary font-semibold">Nama Tim</label>
                <input id="newTeamName" name="name" type="text" required placeholder="Contoh: Tel-U Dev Squad" class="w-full px-4 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-md text-body-md text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
            </div>
            <div class="space-y-1.5">
                <label for="newTeamTarget" class="font-label-sm text-label-sm text-text-primary font-semibold">Target Kegiatan / Lomba</label>
                <input id="newTeamTarget" name="quest_target" type="text" required placeholder="Contoh: Lomba Hackathon Inovasi Kampus" class="w-full px-4 py-2.5 min-h-[44px] rounded-xl bg-surface-container-low font-body-md text-body-md text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="toggleCreateTeamModal(false)" class="px-4 py-2.5 min-h-[44px] rounded-full text-text-muted hover:bg-surface-container-low font-label-md text-label-md">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 min-h-[44px] rounded-full bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] font-label-md text-label-md font-bold">
                    Buat Tim
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTeamsTab(tab) {
        const isKomunitas = tab === 'komunitas';
        const tabK = document.getElementById('tab-komunitas');
        const tabT = document.getElementById('tab-tim');
        const panelK = document.getElementById('panel-komunitas');
        const panelT = document.getElementById('panel-tim');

        const activeK = 'tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap bg-[#000B7F] text-[#FFFFFF]';
        const idleK = 'tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap bg-transparent text-[#000B7F] hover:bg-white/70';
        const activeT = 'tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap inline-flex items-center gap-1.5 bg-[#000B7F] text-[#FFFFFF]';
        const idleT = 'tm-tab px-4 py-2 min-h-[40px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap inline-flex items-center gap-1.5 bg-transparent text-[#000B7F] hover:bg-white/70';

        if (tabK && tabT) {
            tabK.className = isKomunitas ? activeK : idleK;
            tabT.className = isKomunitas ? idleT : activeT;
            tabK.setAttribute('aria-selected', isKomunitas ? 'true' : 'false');
            tabT.setAttribute('aria-selected', isKomunitas ? 'false' : 'true');
        }
        if (panelK && panelT) {
            panelK.classList.toggle('hidden', !isKomunitas);
            panelT.classList.toggle('hidden', isKomunitas);
        }
    }

    function toggleCreateTeamModal(open) {
        const modal = document.getElementById('createTeamModal');
        if (!modal) return;
        modal.classList.toggle('hidden', !open);
        if (open) document.getElementById('newTeamName')?.focus();
    }

    function quickInvite(handle) {
        switchTeamsTab('tim');
        const userIn = document.getElementById('inviteUsernameInput');
        const roleIn = document.getElementById('inviteRoleInput');
        if (userIn) userIn.value = handle;
        if (roleIn) setTimeout(() => roleIn.focus(), 100);
    }

    (function () {
        // shortcut: community chat persisted in localStorage; upgrade to community_messages table in Backend Stage 2
        const chatKey = 'cq_community_chat_v3';
        const currentHandle = @json($currentHandle);
        let activeTag = 'Semua';
        let openReplyId = null;

        const seedMessages = [
            {
                id: 'm1', handle: '@fathur', tag: 'Proyek & Lomba',
                text: 'Tim kami sedang mencari 1 Software Engineer (Laravel) untuk Hackathon Inovasi Kampus. Ada yang berminat?',
                time: '10:15', likes: 3, liked: false,
                replies: [
                    { handle: '@naira', text: 'Boleh banget, saya bisa bantu di bagian frontend & Blade!', time: '10:19' }
                ]
            },
            {
                id: 'm2', handle: '@syadira', tag: 'Olahraga',
                text: 'Buka slot 2 orang untuk tim futsal antar-fakultas Sabtu sore (utamakan kiper atau flank). Undang @syadira ya!',
                time: '10:28', likes: 5, liked: false,
                replies: []
            },
            {
                id: 'm3', handle: '@nathasya', tag: 'E-Sport',
                text: 'Cari 1 player roamer/support untuk turnamen e-sport kampus minggu depan. Siap latihan bareng malam ini.',
                time: '11:02', likes: 4, liked: false,
                replies: [
                    { handle: '@fathur', text: 'Gass, saya biasa main roamer! Nanti undang ya.', time: '11:08' }
                ]
            },
            {
                id: 'm4', handle: '@nayla', tag: 'Organisasi',
                text: 'Siap gabung jadi divisi acara atau dokumentasi untuk kepanitiaan dan kegiatan sosial bulan ini.',
                time: '11:20', likes: 2, liked: false,
                replies: []
            }
        ];

        function loadMessages() {
            try {
                const raw = localStorage.getItem(chatKey);
                if (raw) return JSON.parse(raw);
            } catch (_) {}
            return seedMessages;
        }

        let messages = loadMessages();

        function saveMessages() {
            try { localStorage.setItem(chatKey, JSON.stringify(messages)); } catch (_) {}
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }

        function tagBadgeClass(tag) {
            if (tag === 'Proyek & Lomba') return 'bg-[#0096FF]/15 text-[#0047BB]';
            if (tag === 'Olahraga') return 'bg-[#FFF0D9] text-[#5C3400]';
            if (tag === 'E-Sport') return 'bg-[#000B7F] text-[#CBF36A]';
            if (tag === 'Organisasi') return 'bg-[#EDF0FD] text-[#000B7F]';
            return 'bg-[#CBF36A] text-[#143D2D]';
        }

        function renderChat() {
            const wrap = document.getElementById('communityChatMessages');
            if (!wrap) return;
            const filtered = activeTag === 'Semua' ? messages : messages.filter(m => m.tag === activeTag);

            if (!filtered.length) {
                wrap.innerHTML = '<p class="text-center text-text-muted font-body-sm text-body-sm py-8">Belum ada pesan di kategori ini. Mulai diskusi pertama di bawah!</p>';
                return;
            }

            wrap.innerHTML = filtered.map(m => {
                const init = escapeHtml(m.handle.replace('@', '').slice(0, 2).toUpperCase());
                const replies = m.replies || [];
                const repliesHtml = replies.length
                    ? '<div class="mt-2.5 pl-3 border-l-2 border-[#C2CDFF] space-y-1.5">'
                        + replies.map(r =>
                            '<div class="text-[12.5px] leading-snug">'
                            + '<strong class="text-[#000B7F]">' + escapeHtml(r.handle) + '</strong> '
                            + '<span class="text-text-primary">' + escapeHtml(r.text) + '</span> '
                            + '<span class="text-[11px] text-text-muted">' + escapeHtml(r.time) + '</span>'
                            + '</div>'
                        ).join('')
                        + '</div>'
                    : '';

                const replyFormHtml = openReplyId === m.id
                    ? '<form data-reply-form="' + escapeHtml(m.id) + '" class="mt-2.5 flex items-center gap-2">'
                        + '<input type="text" required placeholder="Tulis balasan singkat..." class="flex-1 px-3.5 py-1.5 min-h-[36px] rounded-full bg-surface-container-low text-[12.5px] text-text-primary focus:bg-white focus:ring-2 focus:ring-primary/25"/>'
                        + '<button type="submit" class="px-3.5 py-1.5 min-h-[36px] rounded-full bg-[#000B7F] text-white text-[12px] font-semibold">Kirim</button>'
                        + '</form>'
                    : '';

                const likeClass = m.liked
                    ? 'bg-[#CBF36A] text-[#143D2D] font-bold'
                    : 'bg-surface-container-low text-text-muted hover:bg-[#EDF0FD] hover:text-[#000B7F] font-semibold';

                return '<div class="bg-white border border-border-subtle rounded-2xl p-4 space-y-2.5 transition-colors hover:border-[#C2CDFF]">'
                    + '<div class="flex items-center justify-between gap-2">'
                    + '<div class="flex items-center gap-2 min-w-0">'
                    + '<span class="w-8 h-8 rounded-full bg-[#000B7F] text-[#CBF36A] text-[11px] font-bold flex items-center justify-center shrink-0">' + init + '</span>'
                    + '<span class="font-label-md text-label-md text-[#000B7F] font-bold truncate">' + escapeHtml(m.handle) + '</span>'
                    + '<span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold shrink-0 ' + tagBadgeClass(m.tag) + '">' + escapeHtml(m.tag) + '</span>'
                    + '</div>'
                    + '<span class="text-[11px] text-text-muted shrink-0">' + escapeHtml(m.time) + '</span>'
                    + '</div>'
                    + '<p class="font-body-sm text-[13.5px] text-text-primary leading-relaxed">' + escapeHtml(m.text) + '</p>'
                    + repliesHtml
                    + '<div class="flex flex-wrap items-center justify-between gap-2 pt-1">'
                    + '<div class="flex items-center gap-1.5">'
                    + '<button type="button" data-like-id="' + escapeHtml(m.id) + '" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] transition-colors ' + likeClass + '">'
                    + '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">thumb_up</span>'
                    + '<span>' + (m.likes || 0) + '</span></button>'
                    + '<button type="button" data-reply-toggle="' + escapeHtml(m.id) + '" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low hover:bg-[#EDF0FD] text-text-muted hover:text-[#000B7F] text-[11px] font-semibold transition-colors">'
                    + '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">chat_bubble_outline</span>'
                    + '<span>Balas' + (replies.length ? ' (' + replies.length + ')' : '') + '</span></button>'
                    + (m.handle === currentHandle ? '<button type="button" data-del-id="' + escapeHtml(m.id) + '" class="px-2 py-1 rounded-full text-text-muted hover:text-error text-[11px] font-semibold">Hapus</button>' : '')
                    + '</div>'
                    + '<button type="button" onclick="quickInvite(\'' + escapeHtml(m.handle) + '\')" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#EDF0FD] hover:bg-[#C2CDFF] text-[#000B7F] font-label-sm text-[11px] font-semibold transition-colors">'
                    + '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">person_add</span>'
                    + '<span>Undang ' + escapeHtml(m.handle) + '</span></button>'
                    + '</div>'
                    + replyFormHtml
                    + '</div>';
            }).join('');

            wrap.querySelectorAll('[data-like-id]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const msg = messages.find(x => x.id === btn.getAttribute('data-like-id'));
                    if (!msg) return;
                    msg.liked = !msg.liked;
                    msg.likes = Math.max(0, (msg.likes || 0) + (msg.liked ? 1 : -1));
                    saveMessages();
                    renderChat();
                });
            });

            wrap.querySelectorAll('[data-reply-toggle]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-reply-toggle');
                    openReplyId = openReplyId === id ? null : id;
                    renderChat();
                });
            });

            wrap.querySelectorAll('[data-del-id]').forEach(btn => {
                btn.addEventListener('click', () => {
                    messages = messages.filter(x => x.id !== btn.getAttribute('data-del-id'));
                    saveMessages();
                    renderChat();
                });
            });

            wrap.querySelectorAll('[data-reply-form]').forEach(form => {
                form.addEventListener('submit', e => {
                    e.preventDefault();
                    const id = form.getAttribute('data-reply-form');
                    const text = (form.querySelector('input')?.value || '').trim();
                    if (!text) return;
                    const msg = messages.find(x => x.id === id);
                    if (!msg) return;
                    const now = new Date();
                    const time = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
                    msg.replies = msg.replies || [];
                    msg.replies.push({ handle: currentHandle, text, time });
                    openReplyId = null;
                    saveMessages();
                    renderChat();
                });
            });
        }

        window.filterChatTag = function (tag, btnEl) {
            activeTag = tag;
            document.querySelectorAll('.chat-tag-btn').forEach(b => {
                b.className = 'chat-tag-btn px-3.5 py-1.5 min-h-[36px] rounded-full font-label-sm text-[12px] font-semibold shrink-0 bg-[#EDF0FD] text-[#000B7F] hover:bg-[#C2CDFF]';
                b.setAttribute('aria-selected', 'false');
            });
            btnEl.className = 'chat-tag-btn px-3.5 py-1.5 min-h-[36px] rounded-full font-label-sm text-[12px] font-semibold shrink-0 bg-[#000B7F] text-[#FFFFFF]';
            btnEl.setAttribute('aria-selected', 'true');
            renderChat();
        };

        document.getElementById('communityChatForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            const input = document.getElementById('chatMessageInput');
            const tag = document.getElementById('chatRoleTag')?.value || 'Proyek & Lomba';
            const text = (input?.value || '').trim();
            if (!text) return;

            const now = new Date();
            const time = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
            messages.unshift({ id: 'm-' + Date.now(), handle: currentHandle, tag, text, time, likes: 0, liked: false, replies: [] });
            saveMessages();
            if (input) input.value = '';
            renderChat();
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') toggleCreateTeamModal(false);
        });

        renderChat();
    })();
</script>
@endsection
