@extends('layouts.app')

@section('title', 'Portofolio Digital & CV ATS | CampusQuest')

@section('content')
@php
    $studentName = $student->name ?? 'Fathurrahman Alfarizi';
    $studentNim = $student->nim ?? '103032400035';
    $studentFaculty = $student->faculty ?? 'Fakultas Informatika';
    $studentEmail = $student->email ?? 'fathur@student.telkomuniversity.ac.id';
    $studentXp = $student->xp ?? 0;
    $studentLevel = $student->level ?? 1;
    $initials = collect(explode(' ', $studentName))->filter()->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    $earnedBadges = $student ? $student->badges : collect();
    $defaultHeadline = 'Mahasiswa S1 Teknologi Informasi | Web Developer';
    $defaultSummary = "Mahasiswa aktif {$studentFaculty}, Telkom University dengan fokus pada pengembangan perangkat lunak, kolaborasi tim, dan pencapaian kegiatan kampus terverifikasi.";
    $defaultSkills = 'Laravel, PHP, SQL, Tailwind CSS, JavaScript, Git, Kolaborasi Tim';
@endphp

<div class="flex flex-col w-full pb-12">
    <div class="no-print mb-6 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="font-headline-lg text-headline-lg text-text-primary tracking-tight">Portofolio Digital</h1>
            <p class="font-body-md text-body-md text-text-muted mt-0.5">
                Bagikan cerita pencapaian Anda atau cetak langsung sebagai CV ATS (PDF).
            </p>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
            <div class="inline-flex items-center p-1 rounded-full bg-[#EDF0FD] border border-[#C2CDFF] shrink-0" role="tablist" aria-label="Pilih Mode Portofolio">
                <button type="button" role="tab" aria-selected="true" aria-controls="panel-profil" id="tab-profil"
                    onclick="switchPortfolioTab('profil')"
                    class="pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-[#000B7F] text-[#FFFFFF] whitespace-nowrap">
                    Profil &amp; Cerita
                </button>
                <button type="button" role="tab" aria-selected="false" aria-controls="panel-cv" id="tab-cv"
                    onclick="switchPortfolioTab('cv')"
                    class="pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-transparent text-[#000B7F] hover:bg-white/70 whitespace-nowrap">
                    CV ATS (PDF)
                </button>
            </div>

            <form action="{{ route('portfolio.index') }}" method="GET" class="shrink-0">
                <label for="portfolioStudentSelect" class="sr-only">Pilih Mahasiswa</label>
                <select id="portfolioStudentSelect" name="nim" onchange="this.form.submit()" class="px-3.5 py-2.5 min-h-[44px] bg-surface-card border border-border-subtle rounded-full font-label-md text-label-md text-text-primary cursor-pointer focus:ring-2 focus:ring-primary/25">
                    @foreach($students as $stu)
                        <option value="{{ $stu->nim }}" {{ $stu->nim === $studentNim ? 'selected' : '' }}>
                            {{ $stu->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <button type="button" id="btnExportPdf" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] rounded-full font-label-md text-label-md font-bold transition-colors whitespace-nowrap shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">picture_as_pdf</span>
                <span>Cetak PDF</span>
            </button>
        </div>
    </div>

    {{-- TAB 1: PROFIL & CERITA (ALA LINKEDIN) --}}
    <div id="panel-profil" role="tabpanel" aria-labelledby="tab-profil" class="no-print grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="lg:col-span-4 bg-surface-card border border-border-subtle rounded-[24px] overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-[#000B7F] via-[#0047BB] to-[#0096FF]"></div>
            <div class="px-6 pb-6 -mt-12 flex flex-col items-start gap-4">
                <div class="relative">
                    <div id="profileAvatarFallback" class="w-24 h-24 rounded-full bg-[#000B7F] text-[#CBF36A] ring-4 ring-white flex items-center justify-center font-headline-lg text-headline-lg font-bold shadow-md">
                        {{ $initials }}
                    </div>
                    <img id="profileAvatarImg" src="" alt="Foto {{ $studentName }}" class="hidden w-24 h-24 rounded-full object-cover ring-4 ring-white shadow-md"/>
                    <label for="profilePhotoInput" title="Ubah foto profil" class="absolute bottom-0 right-0 w-9 h-9 rounded-full bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] flex items-center justify-center shadow cursor-pointer border-2 border-white">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_camera</span>
                        <input id="profilePhotoInput" type="file" accept="image/*" class="sr-only"/>
                    </label>
                </div>

                <div class="space-y-1 w-full">
                    <h2 class="font-headline-md text-headline-md text-text-primary font-bold">{{ $studentName }}</h2>
                    <p id="profileHeadlineDisplay" class="font-label-md text-label-md text-[#0047BB] font-semibold">{{ $defaultHeadline }}</p>
                    <p class="font-body-sm text-body-sm text-text-muted">{{ $studentFaculty }} &bull; Telkom University</p>
                </div>

                <p id="profileBioDisplay" class="font-body-sm text-body-sm text-text-primary leading-relaxed">
                    {{ $defaultSummary }}
                </p>

                <div class="w-full pt-3 border-t border-border-subtle flex items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-label-sm font-bold">
                        Level {{ $studentLevel }} &bull; {{ number_format($studentXp) }} XP
                    </span>
                    <button type="button" onclick="switchPortfolioTab('cv')" class="font-label-sm text-label-sm text-[#0047BB] font-semibold hover:underline">
                        Edit Profil &rarr;
                    </button>
                </div>

                <div class="w-full pt-3 border-t border-border-subtle flex items-center gap-2" aria-label="Tautan Sosial Mahasiswa">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" title="LinkedIn" aria-label="LinkedIn {{ $studentName }}" class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-[#EDF0FD] hover:bg-[#0047BB] text-[#0047BB] hover:text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-linkedin text-[16px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://github.com" target="_blank" rel="noopener noreferrer" title="GitHub" aria-label="GitHub {{ $studentName }}" class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-[#EDF0FD] hover:bg-[#000B7F] text-[#000B7F] hover:text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-github text-[16px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram {{ $studentName }}" class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-[#FFF0D9] hover:bg-[#5C3400] text-[#5C3400] hover:text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-instagram text-[16px]" aria-hidden="true"></i>
                    </a>
                    <a href="https://wa.me/" target="_blank" rel="noopener noreferrer" title="WhatsApp" aria-label="WhatsApp {{ $studentName }}" class="w-11 h-11 min-w-[44px] min-h-[44px] rounded-full bg-[#CBF36A]/60 hover:bg-[#143D2D] text-[#143D2D] hover:text-white inline-flex items-center justify-center transition-colors">
                        <i class="fa-brands fa-whatsapp text-[16px]" aria-hidden="true"></i>
                    </a>
                </div>

                @if($earnedBadges->isNotEmpty())
                    <div class="w-full pt-3 border-t border-border-subtle space-y-2">
                        <p class="font-label-sm text-[11px] uppercase tracking-wider text-text-muted font-semibold">Lencana Diraih</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($earnedBadges as $badge)
                                <span class="px-2.5 py-1 rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-sm text-[12px] font-semibold">
                                    {{ $badge->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </aside>

        <section class="lg:col-span-8 flex flex-col gap-5">
            <form id="storyComposerForm" class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Bagikan Cerita &amp; Pencapaian</h2>
                    <span class="font-label-sm text-[12px] text-text-muted">Tampil di profil Anda</span>
                </div>
                <textarea id="storyContentInput" rows="3" required placeholder="Ceritakan proyek terbaru, lomba yang baru diikuti, atau pengalaman belajar Anda..." class="w-full px-4 py-3 rounded-2xl bg-surface-container-low font-body-md text-body-md text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25 resize-y"></textarea>

                <div id="storyPhotoPreviewWrap" class="hidden relative rounded-2xl overflow-hidden border border-border-subtle bg-surface-container-low">
                    <img id="storyPhotoPreviewImg" src="" alt="Preview foto cerita" class="w-full max-h-64 object-cover"/>
                    <button type="button" id="btnRemoveStoryPhoto" aria-label="Hapus foto" class="absolute top-2.5 right-2.5 w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black/80">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <label for="storyPhotoInput" class="inline-flex items-center gap-2 px-4 py-2 min-h-[44px] rounded-full bg-[#EDF0FD] hover:bg-[#C2CDFF] text-[#000B7F] font-label-md text-label-md font-semibold cursor-pointer transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_photo_alternate</span>
                        <span>Tambah Foto</span>
                        <input id="storyPhotoInput" type="file" accept="image/*" class="sr-only"/>
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 min-h-[44px] rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-md text-label-md font-semibold transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                        <span>Posting Cerita</span>
                    </button>
                </div>
            </form>

            <div id="storyFeedList" class="flex flex-col gap-4"></div>
        </section>
    </div>

    {{-- TAB 2: CV ATS (PDF) + PERSONALISASI + TAMBAH PENGALAMAN/PROYEK --}}
    <div id="panel-cv" role="tabpanel" aria-labelledby="tab-cv" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="no-print lg:col-span-4 bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-subtle">
                <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Personalisasi CV</h2>
                <button type="button" id="btnResetCv" class="font-label-sm text-label-sm text-text-muted hover:text-[#0047BB] transition-colors">
                    Reset
                </button>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="cvHeadlineInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Headline / Posisi Tujuan</label>
                <input id="cvHeadlineInput" type="text" value="{{ $defaultHeadline }}" placeholder="Contoh: Software Engineer Intern" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="cvSummaryInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Ringkasan Profesional</label>
                <textarea id="cvSummaryInput" rows="3" placeholder="Tulis ringkasan singkat diri Anda..." class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25 resize-y">{{ $defaultSummary }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="cvSkillsInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Keahlian (pisahkan dengan koma)</label>
                <input id="cvSkillsInput" type="text" value="{{ $defaultSkills }}" placeholder="Laravel, SQL, Python, UI/UX" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
            </div>

            <div class="grid grid-cols-1 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="cvPhoneInput" class="font-label-sm text-label-sm text-text-primary font-semibold">No. Telepon (Opsional)</label>
                    <input id="cvPhoneInput" type="text" placeholder="+62 812-xxxx-xxxx" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="cvLinkInput" class="font-label-sm text-label-sm text-text-primary font-semibold">LinkedIn / GitHub (Opsional)</label>
                    <input id="cvLinkInput" type="text" placeholder="linkedin.com/in/username" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                </div>
            </div>

            <div class="pt-3 border-t border-border-subtle space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <p class="font-label-sm text-label-sm text-text-primary font-semibold">Pengalaman / Proyek Tambahan</p>
                    <button type="button" id="btnToggleAddExp" class="font-label-sm text-[12px] text-[#0047BB] font-semibold hover:underline">
                        + Tambah
                    </button>
                </div>

                <div id="addExpForm" class="hidden p-3.5 rounded-2xl bg-[#EDF0FD]/70 border border-[#C2CDFF] flex flex-col gap-2.5">
                    <input id="expTitleInput" type="text" placeholder="Judul proyek / posisi (misal: Backend Intern)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                    <input id="expOrgInput" type="text" placeholder="Organisasi / Instansi (misal: Lab RPL Tel-U)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                    <input id="expPeriodInput" type="text" placeholder="Periode (misal: Jan 2026 - Sekarang)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                    <textarea id="expDescInput" rows="2" placeholder="Hasil atau kontribusi utama (1 kalimat)..." class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary resize-y"></textarea>
                    <button type="button" id="btnSaveExp" class="w-full py-2 min-h-[40px] rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-sm text-label-sm font-semibold">
                        Simpan ke CV
                    </button>
                </div>

                <div id="customExpManageList" class="space-y-1.5"></div>
            </div>

            <div class="pt-3 border-t border-border-subtle space-y-2.5">
                <p class="font-label-sm text-label-sm text-text-primary font-semibold">Bagian Ditampilkan di CV</p>
                <label class="flex items-center gap-2.5 text-body-sm text-text-primary cursor-pointer">
                    <input type="checkbox" id="toggleBadges" checked class="w-4 h-4 rounded accent-[#0047BB]"/>
                    <span>Penghargaan &amp; Badge</span>
                </label>
                <label class="flex items-center gap-2.5 text-body-sm text-text-primary cursor-pointer">
                    <input type="checkbox" id="toggleXp" class="w-4 h-4 rounded accent-[#0047BB]"/>
                    <span>Skor CampusQuest (Level &amp; XP)</span>
                </label>
            </div>

            @if($verifiedSubmissions->isNotEmpty())
                <div class="pt-3 border-t border-border-subtle space-y-2">
                    <p class="font-label-sm text-label-sm text-text-primary font-semibold">Pilih Prestasi Terverifikasi</p>
                    @foreach($verifiedSubmissions as $sub)
                        <label class="flex items-start gap-2.5 text-body-sm text-text-primary cursor-pointer">
                            <input type="checkbox" checked data-sub-toggle="{{ $sub->id }}" class="sub-toggle mt-0.5 w-4 h-4 rounded accent-[#0047BB] shrink-0"/>
                            <span class="leading-snug">{{ $sub->mission->title ?? 'Kegiatan Kampus' }}</span>
                        </label>
                    @endforeach
                </div>
            @endif
        </aside>

        <section class="lg:col-span-8 w-full" id="portfolioPrintableSheet" aria-label="Pratinjau CV ATS">
            <article class="ats-sheet bg-white border border-border-subtle rounded-[20px] p-7 sm:p-10 text-[#111827] space-y-6">
                <header class="border-b-2 border-[#111827] pb-4 space-y-1.5">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="font-headline-lg text-[26px] sm:text-[28px] leading-tight font-bold text-[#111827] tracking-tight">
                            {{ $studentName }}
                        </h2>
                        <span id="cvXpLine" class="hidden px-2.5 py-0.5 rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-sm text-[12px] font-semibold">
                            Level {{ $studentLevel }} &bull; {{ number_format($studentXp) }} XP
                        </span>
                    </div>
                    <p id="cvHeadlinePreview" class="text-[14px] font-semibold text-[#0047BB]">
                        {{ $defaultHeadline }}
                    </p>
                    <p id="cvContactPreview" class="text-[12.5px] text-[#374151] leading-relaxed">
                        {{ $studentEmail }} &bull; NIM {{ $studentNim }} &bull; {{ $studentFaculty }}, Telkom University
                    </p>
                </header>

                <section class="space-y-1.5">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Ringkasan Profesional
                    </h3>
                    <p id="cvSummaryPreview" class="text-[13.5px] leading-relaxed text-[#1F2937]">
                        {{ $defaultSummary }}
                    </p>
                </section>

                <section class="space-y-2">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Pendidikan
                    </h3>
                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                        <div>
                            <p class="text-[14px] font-bold text-[#111827]">Telkom University</p>
                            <p class="text-[13px] text-[#374151]">{{ $studentFaculty }} &bull; S1 Teknologi Informasi</p>
                        </div>
                        <span class="text-[12.5px] text-[#4B5563] font-medium">Bandung, Indonesia &bull; Aktif</span>
                    </div>
                </section>

                <section class="space-y-3" id="cvExperienceSection">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Pengalaman, Proyek &amp; Prestasi
                    </h3>

                    <div id="cvCustomExperiences" class="space-y-3"></div>

                    @forelse($verifiedSubmissions as $sub)
                        <div class="space-y-1" data-sub-item="{{ $sub->id }}">
                            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                <p class="text-[14px] font-bold text-[#111827]">
                                    {{ $sub->mission->title ?? 'Kegiatan Kampus' }}
                                </p>
                                <span class="text-[12px] text-[#4B5563] font-medium shrink-0">
                                    {{ $sub->validated_at ? \Carbon\Carbon::parse($sub->validated_at)->format('M Y') : 'Terverifikasi' }}
                                </span>
                            </div>
                            <p class="text-[12.5px] text-[#374151] font-medium">
                                {{ $sub->mission->resolvedPartnerName() ?? 'Telkom University' }} &bull; Kategori {{ $sub->mission->category ?? 'Akademik' }}
                            </p>
                            <ul class="list-disc pl-5 text-[13px] text-[#1F2937] space-y-0.5 leading-relaxed">
                                <li>{{ $sub->notes ?: ($sub->mission->description ?? 'Menyelesaikan kegiatan terverifikasi CampusQuest.') }}</li>
                            </ul>
                        </div>
                    @empty
                        <p id="cvEmptyVerifiedNote" class="text-[13px] text-[#6B7280] italic">
                            Belum ada prestasi terverifikasi. Ajukan bukti kegiatan atau tambahkan pengalaman manual di panel kiri.
                        </p>
                    @endforelse
                </section>

                <section class="space-y-1.5">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Keahlian
                    </h3>
                    <p id="cvSkillsPreview" class="text-[13.5px] leading-relaxed text-[#1F2937]">
                        {{ $defaultSkills }}
                    </p>
                </section>

                @if($earnedBadges->isNotEmpty())
                    <section id="cvBadgesSection" class="space-y-1.5">
                        <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                            Penghargaan &amp; Lencana Terverifikasi
                        </h3>
                        <ul class="list-disc pl-5 text-[13px] text-[#1F2937] space-y-0.5">
                            @foreach($earnedBadges as $badge)
                                <li><strong>{{ $badge->name }}</strong>: {{ $badge->description }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </article>
        </section>
    </div>
</div>

<script>
    function switchPortfolioTab(tab) {
        const isProfil = tab === 'profil';
        const tabProfil = document.getElementById('tab-profil');
        const tabCv = document.getElementById('tab-cv');
        const panelProfil = document.getElementById('panel-profil');
        const panelCv = document.getElementById('panel-cv');

        const activeCls = 'pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-[#000B7F] text-[#FFFFFF] whitespace-nowrap';
        const idleCls = 'pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold bg-transparent text-[#000B7F] hover:bg-white/70 whitespace-nowrap';

        if (tabProfil && tabCv) {
            tabProfil.className = isProfil ? activeCls : idleCls;
            tabCv.className = isProfil ? idleCls : activeCls;
            tabProfil.setAttribute('aria-selected', isProfil ? 'true' : 'false');
            tabCv.setAttribute('aria-selected', isProfil ? 'false' : 'true');
        }
        if (panelProfil && panelCv) {
            panelProfil.classList.toggle('hidden', !isProfil);
            panelCv.classList.toggle('hidden', isProfil);
        }
    }

    (function () {
        // shortcut: profile photo, stories, and custom experiences stored in localStorage per NIM; migrate to DB tables in Backend Stage 2
        const storageKey = 'cq_portfolio_v2_{{ $studentNim }}';
        const studentName = @json($studentName);
        const studentInitials = @json($initials);
        const baseContact = @json($studentEmail . ' • NIM ' . $studentNim . ' • ' . $studentFaculty . ', Telkom University');

        const defaultStories = [
            {
                id: 'seed-1',
                content: 'Baru menyelesaikan proyek kolaborasi aplikasi web kampus bersama tim. Belajar banyak tentang arsitektur Laravel, desain antarmuka yang bersih, dan kerja sama Git.',
                photo: '',
                date: 'Baru saja'
            }
        ];

        let state = {
            headline: document.getElementById('cvHeadlineInput')?.value || '',
            summary: document.getElementById('cvSummaryInput')?.value || '',
            skills: document.getElementById('cvSkillsInput')?.value || '',
            phone: '',
            link: '',
            avatar: '',
            showBadges: true,
            showXp: false,
            hiddenSubs: [],
            customExperiences: [],
            stories: defaultStories
        };

        let pendingStoryPhoto = '';

        const headlineIn = document.getElementById('cvHeadlineInput');
        const summaryIn = document.getElementById('cvSummaryInput');
        const skillsIn = document.getElementById('cvSkillsInput');
        const phoneIn = document.getElementById('cvPhoneInput');
        const linkIn = document.getElementById('cvLinkInput');
        const toggleBadges = document.getElementById('toggleBadges');
        const toggleXp = document.getElementById('toggleXp');

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }

        function saveState() {
            try { localStorage.setItem(storageKey, JSON.stringify(state)); } catch (_) {}
        }

        function loadState() {
            try {
                const raw = localStorage.getItem(storageKey);
                if (!raw) return;
                const parsed = JSON.parse(raw);
                state = Object.assign(state, parsed);
            } catch (_) {}

            if (headlineIn) headlineIn.value = state.headline;
            if (summaryIn) summaryIn.value = state.summary;
            if (skillsIn) skillsIn.value = state.skills;
            if (phoneIn) phoneIn.value = state.phone;
            if (linkIn) linkIn.value = state.link;
            if (toggleBadges) toggleBadges.checked = !!state.showBadges;
            if (toggleXp) toggleXp.checked = !!state.showXp;
            document.querySelectorAll('.sub-toggle').forEach(cb => {
                cb.checked = !(state.hiddenSubs || []).includes(cb.getAttribute('data-sub-toggle'));
            });
        }

        function renderAvatar() {
            const img = document.getElementById('profileAvatarImg');
            const fallback = document.getElementById('profileAvatarFallback');
            if (!img || !fallback) return;
            if (state.avatar) {
                img.src = state.avatar;
                img.classList.remove('hidden');
                fallback.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                fallback.classList.remove('hidden');
            }
        }

        function renderStories() {
            const list = document.getElementById('storyFeedList');
            if (!list) return;
            if (!state.stories || state.stories.length === 0) {
                list.innerHTML = '<div class="bg-surface-card border border-border-subtle rounded-[24px] p-8 text-center text-text-muted font-body-sm text-body-sm">Belum ada cerita yang dibagikan. Tulis cerita pertama Anda di atas.</div>';
                return;
            }
            list.innerHTML = state.stories.map(story => {
                const avatarHtml = state.avatar
                    ? '<img src="' + state.avatar + '" alt="" class="w-10 h-10 rounded-full object-cover shrink-0"/>'
                    : '<div class="w-10 h-10 rounded-full bg-[#EDF0FD] text-[#000B7F] flex items-center justify-center font-label-md text-label-md font-bold shrink-0">' + escapeHtml(studentInitials) + '</div>';
                const photoHtml = story.photo
                    ? '<div class="mt-3 rounded-2xl overflow-hidden border border-border-subtle"><img src="' + story.photo + '" alt="Foto cerita" class="w-full max-h-80 object-cover"/></div>'
                    : '';
                return '<article class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 space-y-3">'
                    + '<div class="flex items-start justify-between gap-3">'
                    + '<div class="flex items-center gap-3 min-w-0">'
                    + avatarHtml
                    + '<div class="min-w-0">'
                    + '<p class="font-label-lg text-label-lg text-text-primary font-semibold truncate">' + escapeHtml(studentName) + '</p>'
                    + '<p class="font-body-sm text-[12px] text-text-muted truncate">' + escapeHtml(state.headline || 'Mahasiswa Telkom University') + ' &bull; ' + escapeHtml(story.date) + '</p>'
                    + '</div></div>'
                    + '<button type="button" data-delete-story="' + escapeHtml(story.id) + '" aria-label="Hapus cerita" class="text-text-muted hover:text-error p-1.5 rounded-full transition-colors">'
                    + '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete_outline</span></button>'
                    + '</div>'
                    + '<p class="font-body-md text-body-md text-text-primary leading-relaxed whitespace-pre-line">' + escapeHtml(story.content) + '</p>'
                    + photoHtml
                    + '</article>';
            }).join('');

            list.querySelectorAll('[data-delete-story]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.getAttribute('data-delete-story');
                    state.stories = state.stories.filter(s => s.id !== id);
                    saveState();
                    renderStories();
                });
            });
        }

        function renderCustomExperiences() {
            const cvWrap = document.getElementById('cvCustomExperiences');
            const manageWrap = document.getElementById('customExpManageList');
            const items = state.customExperiences || [];

            if (cvWrap) {
                cvWrap.innerHTML = items.map(exp =>
                    '<div class="space-y-1">'
                    + '<div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">'
                    + '<p class="text-[14px] font-bold text-[#111827]">' + escapeHtml(exp.title) + '</p>'
                    + '<span class="text-[12px] text-[#4B5563] font-medium shrink-0">' + escapeHtml(exp.period) + '</span>'
                    + '</div>'
                    + (exp.org ? '<p class="text-[12.5px] text-[#374151] font-medium">' + escapeHtml(exp.org) + '</p>' : '')
                    + (exp.desc ? '<ul class="list-disc pl-5 text-[13px] text-[#1F2937] space-y-0.5 leading-relaxed"><li>' + escapeHtml(exp.desc) + '</li></ul>' : '')
                    + '</div>'
                ).join('');
            }

            if (manageWrap) {
                manageWrap.innerHTML = items.map(exp =>
                    '<div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-surface-container-low text-[12.5px]">'
                    + '<span class="truncate font-medium text-text-primary">' + escapeHtml(exp.title) + '</span>'
                    + '<button type="button" data-delete-exp="' + escapeHtml(exp.id) + '" class="text-text-muted hover:text-error shrink-0 font-semibold">Hapus</button>'
                    + '</div>'
                ).join('');

                manageWrap.querySelectorAll('[data-delete-exp]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const id = btn.getAttribute('data-delete-exp');
                        state.customExperiences = state.customExperiences.filter(e => e.id !== id);
                        saveState();
                        renderCustomExperiences();
                    });
                });
            }

            const emptyNote = document.getElementById('cvEmptyVerifiedNote');
            if (emptyNote) emptyNote.classList.toggle('hidden', items.length > 0);
        }

        function renderCv() {
            const headline = state.headline.trim() || 'Mahasiswa Telkom University';
            const headlineOut = document.getElementById('cvHeadlinePreview');
            const summaryOut = document.getElementById('cvSummaryPreview');
            const skillsOut = document.getElementById('cvSkillsPreview');
            const contactOut = document.getElementById('cvContactPreview');
            const badgesSection = document.getElementById('cvBadgesSection');
            const xpLine = document.getElementById('cvXpLine');

            if (headlineOut) headlineOut.textContent = headline;
            if (summaryOut) summaryOut.textContent = state.summary.trim();
            if (skillsOut) skillsOut.textContent = state.skills.trim();

            const profHeadline = document.getElementById('profileHeadlineDisplay');
            const profBio = document.getElementById('profileBioDisplay');
            if (profHeadline) profHeadline.textContent = headline;
            if (profBio) profBio.textContent = state.summary.trim();

            if (contactOut) {
                const extras = [state.phone.trim(), state.link.trim()].filter(Boolean);
                contactOut.textContent = extras.length ? baseContact + ' • ' + extras.join(' • ') : baseContact;
            }
            if (badgesSection) badgesSection.classList.toggle('hidden', !state.showBadges);
            if (xpLine) xpLine.classList.toggle('hidden', !state.showXp);

            document.querySelectorAll('.sub-toggle').forEach(cb => {
                const id = cb.getAttribute('data-sub-toggle');
                const item = document.querySelector('[data-sub-item="' + id + '"]');
                if (item) item.classList.toggle('hidden', !cb.checked);
            });
        }

        function readImageAsDataUrl(file, maxWidth, callback) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = new Image();
                img.onload = function () {
                    const scale = Math.min(1, maxWidth / img.width);
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.round(img.width * scale);
                    canvas.height = Math.round(img.height * scale);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    callback(canvas.toDataURL('image/jpeg', 0.82));
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        loadState();
        renderAvatar();
        renderCv();
        renderCustomExperiences();
        renderStories();

        document.getElementById('profilePhotoInput')?.addEventListener('change', function () {
            if (!this.files || !this.files[0]) return;
            readImageAsDataUrl(this.files[0], 320, dataUrl => {
                state.avatar = dataUrl;
                saveState();
                renderAvatar();
                renderStories();
            });
        });

        document.getElementById('storyPhotoInput')?.addEventListener('change', function () {
            if (!this.files || !this.files[0]) return;
            readImageAsDataUrl(this.files[0], 900, dataUrl => {
                pendingStoryPhoto = dataUrl;
                const img = document.getElementById('storyPhotoPreviewImg');
                const wrap = document.getElementById('storyPhotoPreviewWrap');
                if (img && wrap) {
                    img.src = dataUrl;
                    wrap.classList.remove('hidden');
                }
            });
        });

        document.getElementById('btnRemoveStoryPhoto')?.addEventListener('click', () => {
            pendingStoryPhoto = '';
            document.getElementById('storyPhotoPreviewWrap')?.classList.add('hidden');
            const input = document.getElementById('storyPhotoInput');
            if (input) input.value = '';
        });

        document.getElementById('storyComposerForm')?.addEventListener('submit', function (e) {
            e.preventDefault();
            const contentEl = document.getElementById('storyContentInput');
            const text = (contentEl?.value || '').trim();
            if (!text) return;

            state.stories.unshift({
                id: 'story-' + Date.now(),
                content: text,
                photo: pendingStoryPhoto,
                date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
            });
            pendingStoryPhoto = '';
            if (contentEl) contentEl.value = '';
            document.getElementById('storyPhotoPreviewWrap')?.classList.add('hidden');
            const photoInput = document.getElementById('storyPhotoInput');
            if (photoInput) photoInput.value = '';

            saveState();
            renderStories();
        });

        document.getElementById('btnToggleAddExp')?.addEventListener('click', () => {
            document.getElementById('addExpForm')?.classList.toggle('hidden');
        });

        document.getElementById('btnSaveExp')?.addEventListener('click', () => {
            const title = (document.getElementById('expTitleInput')?.value || '').trim();
            const org = (document.getElementById('expOrgInput')?.value || '').trim();
            const period = (document.getElementById('expPeriodInput')?.value || '').trim() || '2026';
            const desc = (document.getElementById('expDescInput')?.value || '').trim();
            if (!title) return;

            state.customExperiences.unshift({ id: 'exp-' + Date.now(), title, org, period, desc });
            ['expTitleInput', 'expOrgInput', 'expPeriodInput', 'expDescInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            document.getElementById('addExpForm')?.classList.add('hidden');
            saveState();
            renderCustomExperiences();
        });

        [headlineIn, summaryIn, skillsIn, phoneIn, linkIn].forEach(el => {
            if (!el) return;
            el.addEventListener('input', () => {
                state.headline = headlineIn?.value || '';
                state.summary = summaryIn?.value || '';
                state.skills = skillsIn?.value || '';
                state.phone = phoneIn?.value || '';
                state.link = linkIn?.value || '';
                renderCv();
                renderStories();
                saveState();
            });
        });

        [toggleBadges, toggleXp, ...document.querySelectorAll('.sub-toggle')].forEach(el => {
            if (!el) return;
            el.addEventListener('change', () => {
                state.showBadges = toggleBadges?.checked ?? true;
                state.showXp = toggleXp?.checked ?? false;
                state.hiddenSubs = Array.from(document.querySelectorAll('.sub-toggle'))
                    .filter(cb => !cb.checked)
                    .map(cb => cb.getAttribute('data-sub-toggle'));
                renderCv();
                saveState();
            });
        });

        document.getElementById('btnResetCv')?.addEventListener('click', () => {
            try { localStorage.removeItem(storageKey); } catch (_) {}
            window.location.reload();
        });

        document.getElementById('btnExportPdf')?.addEventListener('click', () => {
            switchPortfolioTab('cv');
            setTimeout(() => window.print(), 100);
        });
    })();
</script>
@endsection
