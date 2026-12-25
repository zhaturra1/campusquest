@props([
    'name' => 'Social Warrior',
    'description' => null,
    'xp' => null,
    'earned' => true,
    'compact' => false,
    'showHaptic' => false,
    'showStatus' => null,
])

@php
    $catalog = [
        'Social Warrior' => [
            'tier' => 'TIER GOLD',
            'tierBg' => 'bg-[#fef9e7]',
            'tierText' => 'text-[#92400e]',
            'minXp' => 1000,
            'xpLabel' => '+1,200 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(246, 211, 101) 0%, rgb(253, 160, 133) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(246,211,101,0.4)]',
            'svg' => '/images/badges/badge-social-warrior.svg',
            'miniBg' => 'bg-[#fda085]',
            'miniSvg' => '/images/badges/mini-social-warrior.svg',
            'miniW' => 14,
            'miniH' => 14,
            'miniSize' => 'w-[14px] h-[14px]',
            'category' => 'Sosial & Pengabdian',
            'defaultDesc' => 'Selesaikan 5 Quest Pengabdian Masyarakat & Aksi Sosial',
        ],
        'Academic Maestro' => [
            'tier' => 'TIER PLATINUM',
            'tierBg' => 'bg-[#eef5ff]',
            'tierText' => 'text-[#000b7f]',
            'minXp' => 2500,
            'xpLabel' => '+2,500 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(0, 11, 127) 0%, rgb(0, 150, 255) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(0,71,187,0.3)]',
            'svg' => '/images/badges/badge-academic-maestro.svg',
            'miniBg' => 'bg-[#0047bb]',
            'miniSvg' => '/images/badges/mini-academic-maestro.svg',
            'miniW' => 14,
            'miniH' => 13,
            'miniSize' => 'w-[14px] h-[13px]',
            'category' => 'Akademik Murni',
            'defaultDesc' => 'Raih IPK > 3.75 & publikasikan karya ilmiah mahasiswa',
        ],
        'Campus Pioneer' => [
            'tier' => 'TIER SILVER',
            'tierBg' => 'bg-[#f1f3f4]',
            'tierText' => 'text-[#475569]',
            'minXp' => 100,
            'xpLabel' => '+600 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(161, 196, 253) 0%, rgb(194, 233, 251) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(161,196,253,0.4)]',
            'svg' => '/images/badges/badge-campus-pioneer.svg',
            'miniBg' => 'bg-[#005ba0]',
            'miniSvg' => '/images/badges/mini-campus-pioneer.svg',
            'miniW' => 13,
            'miniH' => 13,
            'miniSize' => 'w-[13px] h-[13px]',
            'category' => 'Onboarding & Misi',
            'defaultDesc' => 'Ikuti orientasi kampus & selesaikan misi pertama',
        ],
        'Hackathon Champion' => [
            'tier' => 'TIER PLATINUM',
            'tierBg' => 'bg-[#eef5ff]',
            'tierText' => 'text-[#000b7f]',
            'minXp' => 1500,
            'xpLabel' => '+3,000 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(0, 71, 187) 0%, rgb(203, 243, 106) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(0,71,187,0.28)]',
            'svg' => '/images/badges/badge-hackathon-champion.svg',
            'miniBg' => 'bg-[#000b7f]',
            'miniSvg' => '/images/badges/mini-hackathon-champion.svg',
            'miniW' => 13,
            'miniH' => 11,
            'miniSize' => 'w-[13px] h-[11px]',
            'category' => 'Kompetisi Teknologi',
            'defaultDesc' => 'Juara 1-3 kompetisi teknologi / karya ilmiah nasional',
        ],
        'Squad Leader' => [
            'tier' => 'TIER GOLD',
            'tierBg' => 'bg-[#fef9e7]',
            'tierText' => 'text-[#92400e]',
            'minXp' => 1500,
            'xpLabel' => '+1,500 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(246, 211, 101) 0%, rgb(253, 160, 133) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(246,211,101,0.4)]',
            'svg' => '/images/badges/badge-squad-leader.svg',
            'miniBg' => 'bg-[#b45309]',
            'miniSvg' => '/images/badges/mini-squad-leader.svg',
            'miniW' => 16,
            'miniH' => 8,
            'miniSize' => 'w-[16px] h-[8px]',
            'category' => 'Kolaborasi Tim',
            'defaultDesc' => 'Pimpin tim kolaborasi dan tuntaskan 3 Quest kelompok',
        ],
        'Green Campus Hero' => [
            'tier' => 'TIER SILVER',
            'tierBg' => 'bg-[#e8f8f5]',
            'tierText' => 'text-[#047857]',
            'minXp' => 800,
            'xpLabel' => '+800 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(67, 233, 123) 0%, rgb(56, 249, 215) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(67,233,123,0.4)]',
            'svg' => '/images/badges/badge-green-campus-hero.svg',
            'miniBg' => 'bg-[#047857]',
            'miniSvg' => '/images/badges/mini-green-campus-hero.svg',
            'miniW' => 11,
            'miniH' => 11,
            'miniSize' => 'w-[11px] h-[11px]',
            'category' => 'Keberlanjutan SDG',
            'defaultDesc' => 'Aksi penghijauan & pengurangan sampah plastik kampus',
        ],
        'Debate Orator' => [
            'tier' => 'TIER GOLD',
            'tierBg' => 'bg-[#fef9e7]',
            'tierText' => 'text-[#92400e]',
            'minXp' => 500,
            'xpLabel' => '+1,400 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(246, 211, 101) 0%, rgb(253, 160, 133) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(246,211,101,0.4)]',
            'svg' => '/images/badges/badge-debate-orator.svg',
            'miniBg' => 'bg-[#b45309]',
            'miniSvg' => '/images/badges/mini-debate-orator.svg',
            'miniW' => 15,
            'miniH' => 13,
            'miniSize' => 'w-[15px] h-[13px]',
            'category' => 'Komunikasi & Nalar',
            'defaultDesc' => 'Aktif pada kompetisi debat atau seminar nasional',
        ],
        'Fast Learner' => [
            'tier' => 'TIER BRONZE',
            'tierBg' => 'bg-[#fff7ed]',
            'tierText' => 'text-[#9a3412]',
            'minXp' => 500,
            'xpLabel' => '+500 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(255, 190, 118) 0%, rgb(240, 147, 43) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(240,147,43,0.4)]',
            'svg' => '/images/badges/badge-fast-learner.svg',
            'miniBg' => 'bg-[#c2410c]',
            'miniSvg' => '/images/badges/mini-fast-learner.svg',
            'miniW' => 13,
            'miniH' => 11,
            'miniSize' => 'w-[13px] h-[11px]',
            'category' => 'Skill & Sertifikasi',
            'defaultDesc' => 'Ajukan 3 sertifikat pelatihan kompetensi dalam 1 semester',
        ],
        'Organisational Dynamo' => [
            'tier' => 'TIER SILVER',
            'tierBg' => 'bg-[#f1f3f4]',
            'tierText' => 'text-[#475569]',
            'minXp' => 900,
            'xpLabel' => '+900 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(79, 172, 254) 0%, rgb(0, 242, 254) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(79,172,254,0.4)]',
            'svg' => '/images/badges/badge-organisational-dynamo.svg',
            'miniBg' => 'bg-[#0369a1]',
            'miniSvg' => '/images/badges/mini-organisational-dynamo.svg',
            'miniW' => 16,
            'miniH' => 15,
            'miniSize' => 'w-[16px] h-[15px]',
            'category' => 'Organisasi Mahasiswa',
            'defaultDesc' => 'Panitia inti kegiatan kemahasiswaan resmi kampus',
        ],
        'Peer Mentor' => [
            'tier' => 'TIER GOLD',
            'tierBg' => 'bg-[#fef9e7]',
            'tierText' => 'text-[#92400e]',
            'minXp' => 1200,
            'xpLabel' => '+1,200 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(246, 211, 101) 0%, rgb(253, 160, 133) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(246,211,101,0.4)]',
            'svg' => '/images/badges/badge-peer-mentor.svg',
            'miniBg' => 'bg-[#b45309]',
            'miniSvg' => '/images/badges/mini-peer-mentor.svg',
            'miniW' => 15,
            'miniH' => 13,
            'miniSize' => 'w-[15px] h-[13px]',
            'category' => 'Mentoring Mahasiswa',
            'defaultDesc' => 'Membimbing kelompok belajar mahasiswa junior',
        ],
        'Research Innovator' => [
            'tier' => 'TIER PLATINUM',
            'tierBg' => 'bg-[#eef5ff]',
            'tierText' => 'text-[#000b7f]',
            'minXp' => 2800,
            'xpLabel' => '+2,800 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(0, 11, 127) 0%, rgb(0, 150, 255) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(0,71,187,0.3)]',
            'svg' => '/images/badges/badge-research-innovator.svg',
            'miniBg' => 'bg-[#0047bb]',
            'miniSvg' => '/images/badges/mini-research-innovator.svg',
            'miniW' => 12,
            'miniH' => 12,
            'miniSize' => 'w-[12px] h-[12px]',
            'category' => 'Riset & Inovasi',
            'defaultDesc' => 'Terlibat aktif pada proposal PKM atau publikasi riset kampus',
        ],
        'Sports Legend' => [
            'tier' => 'TIER SILVER',
            'tierBg' => 'bg-[#f1f3f4]',
            'tierText' => 'text-[#475569]',
            'minXp' => 1000,
            'xpLabel' => '+1,000 XP',
            'ringGradient' => 'linear-gradient(45deg, rgb(255, 117, 140) 0%, rgb(255, 126, 179) 100%)',
            'ringShadow' => 'shadow-[0px_8px_20px_-4px_rgba(255,117,140,0.4)]',
            'svg' => '/images/badges/badge-sports-legend.svg',
            'miniBg' => 'bg-[#be123c]',
            'miniSvg' => '/images/badges/mini-sports-legend.svg',
            'miniW' => 13,
            'miniH' => 13,
            'miniSize' => 'w-[13px] h-[13px]',
            'category' => 'Olahraga & Atletik',
            'defaultDesc' => 'Peraih medali pada Pekan Olahraga Mahasiswa antar fakultas',
        ],
    ];

    $aliasMap = [
        'Pemula Kampus' => 'Campus Pioneer',
        'Aktif Seminar' => 'Debate Orator',
        'Social Warrior' => 'Social Warrior',
        'Juara Lomba' => 'Hackathon Champion',
    ];

    $resolvedKey = $aliasMap[$name] ?? (isset($catalog[$name]) ? $name : 'Social Warrior');
    $meta = $catalog[$resolvedKey];
    $finalDesc = $description ?: $meta['defaultDesc'];
    $requiredXp = $xp ? (int) $xp : $meta['minXp'];
    $finalXpLabel = $xp ? ('+' . number_format((int) $xp) . ' XP') : $meta['xpLabel'];
    $displayFooter = $showStatus !== null ? (bool) $showStatus : (!$compact || $showHaptic);
