@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | CampusQuest')

@section('content')
@php
    $studentName = $student->name ?? 'Nathasya Yuan Maharani';
    $firstName = explode(' ', $studentName)[0];
    $currentXp = $student->xp ?? 1950;
    $currentLevel = $student->level ?? 8;
    $nextLevelXp = 2500;
    $progressPercent = min(100, (int) round(($currentXp / $nextLevelXp) * 100));
    $remainingXp = max(0, $nextLevelXp - $currentXp);
    $earnedBadges = $student ? $student->badges : collect();
@endphp

<div class="flex flex-col w-full space-y-6">
    <section class="bg-surface-card rounded-[28px] p-6 sm:p-8 border border-border-subtle space-y-5">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h1 class="font-headline-lg text-headline-lg text-text-primary tracking-tight">
                    Halo, {{ $firstName }}
                </h1>
                <p class="font-body-md text-body-md text-text-muted">
                    {{ $student->faculty ?? 'Fakultas Informatika' }} • Level {{ $currentLevel }} ({{ number_format($remainingXp) }} XP menuju Level {{ $currentLevel + 1 }})
                </p>
            </div>
            <div class="shrink-0">
                <a class="group relative overflow-hidden inline-flex items-center gap-2 pl-10 pr-6 py-3 min-h-[48px] rounded-[50px] bg-secondary-container hover:bg-[#38AEFF] text-[#091128] font-label-lg text-label-lg transition-colors" href="{{ route('missions.index') }}">
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-5 h-10 rounded-r-full bg-primary group-hover:w-6 transition-all" aria-hidden="true"></span>
                    <span>Buka Katalog Misi</span>
                </a>
            </div>
        </div>

        <div class="pt-4 border-t border-border-subtle/60 space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2 text-label-md font-label-md">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary font-semibold text-label-sm whitespace-nowrap shrink-0">Lv. {{ $currentLevel }}</span>
                    <span class="text-text-primary font-semibold">{{ number_format($currentXp) }} / {{ number_format($nextLevelXp) }} XP</span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-container font-bold text-label-sm">
                    {{ $progressPercent }}%
                </span>
            </div>
            <div class="w-full h-2.5 bg-surface-container rounded-full overflow-hidden p-0.5" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres XP ke Level berikutnya">
                <div class="h-full rounded-full bg-gradient-to-r from-primary-container to-secondary transition-all duration-700 ease-out" style="width: {{ $progressPercent }}%;"></div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-5" aria-label="Ringkasan Capaian">
        <div class="bg-[#CBF36A] text-[#143D2D] rounded-[24px] p-6 flex items-center justify-between">
            <div>
                <span class="font-label-md text-label-md font-semibold">Peringkat</span>
                <div class="font-headline-xl text-[38px] font-semibold leading-tight mt-1">#{{ $studentRank }}</div>
            </div>
            <div class="w-11 h-11 rounded-full bg-[#A6D13E] text-[#143D2D] flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[22px]">leaderboard</span>
            </div>
        </div>

        <div class="bg-surface-card rounded-[24px] p-6 border border-border-subtle flex items-center justify-between">
            <div>
                <span class="font-label-md text-label-md text-text-muted">Misi Disetujui</span>
                <div class="font-headline-xl text-[36px] font-semibold text-text-primary leading-tight mt-1">{{ $totalApproved }}</div>
            </div>
            <div class="w-11 h-11 rounded-full bg-pastel-lavender-start text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[22px]">task_alt</span>
            </div>
        </div>

        <div class="bg-surface-card rounded-[24px] p-6 border border-border-subtle flex items-center justify-between">
            <div>
                <span class="font-label-md text-label-md text-text-muted">Badge Diraih</span>
                <div class="font-headline-xl text-[36px] font-semibold text-text-primary leading-tight mt-1">
                    {{ $earnedBadges->count() }}<span class="text-[18px] text-text-muted font-normal"> / {{ $allBadges->count() }}</span>
                </div>
            </div>
            <div class="w-11 h-11 rounded-full bg-[#FEF9E7] text-badge-gold flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[22px]">military_tech</span>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" id="active-quests">
        <div class="lg:col-span-7 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="font-headline-md text-headline-md text-text-primary">Misi Prioritas</h2>
                <a class="font-label-md text-label-md text-primary hover:underline inline-flex items-center gap-1 min-h-[44px] px-2" href="{{ route('missions.index') }}">
                    Semua Misi <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="flex flex-col gap-4 flex-1">
                @forelse($activeMissions as $mission)
                    <article class="bg-surface-card rounded-[24px] p-5 sm:p-6 border border-border-subtle hover:border-primary transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4 flex-1">
                        <div class="space-y-2 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-3 py-0.5 rounded-full bg-[#FFF0D9] text-[#5C3400] font-label-sm text-label-sm font-semibold">
                                    {{ $mission->category }}
                                </span>
                                <span class="px-3 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-container font-label-sm text-label-sm font-bold">
                                    +{{ $mission->xp_reward }} XP
                                </span>
                            </div>
                            <h3 class="font-headline-sm text-headline-sm text-text-primary leading-snug">
                                {{ $mission->title }}
                            </h3>
                            <p class="font-body-sm text-body-sm text-text-muted">
                                {{ $mission->location }} • Batas {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                            </p>
                        </div>
                        <a href="{{ route('submissions.index') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-full bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors shrink-0 self-start sm:self-center">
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
                    <h2 class="font-headline-sm text-headline-sm text-text-primary">Koleksi Badge</h2>
                    <a class="font-label-sm text-label-sm text-primary hover:underline min-h-[44px] inline-flex items-center px-2" href="{{ route('portfolio.index') }}">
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
                </div>
            </div>
        </div>
    </div>

    <x-gamification.rank-journey :currentXp="$currentXp" :currentLevel="$currentLevel" />
</div>
@endsection
