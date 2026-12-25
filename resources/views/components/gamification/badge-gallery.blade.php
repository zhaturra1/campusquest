@props([
    'limit' => 12,
    'earnedBadges' => null,
    'studentXp' => 0,
])

@php
    $allFigmaBadges = [
        'Campus Pioneer' => 100,
        'Debate Orator' => 500,
        'Fast Learner' => 500,
        'Green Campus Hero' => 800,
        'Organisational Dynamo' => 900,
        'Social Warrior' => 1000,
        'Sports Legend' => 1000,
        'Peer Mentor' => 1200,
        'Squad Leader' => 1500,
        'Hackathon Champion' => 1500,
        'Academic Maestro' => 2500,
        'Research Innovator' => 2800,
    ];

    $dbAliasToFigma = [
        'Pemula Kampus' => 'Campus Pioneer',
        'Aktif Seminar' => 'Debate Orator',
        'Social Warrior' => 'Social Warrior',
        'Juara Lomba' => 'Hackathon Champion',
    ];

    $unlockedKeys = collect($earnedBadges ?? [])
        ->pluck('name')
        ->map(fn ($n) => $dbAliasToFigma[$n] ?? $n)
        ->unique()
        ->values()
        ->all();

    $items = array_slice($allFigmaBadges, 0, (int) $limit, true);
    $unlockedCount = collect(array_keys($items))
        ->filter(fn ($badgeName) => in_array($badgeName, $unlockedKeys, true))
        ->count();
@endphp

<section class="flex flex-col gap-5 items-start w-full" aria-label="Galeri Katalog Badge">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 w-full">
        <div>
            <h2 class="font-semibold text-[#1e272e] text-[22px] sm:text-[26px] leading-[32px] tracking-[-0.4px]">
                Katalog 12 Lencana Pencapaian
            </h2>
            <p class="font-normal text-[#475569] text-[13px] sm:text-[14px] leading-[21px] mt-0.5">
                Status keterbukaan lencana berdasarkan bukti kegiatan mahasiswa yang telah divalidasi ({{ number_format((int) $studentXp) }} XP terkumpul).
            </p>
        </div>

        <div class="flex items-center gap-2 bg-[#CBF36A] px-4 py-2 rounded-full shrink-0 self-start sm:self-center">
            <span class="material-symbols-outlined text-[#143D2D] text-[16px]" aria-hidden="true">military_tech</span>
            <span class="font-bold text-[#143D2D] text-[12px] leading-[16px]">
                {{ $unlockedCount }} / {{ count($items) }} Badge Terbuka
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 w-full">
        @foreach($items as $badgeName => $reqXp)
            @php
                $isEarned = in_array($badgeName, $unlockedKeys, true);
            @endphp
            <x-gamification.badge-card
                :name="$badgeName"
                :xp="$reqXp"
                :earned="$isEarned"
                :compact="false"
                :showStatus="true"
            />
        @endforeach
    </div>
</section>
