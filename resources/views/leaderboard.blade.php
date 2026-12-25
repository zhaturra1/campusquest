@extends('layouts.app')

@section('title', 'Leaderboard | CampusQuest')

@section('content')
@php
    $initials = fn (string $name) => collect(explode(' ', $name))
        ->filter()
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');

    $badgeSvgMap = [
        'Pemula Kampus' => '/images/badges/badge-campus-pioneer.svg',
        'Aktif Seminar' => '/images/badges/badge-academic-maestro.svg',
        'Social Warrior' => '/images/badges/badge-social-warrior.svg',
        'Juara Lomba' => '/images/badges/badge-hackathon-champion.svg',
    ];

    // Order top entries into a centered pyramid (#1 tallest in middle): [4, 2, 1, 3, 5] or [2, 1, 3]
    $buildPyramid = function ($collection) {
        $items = $collection->take(5)->values();
        $count = $items->count();
        if ($count >= 5) {
            $slots = [
                ['rank' => 4, 'item' => $items[3], 'height' => 'min-h-[155px]', 'avatar' => 'w-14 h-14 text-[16px]'],
                ['rank' => 2, 'item' => $items[1], 'height' => 'min-h-[210px]', 'avatar' => 'w-16 h-16 text-[18px]'],
                ['rank' => 1, 'item' => $items[0], 'height' => 'min-h-[260px]', 'avatar' => 'w-20 h-20 text-[22px]'],
                ['rank' => 3, 'item' => $items[2], 'height' => 'min-h-[185px]', 'avatar' => 'w-16 h-16 text-[18px]'],
                ['rank' => 5, 'item' => $items[4], 'height' => 'min-h-[140px]', 'avatar' => 'w-14 h-14 text-[16px]'],
            ];
        } elseif ($count === 4) {
            $slots = [
                ['rank' => 4, 'item' => $items[3], 'height' => 'min-h-[155px]', 'avatar' => 'w-14 h-14 text-[16px]'],
                ['rank' => 2, 'item' => $items[1], 'height' => 'min-h-[210px]', 'avatar' => 'w-16 h-16 text-[18px]'],
                ['rank' => 1, 'item' => $items[0], 'height' => 'min-h-[260px]', 'avatar' => 'w-20 h-20 text-[22px]'],
                ['rank' => 3, 'item' => $items[2], 'height' => 'min-h-[185px]', 'avatar' => 'w-16 h-16 text-[18px]'],
            ];
        } elseif ($count === 3) {
            $slots = [
                ['rank' => 2, 'item' => $items[1], 'height' => 'min-h-[210px]', 'avatar' => 'w-16 h-16 text-[18px]'],
                ['rank' => 1, 'item' => $items[0], 'height' => 'min-h-[260px]', 'avatar' => 'w-20 h-20 text-[22px]'],
                ['rank' => 3, 'item' => $items[2], 'height' => 'min-h-[185px]', 'avatar' => 'w-16 h-16 text-[18px]'],
            ];
        } elseif ($count === 2) {
            $slots = [
                ['rank' => 2, 'item' => $items[1], 'height' => 'min-h-[205px]', 'avatar' => 'w-16 h-16 text-[18px]'],
                ['rank' => 1, 'item' => $items[0], 'height' => 'min-h-[260px]', 'avatar' => 'w-20 h-20 text-[22px]'],
            ];
        } else {
            $slots = $items->map(fn ($item, $i) => [
                'rank' => $i + 1,
                'item' => $item,
                'height' => 'min-h-[240px]',
                'avatar' => 'w-20 h-20 text-[22px]',
            ])->all();
        }

        return $slots;
    };

    $playerPyramid = $buildPyramid($players);
    $facultyPyramid = $buildPyramid($faculties);
    $teamPyramid = $buildPyramid($teams);

    $avatarPalette = [
        1 => 'bg-[#000B7F] text-[#CBF36A] ring-4 ring-[#CBF36A]',
        2 => 'bg-[#0096FF] text-[#091128] ring-4 ring-white',
        3 => 'bg-[#FFF0D9] text-[#5C3400] ring-4 ring-white',
        4 => 'bg-[#C2CDFF] text-[#000B7F] ring-4 ring-white',
        5 => 'bg-[#EDF0FD] text-[#0047BB] ring-4 ring-white',
    ];

    $myProgress = ($myPlayer && $abovePlayer && $abovePlayer->xp > 0)
        ? min(96, max(12, (int) round(($myPlayer->xp / $abovePlayer->xp) * 100)))
        : 100;
@endphp