@endphp

<article class="{{ $earned ? 'bg-white border-[#c2cdff]' : 'bg-[#fbfbfa] border-dashed border-[#c2cdff]' }} rounded-[22px] {{ $compact ? 'p-3.5' : 'p-5' }} border flex flex-col justify-between min-w-0 overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0047bb]">
    <div class="w-full min-w-0">
        <div class="flex flex-wrap items-center justify-between gap-1.5 pb-2.5">
            <span class="{{ $meta['tierBg'] }} {{ $meta['tierText'] }} {{ $compact ? 'px-2 py-0.5 text-[9px]' : 'px-2.5 py-1 text-[10px]' }} rounded-full font-bold leading-[14px] tracking-[0.4px] uppercase whitespace-nowrap">
                {{ $meta['tier'] }}
            </span>
            <span class="{{ $earned ? 'bg-[#cbf36a] text-[#143d2d]' : 'bg-[#eef5ff] text-[#000b7f]' }} {{ $compact ? 'px-2 py-0.5 text-[9px]' : 'px-2.5 py-1 text-[10px]' }} rounded-full font-bold leading-[14px] tracking-[0.3px] whitespace-nowrap">
                {{ $finalXpLabel }}
            </span>
        </div>

        <div class="py-2.5 flex items-center justify-center">
            <div class="relative flex items-center justify-center rounded-full shrink-0 {{ $compact ? 'w-[76px] h-[76px] p-[5px]' : 'w-[96px] h-[96px] p-[6px]' }} {{ $earned ? $meta['ringShadow'] : 'grayscale opacity-55' }}"
                 style="background-image: {{ $meta['ringGradient'] }};">
                <div class="bg-white w-full h-full rounded-full flex items-center justify-center">
                    <img src="{{ asset($meta['svg']) }}"
                         alt="{{ $name }}"
                         width="{{ $compact ? 38 : 48 }}"
                         height="{{ $compact ? 38 : 48 }}"
                         class="{{ $compact ? 'w-[38px] h-[38px]' : 'w-[48px] h-[48px]' }} object-contain select-none" />
                </div>
                <div class="absolute bottom-[-4px] right-[-4px] {{ $compact ? 'w-[24px] h-[24px]' : 'w-[28px] h-[28px]' }} rounded-full {{ $meta['miniBg'] }} drop-shadow-[0px_1px_1px_rgba(0,0,0,0.08)] ring-2 ring-white flex items-center justify-center">
                    <img src="{{ asset($meta['miniSvg']) }}"
                         alt=""
                         aria-hidden="true"
                         width="{{ $meta['miniW'] }}"
                         height="{{ $meta['miniH'] }}"
                         class="{{ $meta['miniSize'] }} object-contain" />
                </div>
            </div>
        </div>

        <div class="pt-2 flex flex-col items-center gap-1 text-center">
            @if(!$compact)
                <span class="bg-[#eceeef] text-[#475569] px-2.5 py-0.5 rounded-full font-bold text-[10px] leading-[14px] tracking-[0.4px]">
                    {{ $meta['category'] }}
                </span>
            @endif
            <h4 class="font-semibold text-[#000b7f] {{ $compact ? 'text-[13px] leading-[18px]' : 'text-[16px] leading-[24px]' }}">
                {{ $name }}
            </h4>
            @if(!$compact)
                <p class="font-normal text-[#475569] text-[12px] leading-[18px] line-clamp-2">
                    {{ $finalDesc }}
                </p>
            @endif
        </div>
    </div>

    @if($displayFooter)
        <div class="pt-4 w-full">
            @if($earned)
                <div class="bg-[#e8f8f5] rounded-[14px] px-3 py-2 flex items-center justify-between gap-2 w-full">
                    <div class="flex items-center gap-1.5 min-w-0 text-[#047857]">
                        <span class="material-symbols-outlined text-[15px] shrink-0" aria-hidden="true">verified</span>
                        <span class="font-semibold text-[11px] leading-[15px] truncate">Terbuka di Portofolio</span>
                    </div>
                    <span class="text-[#047857] font-bold text-[10px] leading-[14px] tracking-[0.3px] shrink-0">
                        Aktif
                    </span>
                </div>
            @else
                <div class="bg-[#eceeef] rounded-[14px] px-3 py-2 flex items-center justify-between gap-2 w-full">
                    <div class="flex items-center gap-1.5 min-w-0 text-[#475569]">
                        <span class="material-symbols-outlined text-[15px] shrink-0" aria-hidden="true">lock</span>
                        <span class="font-medium text-[11px] leading-[15px] truncate">Min. {{ number_format($requiredXp) }} XP</span>
                    </div>
                    <span class="text-[#475569] font-bold text-[10px] leading-[14px] tracking-[0.3px] shrink-0">
                        Terkunci
                    </span>
                </div>
            @endif
        </div>
    @endif
</article>
