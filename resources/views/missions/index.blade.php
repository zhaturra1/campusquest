@extends('layouts.app')

@section('title', 'Katalog Quest | CampusQuest')

@section('content')
@php
    $categories = $missions->pluck('category')->unique()->values();
@endphp

<div class="flex flex-col w-full space-y-6 pb-12">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-text-primary tracking-tight">Katalog Quest</h1>
            <p class="font-body-md text-body-md text-text-muted mt-0.5">
                Daftar kegiatan mitra kampus atau ajukan bukti partisipasi untuk klaim XP.
            </p>
        </div>

        <div class="relative w-full lg:w-80">
            <label for="searchInput" class="sr-only">Cari kegiatan atau mitra</label>
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted text-[20px]" aria-hidden="true">search</span>
            <input class="w-full pl-11 pr-4 py-2.5 min-h-[44px] bg-surface-card border border-border-subtle text-text-primary placeholder:text-text-muted rounded-full font-body-md text-body-md focus:ring-2 focus:ring-primary transition-all" id="searchInput" value="{{ request('q') }}" oninput="filterMissions()" placeholder="Cari kegiatan atau mitra..." type="search"/>
        </div>
    </div>

    @if(session('success'))
        <div role="alert" class="p-4 rounded-2xl bg-badge-emerald/15 border border-badge-emerald/30 text-badge-emerald font-label-md text-label-md flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex items-center gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Filter Kategori Quest">
        <button type="button" role="tab" aria-selected="true" onclick="selectCategoryPill('all', this)" class="mission-cat-pill px-5 py-2.5 min-h-[44px] rounded-full bg-primary-container text-on-primary-container font-label-md text-label-md flex-shrink-0 transition-colors">
            Semua ({{ $missions->count() }})
        </button>
        @foreach($categories as $cat)
            <button type="button" role="tab" aria-selected="false" onclick="selectCategoryPill('{{ $cat }}', this)" class="mission-cat-pill px-5 py-2.5 min-h-[44px] rounded-full bg-surface-card border border-border-subtle hover:bg-pastel-lavender-start text-on-surface-variant font-label-md text-label-md flex-shrink-0 transition-colors">
                {{ $cat }} ({{ $missions->where('category', $cat)->count() }})
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="missionsGrid">
        @forelse($missions as $mission)
            @php
                $registerHref = $mission->isExternalRegistration()
                    ? $mission->registration_url
                    : route('missions.register', $mission);
            @endphp
            <article class="mission-card bg-surface-card rounded-[24px] border border-border-subtle hover:border-primary overflow-hidden flex flex-col justify-between transition-colors group" data-category="{{ $mission->category }}">
                <div>
                    <div class="relative aspect-[16/9] bg-pastel-lavender-start overflow-hidden">
                        <img src="{{ asset($mission->resolvedImagePath()) }}"
                             alt="{{ $mission->title }}"
                             width="640"
                             height="360"
                             loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                             @if($loop->first) fetchpriority="high" @endif
                             class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"/>
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#FFF0D9] text-[#5C3400] font-label-sm text-label-sm font-semibold">
                            {{ $mission->category }}
                        </span>
                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-label-sm font-bold">
                            +{{ $mission->xp_reward }} XP
                        </span>
                    </div>

                    <div class="p-5 space-y-2">
                        <p class="font-label-sm text-label-sm text-primary font-semibold truncate">
                            {{ $mission->resolvedPartnerName() }}
                        </p>
                        <h2 class="font-headline-sm text-[17px] leading-snug text-text-primary group-hover:text-primary transition-colors">
                            {{ $mission->title }}
                        </h2>
                        <p class="font-body-sm text-body-sm text-text-muted">
                            Batas {{ \Carbon\Carbon::parse($mission->deadline)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-1 flex items-center gap-2.5">
                    <a href="{{ $registerHref }}"
                       @if($mission->isExternalRegistration()) target="_blank" rel="noopener noreferrer" @endif
                       class="group flex-1 py-2.5 px-4 min-h-[44px] rounded-full bg-secondary-container hover:bg-[#38AEFF] text-[#091128] font-label-md text-label-md font-semibold transition-colors inline-flex items-center justify-center gap-1.5">
                        <span>Ikuti Kegiatan</span>
                        <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">arrow_outward</span>
                    </a>
                    <a href="{{ route('submissions.index', ['mission_id' => $mission->id]) }}"
                       class="px-4 py-2.5 min-h-[44px] rounded-full border border-border-subtle hover:bg-pastel-lavender-start text-text-primary font-label-md text-label-md transition-colors shrink-0 inline-flex items-center justify-center">
                        Ajukan Bukti
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface-card border border-border-subtle rounded-[24px] p-10 text-center space-y-2">
                <span class="material-symbols-outlined text-[36px] text-text-muted" aria-hidden="true">inbox</span>
                <h2 class="font-headline-sm text-headline-sm text-text-primary">Belum Ada Kegiatan</h2>
                <p class="font-body-sm text-body-sm text-text-muted">Belum ada kegiatan yang dibuka pada semester ini.</p>
            </div>
        @endforelse
    </div>

    <div id="emptySearchState" class="hidden bg-surface-card border border-border-subtle rounded-[24px] p-10 text-center space-y-2">
        <span class="material-symbols-outlined text-[36px] text-text-muted" aria-hidden="true">search_off</span>
        <h2 class="font-headline-sm text-headline-sm text-text-primary">Kegiatan Tidak Ditemukan</h2>
        <p class="font-body-sm text-body-sm text-text-muted">Coba kata kunci atau kategori lainnya.</p>
    </div>

    <script>
        let activeCategory = 'all';

        function selectCategoryPill(cat, btnElement) {
            activeCategory = cat;
            document.querySelectorAll('.mission-cat-pill').forEach(btn => {
                btn.className = 'mission-cat-pill px-5 py-2.5 min-h-[44px] rounded-full bg-surface-card border border-border-subtle hover:bg-pastel-lavender-start text-on-surface-variant font-label-md text-label-md flex-shrink-0 transition-colors';
                btn.setAttribute('aria-selected', 'false');
            });
            btnElement.className = 'mission-cat-pill px-5 py-2.5 min-h-[44px] rounded-full bg-primary-container text-on-primary-container font-label-md text-label-md flex-shrink-0 transition-colors';
            btnElement.setAttribute('aria-selected', 'true');
            filterMissions();
        }

        function filterMissions() {
            const query = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.mission-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const text = card.innerText.toLowerCase();
                const cat = card.getAttribute('data-category');
                const show = (!query || text.includes(query)) && (activeCategory === 'all' || cat === activeCategory);
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const emptyState = document.getElementById('emptySearchState');
            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (document.getElementById('searchInput')?.value) {
                filterMissions();
            }
        });
    </script>
</div>
@endsection
