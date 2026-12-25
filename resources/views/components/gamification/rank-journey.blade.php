@props([
    'currentXp' => 1950,
    'currentLevel' => 8,
])

@php
    $ranks = [
        [
            'roman' => 'I',
            'isCrown' => false,
            'circleBg' => 'bg-[#eef5ff]',
            'circleText' => 'text-[#0047bb]',
            'dotColor' => 'bg-[#0096ff]',
            'name' => 'Novice Explorer',
            'levelRange' => 'Lv. 1 - 5',
            'levelColor' => 'text-[#0047bb]',
            'xpRange' => '0 - 2,500 XP',
            'minLevel' => 1,
            'maxLevel' => 5,
            'perks' => [
                'Akses Quest Dasar Kampus',
                'Kartu Portofolio Digital',
            ],
        ],
        [
            'roman' => 'II',
            'isCrown' => false,
            'circleBg' => 'bg-[#d9eeff]',
            'circleText' => 'text-[#000b7f]',
            'dotColor' => 'bg-[#0047bb]',
            'name' => 'Campus Pathfinder',
            'levelRange' => 'Lv. 6 - 12',
            'levelColor' => 'text-[#000b7f]',
            'xpRange' => '2,501 - 7,500 XP',
            'minLevel' => 6,
            'maxLevel' => 12,
            'perks' => [
                'Membentuk Squad/Tim Mandiri',
                'Badge Pin Silver Terverifikasi',
            ],
        ],
        [
            'roman' => 'III',
            'isCrown' => false,
            'circleBg' => 'bg-[#0047bb]',
            'circleText' => 'text-white',
            'dotColor' => 'bg-[#0047bb]',
            'name' => 'Elite Scholar',
            'levelRange' => 'Lv. 13 - 20',
            'levelColor' => 'text-[#0047bb]',
            'xpRange' => '7,501 - 18,000 XP',
            'minLevel' => 13,
            'maxLevel' => 20,
            'perks' => [
                'Akses Bimbingan Prioritas Dosen',
                'Prioritas Seleksi Kompetisi Kampus',
            ],
        ],
        [
            'roman' => 'IV',
            'isCrown' => false,
            'circleBg' => 'bg-[#fff0d9]',
            'circleText' => 'text-[#5c3400]',
            'dotColor' => 'bg-[#b45309]',
            'name' => 'Master Achiever',
            'levelRange' => 'Lv. 21 - 30',
            'levelColor' => 'text-[#854d0e]',
            'xpRange' => '18,001 - 35,000 XP',
            'minLevel' => 21,
            'maxLevel' => 30,
            'perks' => [
                'Badge Emas Terukir PDF Resmi',
                'Rekomendasi Prestasi Kemahasiswaan',
            ],
        ],
        [
            'roman' => 'V',
            'isCrown' => true,
            'circleBg' => 'bg-[#cbf36a]',
            'circleStyle' => '',
            'circleText' => 'text-[#143d2d]',
            'dotColor' => 'bg-[#143d2d]',
            'name' => 'Campus Legend',
            'levelRange' => 'Lv. 31+',
            'levelColor' => 'text-[#000b7f]',
            'xpRange' => '> 35,000 XP',
            'minLevel' => 31,
            'maxLevel' => 999,
            'perks' => [
                'Arsip Peringkat Puncak Kampus',
                'Portofolio Lengkap Lintas Semester',
            ],
        ],
    ];
@endphp

<section class="bg-white border border-[#c2cdff] flex flex-col gap-5 items-start p-6 sm:p-7 rounded-[28px] w-full" aria-label="Jenjang Rank Mahasiswa">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
        <h2 class="font-headline-md text-[#000b7f] text-[20px] sm:text-[22px] leading-[28px] tracking-[-0.3px]">
            Jenjang Rank
        </h2>

        <div class="bg-[#cbf36a] px-3.5 py-1.5 rounded-full flex items-center gap-2 shrink-0 self-start sm:self-center">
            <span class="material-symbols-outlined text-[#143d2d] text-[16px]" aria-hidden="true">trending_up</span>
            <div class="text-[#143d2d] font-bold text-[12px] leading-[16px]">
                Lv. {{ $currentLevel }} • {{ number_format($currentXp) }} XP
            </div>
        </div>
    </div>

    <div class="relative w-full pt-2">
        <div class="hidden lg:block absolute left-[40px] right-[40px] top-[56px] h-[8px] rounded-full bg-gradient-to-r from-[#eef5ff] via-[#0096ff] to-[#cbf36a]" aria-hidden="true"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 relative z-10">
            @foreach($ranks as $index => $rank)
                @php
                    $isCurrentRank = ($currentLevel >= $rank['minLevel'] && $currentLevel <= $rank['maxLevel']);
                    $isFeaturedRank = ($index === 2);
                @endphp
                <div class="{{ $isCurrentRank ? 'bg-[#eef5ff] border-2 border-[#0047bb]' : ($isFeaturedRank ? 'bg-white border border-[#c2cdff]' : 'bg-[#fbfbfa] border border-[#c2cdff]/70') }} rounded-[22px] p-4 flex flex-col justify-between transition-all hover:-translate-y-0.5">
                    <div>
                        <div class="flex items-center justify-between pb-3">
                            <div class="w-[48px] h-[48px] rounded-full {{ $rank['circleBg'] }} ring-4 ring-white flex items-center justify-center shrink-0"
                                 @if(!empty($rank['circleStyle'])) style="{{ $rank['circleStyle'] }}" @endif>
                                <span class="font-bold text-[14px] leading-[20px] {{ $rank['circleText'] }}">
                                    {{ $rank['roman'] }}
                                </span>
                            </div>

                            @if($isCurrentRank)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#cbf36a] text-[#143d2d] font-bold text-[10px] uppercase tracking-wider">
                                    Rank Aktif
                                </span>
                            @elseif($isFeaturedRank)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#d6ddfb] text-[#000b7f] font-semibold text-[10px]">
                                    Target Tier
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-2 h-2 rounded-full {{ $rank['dotColor'] }} shrink-0"></span>
                            <h3 class="font-semibold text-[#000b7f] text-[15px] leading-[21px]">
                                {{ $rank['name'] }}
                            </h3>
                        </div>

                        <div class="mt-1.5 font-bold text-[12px] leading-[16px] {{ $rank['levelColor'] }}">
                            {{ $rank['levelRange'] }}
                        </div>

                        <div class="mt-0.5 font-normal text-[#334155] text-[12px] leading-[18px]">
                            {{ $rank['xpRange'] }}
                        </div>
                    </div>

                    <div class="pt-3 mt-3 border-t border-[#c2cdff]/60 flex flex-col gap-2">
                        @foreach($rank['perks'] as $perk)
                            <div class="flex items-start gap-2">
                                <img src="{{ asset('/images/badges/rank-check-icon.svg') }}" alt="" aria-hidden="true" width="10" height="7" class="w-[9.5px] h-[7px] mt-1.5 shrink-0" />
                                <span class="font-normal text-[#334155] text-[12px] leading-[17px]">
                                    {{ $perk }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
