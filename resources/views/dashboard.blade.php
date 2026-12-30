@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | CampusQuest')

@section('content')
@php
    $studentName = $student->name ?? 'Nathasya Yuan Maharani';
    $firstName = explode(' ', $studentName)[0];
    $currentXp = $student->xp ?? 1950;
    $currentLevel = $student->level ?? 8;
    $earnedBadges = $student ? $student->badges : collect();
@endphp

<div class="flex flex-col w-full space-y-6 pb-10">
    <section class="rounded-[28px] bg-gradient-to-br from-[#000B7F] via-[#002B9E] to-[#0047BB] text-white p-6 sm:p-8 space-y-5 shadow-[0_14px_34px_rgba(0,11,127,0.16)]">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#CBF36A] font-label-sm text-[12px] font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#CBF36A] animate-pulse"></span>
                    <span>{{ $student->faculty ?? 'Fakultas Informatika' }} &bull; Level {{ $currentLevel }}</span>
                </div>
                <h1 class="font-headline-xl text-[28px] sm:text-[34px] leading-tight font-extrabold text-white tracking-tight">
                    Halo, {{ $firstName }}!
                </h1>
                <p class="font-body-md text-body-md text-[#C2CDFF]">
                    @if($nextLevelXp)
                        Kurang <strong class="text-[#CBF36A]">{{ number_format($remainingXp) }} XP</strong> lagi untuk naik ke Level {{ $currentLevel + 1 }}.
                    @else
                        Kamu sudah di level tertinggi.
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a class="inline-flex items-center justify-center gap-2 px-5 py-3 min-h-[44px] rounded-full bg-[#0096FF] hover:bg-[#38AEFF] text-[#091128] font-label-md text-label-md font-bold transition-colors" href="{{ route('missions.index') }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">explore</span>
                    <span>Katalog Quest</span>
                </a>
                <a class="inline-flex items-center justify-center gap-2 px-5 py-3 min-h-[44px] rounded-full bg-white/15 hover:bg-white/25 text-white font-label-md text-label-md font-semibold transition-colors" href="{{ route('submissions.index') }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">upload_file</span>
                    <span>Ajukan Bukti</span>
                </a>
            </div>
        </div>

        <div class="pt-4 border-t border-white/15 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2 text-label-md font-label-md">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#CBF36A] text-[#143D2D] font-bold text-label-sm whitespace-nowrap shrink-0">Lv. {{ $currentLevel }}</span>
                    <span class="text-white font-semibold">{{ number_format($currentXp) }}{{ $nextLevelXp ? ' / '.number_format($nextLevelXp) : '' }} XP</span>
                </div>
                <span class="font-label-sm text-label-sm font-bold text-[#CBF36A]">
                    {{ $progressPercent }}%
                </span>
            </div>
            <div class="w-full h-3 bg-white/15 rounded-full overflow-hidden p-0.5" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres XP ke Level berikutnya">
                <div class="h-full rounded-full bg-[#CBF36A] transition-all duration-700 ease-out" style="width: {{ $progressPercent }}%;"></div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-5" aria-label="Ringkasan Capaian">
        <a href="{{ route('leaderboard') }}" class="group bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] rounded-[24px] p-6 flex items-center justify-between transition-colors">
            <div>
                <span class="font-label-md text-label-md font-semibold">Peringkat Kampus</span>
                <div class="font-headline-xl text-[38px] font-bold leading-tight mt-1">#{{ $studentRank }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#143D2D]/10 text-[#143D2D] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform" aria-hidden="true">
                <span class="material-symbols-outlined text-[24px]">emoji_events</span>
            </div>
        </a>

        <a href="{{ route('submissions.index') }}" class="group bg-[#EDF0FD] hover:bg-[#E1E7FC] text-[#000B7F] border border-[#C2CDFF] rounded-[24px] p-6 flex items-center justify-between transition-colors">
            <div>
                <span class="font-label-md text-label-md font-semibold text-[#0047BB]">Misi Disetujui</span>
                <div class="font-headline-xl text-[36px] font-bold leading-tight mt-1">{{ $totalApproved }}</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#0096FF] text-[#091128] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform" aria-hidden="true">
                <span class="material-symbols-outlined text-[24px]">task_alt</span>
            </div>
        </a>

        <a href="{{ route('portfolio.index') }}" class="group bg-[#FFF0D9] hover:bg-[#FCE5C2] text-[#5C3400] border border-[#F2D3A0] rounded-[24px] p-6 flex items-center justify-between transition-colors">
            <div>
                <span class="font-label-md text-label-md font-semibold">Badge Diraih</span>
                <div class="font-headline-xl text-[36px] font-bold leading-tight mt-1">
                    {{ $earnedBadges->count() }}<span class="text-[18px] opacity-70 font-semibold"> / {{ $allBadges->count() }}</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#5C3400]/10 text-[#5C3400] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform" aria-hidden="true">
                <span class="material-symbols-outlined text-[24px]">military_tech</span>
            </div>
        </a>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" id="active-quests">
        <div class="lg:col-span-7 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-headline-md text-headline-md text-[#000B7F]">Misi Prioritas</h2>
                <a class="font-label-md text-label-md text-[#0047BB] hover:underline inline-flex items-center gap-1 min-h-[44px] px-2 font-semibold" href="{{ route('missions.index') }}">
                    Semua Misi <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="flex flex-col gap-4 flex-1">
                @forelse($activeMissions as $mission)
                    <article class="bg-surface-card rounded-[24px] p-4 sm:p-5 border border-border-subtle hover:border-[#0047BB] transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4 flex-1">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="{{ asset($mission->resolvedImagePath()) }}"
                                 alt="{{ $mission->title }}"
                                 width="96"
                                 height="64"
                                 class="w-24 h-16 rounded-2xl object-cover shrink-0 bg-[#EDF0FD] hidden sm:block"/>
                            <div class="space-y-1.5 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFF0D9] text-[#5C3400] font-label-sm text-[11px] font-semibold">
                                        {{ $mission->category }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-[11px] font-bold">
                                        +{{ $mission->xp_reward }} XP
                                    </span>
                                </div>
                                <h3 class="font-headline-sm text-[16px] text-text-primary leading-snug font-bold truncate">
                                    {{ $mission->title }}
                                </h3>
                                <p class="font-body-sm text-[12.5px] text-text-muted truncate">
                                    {{ $mission->resolvedPartnerName() }} &bull; Batas {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('submissions.index', ['mission_id' => $mission->id]) }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-md text-label-md font-semibold transition-colors shrink-0 self-start sm:self-center">
                            Ajukan Bukti
                        </a>
                    </article>
                @empty
                    <div class="bg-surface-card rounded-[24px] p-8 text-center border border-border-subtle space-y-2">
                        <span class="material-symbols-outlined text-[32px] text-text-muted" aria-hidden="true">inbox</span>
                        <p class="font-label-md text-label-md text-text-primary">Belum ada misi aktif semester ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 flex flex-col">
            <div class="bg-surface-card rounded-[24px] p-5 sm:p-6 border border-border-subtle flex flex-col gap-4 h-full">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Koleksi Badge</h2>
                    <a class="font-label-sm text-label-sm text-[#0047BB] hover:underline min-h-[44px] inline-flex items-center px-2 font-semibold" href="{{ route('portfolio.index') }}">
                        Lihat Portofolio
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-3 flex-1">
                    @forelse($allBadges as $badge)
                        @php
                            $hasBadge = $earnedBadges->contains('id', $badge->id);
                        @endphp
                        <x-gamification.badge-card
                            :name="$badge->name"
                            :description="$badge->description"
                            :xp="$badge->min_xp"
                            :earned="$hasBadge"
                            :compact="true"
                            :showStatus="false"
                        />
                    @empty
                        <div class="col-span-full p-4 text-center text-text-muted font-body-sm text-body-sm">
                            Belum ada data badge.
                        </div>
                    @endforelse
                    @if($earnedBadges->isNotEmpty())
                        <div class="pt-3 border-t border-border-subtle space-y-1" style="grid-column: 1 / -1">
                            <p class="font-label-md text-label-md font-semibold text-[#000B7F]">Tanggal perolehan</p>
                            @foreach($earnedBadges->sortByDesc('pivot.awarded_at') as $badge)
                                <p class="font-body-sm text-[12.5px] text-text-muted">
                                    {{ $badge->icon }} {{ $badge->name }}: {{ \Carbon\Carbon::parse($badge->pivot->awarded_at)->timezone('Asia/Jakarta')->format('d M Y') }}
                                </p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <section class="bg-surface-card rounded-[24px] p-5 sm:p-6 border border-border-subtle space-y-3">
        <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Riwayat XP</h2>
        @forelse($xpHistories as $history)
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-label-md text-label-md text-text-primary truncate">{{ $history->description }}</p>
                    <p class="font-body-sm text-[12.5px] text-text-muted">{{ $history->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</p>
                </div>
                <span class="font-label-md text-label-md font-bold text-[#143D2D] bg-[#CBF36A] rounded-full px-3 py-1 shrink-0">+{{ $history->amount }} XP</span>
            </div>
        @empty
            <p class="font-body-sm text-body-sm text-text-muted">Belum ada XP baru. Ajukan bukti kegiatan untuk mulai mengumpulkan.</p>
        @endforelse
    </section>
    <x-gamification.rank-journey :currentXp="$currentXp" :currentLevel="$currentLevel" />
</div>
@endsection
