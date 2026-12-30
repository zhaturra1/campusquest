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
    $headline = $student->headline ?: 'Mahasiswa S1 Teknologi Informasi | Web Developer';
    $summary = $student->bio ?: "Mahasiswa aktif {$studentFaculty}, Telkom University dengan fokus pada pengembangan perangkat lunak, kolaborasi tim, dan pencapaian kegiatan kampus terverifikasi.";
    $skills = $student->skills ?: 'Laravel, PHP, SQL, Tailwind CSS, JavaScript, Git, Kolaborasi Tim';
    $phone = $student->phone ?? '';
    $socialLink = $student->social_link ?? '';
    $avatarUrl = $student->avatar_path ? asset('storage/' . $student->avatar_path) : null;
    $initialTab = request()->query('tab') === 'cv' ? 'cv' : 'profil';
    $stories = $stories ?? collect();
    $experiences = $experiences ?? collect();
    $isOwner = $isOwner ?? false;
    $contactExtras = array_values(array_filter([$phone, $socialLink]));
    $contactLine = $studentEmail . ' • NIM ' . $studentNim . ' • ' . $studentFaculty . ', Telkom University' . ($contactExtras ? ' • ' . implode(' • ', $contactExtras) : '');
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
                <button type="button" role="tab" aria-selected="{{ $initialTab === 'profil' ? 'true' : 'false' }}" aria-controls="panel-profil" id="tab-profil"
                    onclick="switchPortfolioTab('profil')"
                    class="pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap {{ $initialTab === 'profil' ? 'bg-[#000B7F] text-[#FFFFFF]' : 'bg-transparent text-[#000B7F] hover:bg-white/70' }}">
                    Profil &amp; Cerita
                </button>
                <button type="button" role="tab" aria-selected="{{ $initialTab === 'cv' ? 'true' : 'false' }}" aria-controls="panel-cv" id="tab-cv"
                    onclick="switchPortfolioTab('cv')"
                    class="pf-tab px-4 py-2 min-h-[44px] rounded-full font-label-md text-label-md font-semibold whitespace-nowrap {{ $initialTab === 'cv' ? 'bg-[#000B7F] text-[#FFFFFF]' : 'bg-transparent text-[#000B7F] hover:bg-white/70' }}">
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

    @if(session('success'))
        <div role="alert" class="no-print mb-5 px-4 py-3 rounded-2xl bg-[#CBF36A] text-[#143D2D] font-label-md text-label-md font-semibold flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="no-print mb-5 px-4 py-3 rounded-2xl bg-error-container text-on-error-container font-body-sm text-body-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- TAB 1: PROFIL & CERITA --}}
    <div id="panel-profil" role="tabpanel" aria-labelledby="tab-profil" class="no-print {{ $initialTab === 'profil' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="lg:col-span-4 bg-surface-card border border-border-subtle rounded-[24px] overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-[#000B7F] via-[#0047BB] to-[#0096FF]"></div>
            <div class="px-6 pb-6 -mt-12 flex flex-col items-start gap-4">
                <div class="relative">
                    @if($avatarUrl)
                        <img id="profileAvatarImg" src="{{ $avatarUrl }}" alt="Foto {{ $studentName }}" class="w-24 h-24 rounded-full object-cover ring-4 ring-white shadow-md"/>
                    @else
                        <div id="profileAvatarFallback" class="w-24 h-24 rounded-full bg-[#000B7F] text-[#CBF36A] ring-4 ring-white flex items-center justify-center font-headline-lg text-headline-lg font-bold shadow-md">
                            {{ $initials }}
                        </div>
                    @endif

                    @if($isOwner)
                        <form id="avatarUploadForm" action="{{ route('portfolio.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tab" value="profil"/>
                            <label for="profilePhotoInput" title="Ubah foto profil" class="absolute bottom-0 right-0 w-9 h-9 rounded-full bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] flex items-center justify-center shadow cursor-pointer border-2 border-white">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_camera</span>
                                <input id="profilePhotoInput" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" onchange="this.form.submit()" class="sr-only"/>
                            </label>
                        </form>
                    @endif
                </div>

                <div class="space-y-1 w-full">
                    <h2 class="font-headline-md text-headline-md text-text-primary font-bold">{{ $studentName }}</h2>
                    <p id="profileHeadlineDisplay" class="font-label-md text-label-md text-[#0047BB] font-semibold">{{ $headline }}</p>
                    <p class="font-body-sm text-body-sm text-text-muted">{{ $studentFaculty }} &bull; Telkom University</p>
                </div>

                <p id="profileBioDisplay" class="font-body-sm text-body-sm text-text-primary leading-relaxed">
                    {{ $summary }}
                </p>

                <div class="w-full pt-3 border-t border-border-subtle flex items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-label-sm font-bold">
                        Level {{ $studentLevel }} &bull; {{ number_format($studentXp) }} XP
                    </span>
                    @if($isOwner)
                        <button type="button" onclick="switchPortfolioTab('cv')" class="font-label-sm text-label-sm text-[#0047BB] font-semibold hover:underline">
                            Edit Profil &rarr;
                        </button>
                    @endif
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
            @if($isOwner)
                <form id="storyComposerForm" action="{{ route('portfolio.stories.store') }}" method="POST" enctype="multipart/form-data" class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 flex flex-col gap-3.5">
                    @csrf
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Bagikan Cerita &amp; Pencapaian</h2>
                        <span class="font-label-sm text-[12px] text-text-muted">Tersimpan di profil Anda</span>
                    </div>
                    <textarea id="storyContentInput" name="content" rows="3" required maxlength="1500" placeholder="Ceritakan proyek terbaru, lomba yang baru diikuti, atau pengalaman belajar Anda..." class="w-full px-4 py-3 rounded-2xl bg-surface-container-low font-body-md text-body-md text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25 resize-y"></textarea>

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
                            <input id="storyPhotoInput" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only"/>
                        </label>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 min-h-[44px] rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-md text-label-md font-semibold transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                            <span>Posting Cerita</span>
                        </button>
                    </div>
                </form>
            @endif

            <div id="storyFeedList" class="flex flex-col gap-4">
                @forelse($stories as $story)
                    <article class="bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="" class="w-10 h-10 rounded-full object-cover shrink-0"/>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-[#EDF0FD] text-[#000B7F] flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
                                        {{ $initials }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-label-lg text-label-lg text-text-primary font-semibold truncate">{{ $studentName }}</p>
                                    <p class="font-body-sm text-[12px] text-text-muted truncate">{{ $headline }} &bull; {{ $story->created_at?->format('d M Y') }}</p>
                                </div>
                            </div>
                            @if($isOwner)
                                <form action="{{ route('portfolio.stories.destroy', $story) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus cerita" class="text-text-muted hover:text-error p-1.5 rounded-full transition-colors">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete_outline</span>
                                    </button>
                                </form>
                            @endif
                        </div>

                        <p class="font-body-md text-body-md text-text-primary leading-relaxed whitespace-pre-line">{{ $story->content }}</p>

                        @if($story->photo_path)
                            <div class="mt-3 rounded-2xl overflow-hidden border border-border-subtle">
                                <img src="{{ asset('storage/' . $story->photo_path) }}" alt="Foto cerita {{ $studentName }}" class="w-full max-h-80 object-cover"/>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="bg-surface-card border border-border-subtle rounded-[24px] p-8 text-center text-text-muted font-body-sm text-body-sm">
                        Belum ada cerita yang dibagikan.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- TAB 2: CV ATS (PDF) + PERSONALISASI + PENGALAMAN/PROYEK --}}
    <div id="panel-cv" role="tabpanel" aria-labelledby="tab-cv" class="{{ $initialTab === 'cv' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <aside class="no-print lg:col-span-4 bg-surface-card border border-border-subtle rounded-[24px] p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-border-subtle">
                <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Personalisasi CV</h2>
                @if(!$isOwner)
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EDF0FD] text-[#000B7F] text-[11px] font-semibold">Mode Baca</span>
                @endif
            </div>

            @if($isOwner)
                <form action="{{ route('portfolio.profile.update') }}" method="POST" class="flex flex-col gap-3.5">
                    @csrf
                    <input type="hidden" name="tab" value="cv"/>

                    <div class="flex flex-col gap-1.5">
                        <label for="cvHeadlineInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Headline / Posisi Tujuan</label>
                        <input id="cvHeadlineInput" name="headline" type="text" maxlength="140" value="{{ $headline }}" placeholder="Contoh: Software Engineer Intern" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="cvSummaryInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Ringkasan Profesional</label>
                        <textarea id="cvSummaryInput" name="bio" rows="3" maxlength="1000" placeholder="Tulis ringkasan singkat diri Anda..." class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25 resize-y">{{ $summary }}</textarea>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="cvSkillsInput" class="font-label-sm text-label-sm text-text-primary font-semibold">Keahlian (pisahkan dengan koma)</label>
                        <input id="cvSkillsInput" name="skills" type="text" maxlength="500" value="{{ $skills }}" placeholder="Laravel, SQL, Python, UI/UX" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="cvPhoneInput" class="font-label-sm text-label-sm text-text-primary font-semibold">No. Telepon (Opsional)</label>
                            <input id="cvPhoneInput" name="phone" type="text" maxlength="40" value="{{ $phone }}" placeholder="+62 812-xxxx-xxxx" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="cvLinkInput" class="font-label-sm text-label-sm text-text-primary font-semibold">LinkedIn / GitHub (Opsional)</label>
                            <input id="cvLinkInput" name="social_link" type="text" maxlength="255" value="{{ $socialLink }}" placeholder="linkedin.com/in/username" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low font-body-sm text-body-sm text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25"/>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-md text-label-md font-semibold transition-colors">
                        Simpan Perubahan Profil
                    </button>
                </form>

                <div class="pt-3 border-t border-border-subtle space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-label-sm text-label-sm text-text-primary font-semibold">Pengalaman / Proyek Tambahan</p>
                        <button type="button" id="btnToggleAddExp" class="font-label-sm text-[12px] text-[#0047BB] font-semibold hover:underline">
                            + Tambah
                        </button>
                    </div>

                    <form id="addExpForm" action="{{ route('portfolio.experiences.store') }}" method="POST" class="hidden p-3.5 rounded-2xl bg-[#EDF0FD]/70 border border-[#C2CDFF] flex flex-col gap-2.5">
                        @csrf
                        <input name="title" type="text" required maxlength="140" placeholder="Judul proyek / posisi (misal: Backend Intern)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                        <input name="organization" type="text" maxlength="140" placeholder="Organisasi / Instansi (misal: Lab RPL Tel-U)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                        <input name="period" type="text" maxlength="80" placeholder="Periode (misal: Jan 2026 - Sekarang)" class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary"/>
                        <textarea name="description" rows="2" maxlength="600" placeholder="Hasil atau kontribusi utama (1 kalimat)..." class="w-full px-3 py-2 rounded-xl bg-white font-body-sm text-body-sm text-text-primary resize-y"></textarea>
                        <button type="submit" class="w-full py-2 min-h-[40px] rounded-full bg-[#000B7F] hover:bg-[#0047BB] text-white font-label-sm text-label-sm font-semibold">
                            Simpan ke CV
                        </button>
                    </form>

                    @if($experiences->isNotEmpty())
                        <div id="customExpManageList" class="space-y-1.5">
                            @foreach($experiences as $exp)
                                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-surface-container-low text-[12.5px]">
                                    <span class="truncate font-medium text-text-primary">{{ $exp->title }}</span>
                                    <form action="{{ route('portfolio.experiences.destroy', $exp) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-text-muted hover:text-error shrink-0 font-semibold">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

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
                        {{ $headline }}
                    </p>
                    <p id="cvContactPreview" class="text-[12.5px] text-[#374151] leading-relaxed">
                        {{ $contactLine }}
                    </p>
                </header>

                <section class="space-y-1.5">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Ringkasan Profesional
                    </h3>
                    <p id="cvSummaryPreview" class="text-[13.5px] leading-relaxed text-[#1F2937]">
                        {{ $summary }}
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

                    @foreach($experiences as $exp)
                        <div class="space-y-1">
                            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                <p class="text-[14px] font-bold text-[#111827]">{{ $exp->title }}</p>
                                @if($exp->period)
                                    <span class="text-[12px] text-[#4B5563] font-medium shrink-0">{{ $exp->period }}</span>
                                @endif
                            </div>
                            @if($exp->organization)
                                <p class="text-[12.5px] text-[#374151] font-medium">{{ $exp->organization }}</p>
                            @endif
                            @if($exp->description)
                                <ul class="list-disc pl-5 text-[13px] text-[#1F2937] space-y-0.5 leading-relaxed">
                                    <li>{{ $exp->description }}</li>
                                </ul>
                            @endif
                        </div>
                    @endforeach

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
                        @if($experiences->isEmpty())
                            <p class="text-[13px] text-[#6B7280] italic">
                                Belum ada prestasi terverifikasi. Ajukan bukti kegiatan atau tambahkan pengalaman manual di panel kiri.
                            </p>
                        @endif
                    @endforelse
                </section>

                <section class="space-y-1.5">
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.12em] text-[#111827] border-b border-[#D1D5DB] pb-1">
                        Keahlian
                    </h3>
                    <p id="cvSkillsPreview" class="text-[13.5px] leading-relaxed text-[#1F2937]">
                        {{ $skills }}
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
        const baseContact = @json($studentEmail . ' • NIM ' . $studentNim . ' • ' . $studentFaculty . ', Telkom University');
        const headlineIn = document.getElementById('cvHeadlineInput');
        const summaryIn = document.getElementById('cvSummaryInput');
        const skillsIn = document.getElementById('cvSkillsInput');
        const phoneIn = document.getElementById('cvPhoneInput');
        const linkIn = document.getElementById('cvLinkInput');

        function syncPreview() {
            const headline = (headlineIn?.value || '').trim() || 'Mahasiswa Telkom University';
            const headlineOut = document.getElementById('cvHeadlinePreview');
            const summaryOut = document.getElementById('cvSummaryPreview');
            const skillsOut = document.getElementById('cvSkillsPreview');
            const contactOut = document.getElementById('cvContactPreview');

            if (headlineOut) headlineOut.textContent = headline;
            if (summaryOut && summaryIn) summaryOut.textContent = summaryIn.value.trim();
            if (skillsOut && skillsIn) skillsOut.textContent = skillsIn.value.trim();
            if (contactOut) {
                const extras = [phoneIn?.value.trim(), linkIn?.value.trim()].filter(Boolean);
                contactOut.textContent = extras.length ? baseContact + ' • ' + extras.join(' • ') : baseContact;
            }
        }

        [headlineIn, summaryIn, skillsIn, phoneIn, linkIn].forEach(el => el?.addEventListener('input', syncPreview));

        document.getElementById('toggleBadges')?.addEventListener('change', function () {
            document.getElementById('cvBadgesSection')?.classList.toggle('hidden', !this.checked);
        });
        document.getElementById('toggleXp')?.addEventListener('change', function () {
            document.getElementById('cvXpLine')?.classList.toggle('hidden', !this.checked);
        });
        document.querySelectorAll('.sub-toggle').forEach(cb => {
            cb.addEventListener('change', function () {
                const id = this.getAttribute('data-sub-toggle');
                document.querySelector('[data-sub-item="' + id + '"]')?.classList.toggle('hidden', !this.checked);
            });
        });

        document.getElementById('btnToggleAddExp')?.addEventListener('click', () => {
            document.getElementById('addExpForm')?.classList.toggle('hidden');
        });

        document.getElementById('storyPhotoInput')?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById('storyPhotoPreviewImg');
                const wrap = document.getElementById('storyPhotoPreviewWrap');
                if (img && wrap) {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(file);
        });

        document.getElementById('btnRemoveStoryPhoto')?.addEventListener('click', () => {
            document.getElementById('storyPhotoPreviewWrap')?.classList.add('hidden');
            const input = document.getElementById('storyPhotoInput');
            if (input) input.value = '';
        });

        document.getElementById('btnExportPdf')?.addEventListener('click', () => {
            switchPortfolioTab('cv');
            setTimeout(() => window.print(), 100);
        });
    })();
</script>
@endsection