<div class="flex flex-col w-full gap-6 pb-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-text-primary tracking-tight">Leaderboard</h1>
            <p class="font-body-md text-body-md text-text-muted mt-0.5">Peringkat XP mahasiswa, fakultas, dan kelompok.</p>
        </div>

        <div class="inline-flex items-center p-1 rounded-full bg-[#EDF0FD] border border-[#C2CDFF] self-start sm:self-auto" role="tablist" aria-label="Pilih Tampilan Klasemen">
            <button type="button" role="tab" aria-selected="true" aria-controls="panel-mahasiswa" id="tab-mahasiswa"
                onclick="switchLeaderboardTab('mahasiswa')"
                class="lb-tab px-4 sm:px-5 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-[#000B7F] text-[#FFFFFF]">
                Mahasiswa
            </button>
            <button type="button" role="tab" aria-selected="false" aria-controls="panel-fakultas" id="tab-fakultas"
                onclick="switchLeaderboardTab('fakultas')"
                class="lb-tab px-4 sm:px-5 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-transparent text-[#000B7F] hover:bg-white/70">
                Fakultas
            </button>
            <button type="button" role="tab" aria-selected="false" aria-controls="panel-kelompok" id="tab-kelompok"
                onclick="switchLeaderboardTab('kelompok')"
                class="lb-tab px-4 sm:px-5 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-transparent text-[#000B7F] hover:bg-white/70">
                Kelompok
            </button>
        </div>
    </div>

    @if($myPlayer)
        <section aria-label="Posisi Peringkat Saya" class="rounded-[24px] bg-[#000B7F] text-white p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-12 h-12 rounded-2xl bg-[#CBF36A] text-[#143D2D] flex items-center justify-center font-headline-md text-headline-md font-bold shrink-0">
                    #{{ $myRank }}
                </div>
                <div class="w-11 h-11 rounded-full bg-[#0096FF] text-[#091128] flex items-center justify-center font-label-lg text-label-lg font-bold shrink-0" aria-hidden="true">
                    {{ $initials($myPlayer->name) }}
                </div>
                <div class="min-w-0">
                    <p class="font-label-sm text-[11px] uppercase tracking-wider text-[#C2CDFF] font-semibold">Posisi Anda</p>
                    <p class="font-headline-sm text-headline-sm text-white truncate">{{ $myPlayer->name }}</p>
                    <p class="font-body-sm text-body-sm text-[#C2CDFF] truncate">{{ $myPlayer->faculty }}</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-4 md:min-w-[280px]">
                <div class="flex-1 space-y-1.5">
                    <div class="flex items-center justify-between gap-3 text-[12px]">
                        <span class="text-[#C2CDFF] font-medium">
                            @if($abovePlayer)
                                +{{ number_format($xpToNext) }} XP ke #{{ $myRank - 1 }}
                            @else
                                Puncak klasemen saat ini
                            @endif
                        </span>
                        <span class="font-bold text-[#CBF36A]">{{ number_format($myPlayer->xp) }} XP</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-white/15 overflow-hidden" aria-hidden="true">
                        <div class="h-full rounded-full bg-[#CBF36A]" style="width: {{ $myProgress }}%"></div>
                    </div>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-white/10 text-white font-label-sm text-label-sm font-semibold self-start sm:self-center shrink-0">
                    Level {{ $myPlayer->level }}
                </span>
            </div>
        </section>
    @endif

    <div id="panel-mahasiswa" role="tabpanel" aria-labelledby="tab-mahasiswa">
        <div class="rounded-[28px] bg-gradient-to-b from-[#EDF0FD] via-[#F4F6FF] to-white border border-[#C2CDFF]/70 px-4 sm:px-6 pt-8 pb-0 overflow-x-auto">
            <div class="flex items-end justify-center gap-3 sm:gap-4 min-w-[680px]">
                @foreach($playerPyramid as $slot)
                    @php
                        $p = $slot['item'];
                        $rank = $slot['rank'];
                        $isFirst = $rank === 1;
                    @endphp
                    <div class="flex-1 max-w-[190px] flex flex-col items-center">
                        <div class="mb-2.5 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $isFirst ? 'bg-[#CBF36A] text-[#143D2D]' : 'bg-white text-[#000B7F] border border-[#C2CDFF]/60' }} font-label-sm text-[12px] font-bold shadow-xs">
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">bolt</span>
                            <span>{{ number_format($p->xp) }}</span>
                        </div>

                        <div class="{{ $slot['avatar'] }} rounded-full {{ $avatarPalette[$rank] ?? $avatarPalette[5] }} flex items-center justify-center font-headline-md font-bold shadow-md relative z-10 -mb-8 shrink-0" aria-hidden="true">
                            {{ $initials($p->name) }}
                        </div>

                        <div class="w-full {{ $slot['height'] }} rounded-t-[24px] {{ $isFirst ? 'bg-[#0047BB] text-white shadow-[0_-8px_28px_rgba(0,11,127,0.16)]' : 'bg-white/95 text-text-primary border-x border-t border-[#C2CDFF]/60' }} pt-11 px-3 pb-5 flex flex-col items-center text-center justify-between gap-2">
                            <div class="space-y-0.5 w-full">
                                <p class="font-label-sm text-[11px] font-bold uppercase tracking-wider {{ $isFirst ? 'text-[#CBF36A]' : 'text-[#0047BB]' }}">
                                    #{{ $rank }} &bull; Level {{ $p->level }}
                                </p>
                                <h2 class="font-headline-sm text-[14px] leading-snug font-bold {{ $isFirst ? 'text-white' : 'text-text-primary' }} line-clamp-2">
                                    {{ $p->name }}
                                </h2>
                                <p class="font-body-sm text-[11px] {{ $isFirst ? 'text-[#C2CDFF]' : 'text-text-muted' }} truncate">
                                    {{ $p->faculty }}
                                </p>
                            </div>

                            @if($p->badges->isNotEmpty())
                                <div class="flex items-center justify-center flex-wrap gap-1 pt-1" aria-label="Badge {{ $p->name }}">
                                    @foreach($p->badges->take(4) as $badge)
                                        @php
                                            $svgPath = $badgeSvgMap[$badge->name] ?? '/images/badges/badge-campus-pioneer.svg';
                                        @endphp
                                        <span title="{{ $badge->name }}" class="w-7 h-7 rounded-full {{ $isFirst ? 'bg-white/15 ring-1 ring-white/25' : 'bg-[#EDF0FD] ring-1 ring-[#C2CDFF]/60' }} p-1 inline-flex items-center justify-center">
                                            <img src="{{ asset($svgPath) }}" alt="{{ $badge->name }}" width="18" height="18" class="w-4 h-4 object-contain"/>
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div id="panel-fakultas" role="tabpanel" aria-labelledby="tab-fakultas" class="hidden">
        <div class="rounded-[28px] bg-gradient-to-b from-[#EDF0FD] via-[#F4F6FF] to-white border border-[#C2CDFF]/70 px-4 sm:px-6 pt-8 pb-0 overflow-x-auto">
            <div class="flex items-end justify-center gap-3 sm:gap-4 min-w-[680px]">
                @foreach($facultyPyramid as $slot)
                    @php
                        $fac = $slot['item'];
                        $rank = $slot['rank'];
                        $isFirst = $rank === 1;
                    @endphp
                    <div class="flex-1 max-w-[190px] flex flex-col items-center">
                        <div class="mb-2.5 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $isFirst ? 'bg-[#CBF36A] text-[#143D2D]' : 'bg-white text-[#000B7F] border border-[#C2CDFF]/60' }} font-label-sm text-[12px] font-bold shadow-xs">
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">bolt</span>
                            <span>{{ number_format($fac['total_xp']) }}</span>
                        </div>

                        <div class="{{ $slot['avatar'] }} rounded-full {{ $avatarPalette[$rank] ?? $avatarPalette[5] }} flex items-center justify-center shadow-md relative z-10 -mb-8 shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined {{ $isFirst ? 'text-[30px]' : 'text-[24px]' }}">{{ $isFirst ? 'workspace_premium' : 'school' }}</span>
                        </div>

                        <div class="w-full {{ $slot['height'] }} rounded-t-[24px] {{ $isFirst ? 'bg-[#0047BB] text-white shadow-[0_-8px_28px_rgba(0,11,127,0.16)]' : 'bg-white/95 text-text-primary border-x border-t border-[#C2CDFF]/60' }} pt-11 px-3 pb-5 flex flex-col items-center text-center justify-between gap-2">
                            <div class="space-y-1 w-full">
                                <p class="font-label-sm text-[11px] font-bold uppercase tracking-wider {{ $isFirst ? 'text-[#CBF36A]' : 'text-[#0047BB]' }}">
                                    Peringkat #{{ $rank }}
                                </p>
                                <h2 class="font-headline-sm text-[14px] leading-snug font-bold {{ $isFirst ? 'text-white' : 'text-text-primary' }}">
                                    {{ $fac['name'] }}
                                </h2>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full {{ $isFirst ? 'bg-white/15 text-white' : 'bg-[#FFF0D9] text-[#5C3400]' }} font-label-sm text-[11px] font-semibold">
                                {{ $fac['student_count'] }} mhs
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div id="panel-kelompok" role="tabpanel" aria-labelledby="tab-kelompok" class="hidden">
        <div class="rounded-[28px] bg-gradient-to-b from-[#EDF0FD] via-[#F4F6FF] to-white border border-[#C2CDFF]/70 px-4 sm:px-6 pt-8 pb-0 overflow-x-auto">
            <div class="flex items-end justify-center gap-4 min-w-[460px]">
                @forelse($teamPyramid as $slot)
                    @php
                        $team = $slot['item'];
                        $rank = $slot['rank'];
                        $isFirst = $rank === 1;
                    @endphp
                    <div class="flex-1 max-w-[220px] flex flex-col items-center">
                        <div class="mb-2.5 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $isFirst ? 'bg-[#CBF36A] text-[#143D2D]' : 'bg-white text-[#000B7F] border border-[#C2CDFF]/60' }} font-label-sm text-[12px] font-bold shadow-xs">
                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">bolt</span>
                            <span>{{ number_format($team->total_xp) }}</span>
                        </div>

                        <div class="{{ $slot['avatar'] }} rounded-full {{ $avatarPalette[$rank] ?? $avatarPalette[5] }} flex items-center justify-center shadow-md relative z-10 -mb-8 shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined {{ $isFirst ? 'text-[30px]' : 'text-[24px]' }}">groups</span>
                        </div>

                        <div class="w-full {{ $slot['height'] }} rounded-t-[24px] {{ $isFirst ? 'bg-[#0047BB] text-white shadow-[0_-8px_28px_rgba(0,11,127,0.16)]' : 'bg-white/95 text-text-primary border-x border-t border-[#C2CDFF]/60' }} pt-11 px-4 pb-5 flex flex-col items-center text-center justify-between gap-2">
                            <div class="space-y-1 w-full">
                                <p class="font-label-sm text-[11px] font-bold uppercase tracking-wider {{ $isFirst ? 'text-[#CBF36A]' : 'text-[#0047BB]' }}">
                                    Peringkat #{{ $rank }}
                                </p>
                                <h2 class="font-headline-sm text-[15px] leading-snug font-bold {{ $isFirst ? 'text-white' : 'text-text-primary' }}">
                                    {{ $team->name }}
                                </h2>
                                <p class="font-body-sm text-[11px] {{ $isFirst ? 'text-[#C2CDFF]' : 'text-text-muted' }} line-clamp-2">
                                    {{ $team->quest_target }}
                                </p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full {{ $isFirst ? 'bg-white/15 text-white' : 'bg-[#EDF0FD] text-[#000B7F]' }} font-label-sm text-[11px] font-semibold">
                                {{ $team->members_count }} anggota
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="py-12 text-center text-text-muted font-body-md text-body-md">Belum ada data kelompok.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($recentWins->isNotEmpty())
        <section aria-label="Prestasi Terbaru Mahasiswa" class="space-y-3 pt-1">
            <div class="flex items-center justify-between">
                <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Prestasi Terbaru</h2>
                <span class="font-label-sm text-label-sm text-text-muted">Pencapaian terverifikasi</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($recentWins as $win)
                    <article class="bg-surface-card border border-border-subtle rounded-[20px] p-4 flex flex-col justify-between gap-3">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#FFF0D9] text-[#5C3400] font-label-sm text-[11px] font-semibold">
                                    {{ $win->mission->category ?? 'Prestasi' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-[11px] font-bold">
                                    +{{ $win->mission->xp_reward ?? 0 }} XP
                                </span>
                            </div>
                            <h3 class="font-label-lg text-[14px] leading-snug text-text-primary font-semibold line-clamp-2">
                                {{ $win->mission->title ?? 'Pencapaian Kampus' }}
                            </h3>
                        </div>
                        <div class="flex items-center gap-2.5 pt-2 border-t border-border-subtle">
                            <div class="w-8 h-8 rounded-full bg-[#EDF0FD] text-[#000B7F] flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0" aria-hidden="true">
                                {{ $initials($win->user->name ?? 'CQ') }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-label-sm text-[12px] text-text-primary font-semibold truncate">{{ $win->user->name ?? 'Mahasiswa' }}</p>
                                <p class="font-body-sm text-[11px] text-text-muted truncate">{{ $win->user->faculty ?? 'Telkom University' }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>

<script>
    function switchLeaderboardTab(tab) {
        const tabs = ['mahasiswa', 'fakultas', 'kelompok'];
        const activeClass = 'lb-tab px-4 sm:px-5 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-[#000B7F] text-[#FFFFFF]';
        const idleClass = 'lb-tab px-4 sm:px-5 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-transparent text-[#000B7F] hover:bg-white/70';

        tabs.forEach(name => {
            const isActive = name === tab;
            const btn = document.getElementById('tab-' + name);
            const panel = document.getElementById('panel-' + name);
            if (btn) {
                btn.className = isActive ? activeClass : idleClass;
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            }
            if (panel) {
                panel.classList.toggle('hidden', !isActive);
            }
        });
    }
</script>
@endsection
