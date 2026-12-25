@extends('layouts.app')

@section('title', 'Pengajuan Misi | CampusQuest')

@section('content')
@php
    $activeMission = $selectedMission ?? $missions->first();
    $joinedIds = $registeredIds ?? [];
    $joinedMissions = $missions->filter(fn ($m) => in_array($m->id, $joinedIds, true));
    $otherMissions = $missions->reject(fn ($m) => in_array($m->id, $joinedIds, true));
    $activeIsJoined = $activeMission && in_array($activeMission->id, $joinedIds, true);
@endphp

<div class="flex flex-col w-full pb-12">
    <div class="mb-6">
        <h1 class="font-headline-lg text-headline-lg text-text-primary tracking-tight">Pengajuan Misi</h1>
        <p class="font-body-md text-body-md text-text-muted mt-1">
            Unggah bukti kegiatan untuk divalidasi verifikator dan klaim XP.
        </p>

        @if(session('success'))
            <div role="alert" class="mt-4 px-4 py-3 rounded-2xl bg-[#CBF36A] text-[#143D2D] font-label-md text-label-md font-semibold flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mt-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container font-body-sm text-body-sm">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('submissions.store') }}" method="POST" id="submissionMainForm" class="lg:col-span-7 bg-surface-card p-6 sm:p-7 rounded-[24px] border border-border-subtle flex flex-col gap-5">
            @csrf

            @if($activeMission)
                <div class="rounded-2xl bg-[#000B7F] text-white p-4 flex items-center gap-4">
                    <img
                        id="activeMissionThumb"
                        src="{{ asset($activeMission->resolvedImagePath()) }}"
                        alt="{{ $activeMission->title }}"
                        width="96"
                        height="54"
                        class="w-24 h-14 rounded-xl object-cover shrink-0 bg-[#EDF0FD]"/>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            <span id="activeMissionCategory" class="px-2.5 py-0.5 rounded-full bg-[#FFF0D9] text-[#5C3400] font-label-sm text-[11px] font-semibold">
                                {{ $activeMission->category }}
                            </span>
                            <span id="activeMissionJoinedBadge" class="{{ $activeIsJoined ? '' : 'hidden' }} px-2.5 py-0.5 rounded-full bg-[#0096FF] text-[#091128] font-label-sm text-[11px] font-semibold">
                                Sudah Diikuti
                            </span>
                        </div>
                        <p id="activeMissionTitle" class="font-headline-sm text-[15px] leading-snug text-white font-semibold truncate">
                            {{ $activeMission->title }}
                        </p>
                        <p id="activeMissionPartner" class="font-body-sm text-[12px] text-[#C2CDFF] truncate">
                            {{ $activeMission->resolvedPartnerName() }}
                        </p>
                    </div>
                    <span id="activeMissionXp" class="px-3 py-1 rounded-full bg-[#CBF36A] text-[#143D2D] font-label-sm text-label-sm font-bold shrink-0">
                        +{{ $activeMission->xp_reward }} XP
                    </span>
                </div>
            @endif

            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-text-primary font-semibold" for="select-quest">Kegiatan / Misi <span class="text-error">*</span></label>
                    <select name="mission_id" id="select-quest" onchange="updateSelectedQuestMeta(this)" class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-transparent focus:border-[#0047BB] font-body-md text-body-md text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25 transition-all cursor-pointer" required>
                        @if($joinedMissions->isNotEmpty())
                            <optgroup label="Sudah Diikuti">
                                @foreach($joinedMissions as $mission)
                                    <option
                                        value="{{ $mission->id }}"
                                        {{ $activeMission && $activeMission->id === $mission->id ? 'selected' : '' }}
                                        data-xp="{{ $mission->xp_reward }}"
                                        data-category="{{ $mission->category }}"
                                        data-title="{{ $mission->title }}"
                                        data-partner="{{ $mission->resolvedPartnerName() }}"
                                        data-image="{{ asset($mission->resolvedImagePath()) }}"
                                        data-joined="1">
                                        {{ $mission->title }} (+{{ $mission->xp_reward }} XP)
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Kegiatan Lainnya">
                                @foreach($otherMissions as $mission)
                                    <option
                                        value="{{ $mission->id }}"
                                        {{ $activeMission && $activeMission->id === $mission->id ? 'selected' : '' }}
                                        data-xp="{{ $mission->xp_reward }}"
                                        data-category="{{ $mission->category }}"
                                        data-title="{{ $mission->title }}"
                                        data-partner="{{ $mission->resolvedPartnerName() }}"
                                        data-image="{{ asset($mission->resolvedImagePath()) }}"
                                        data-joined="0">
                                        {{ $mission->title }} (+{{ $mission->xp_reward }} XP)
                                    </option>
                                @endforeach
                            </optgroup>
                        @else
                            @foreach($missions as $mission)
                                <option
                                    value="{{ $mission->id }}"
                                    {{ $activeMission && $activeMission->id === $mission->id ? 'selected' : '' }}
                                    data-xp="{{ $mission->xp_reward }}"
                                    data-category="{{ $mission->category }}"
                                    data-title="{{ $mission->title }}"
                                    data-partner="{{ $mission->resolvedPartnerName() }}"
                                    data-image="{{ asset($mission->resolvedImagePath()) }}"
                                    data-joined="0">
                                    {{ $mission->title }} (+{{ $mission->xp_reward }} XP)
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-text-primary font-semibold" for="select-student">Mahasiswa <span class="text-error">*</span></label>
                    <select name="user_id" id="select-student" class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-transparent focus:border-[#0047BB] font-body-md text-body-md text-text-primary focus:bg-surface-card focus:ring-2 focus:ring-primary/25 transition-all cursor-pointer" required>
                        @foreach($students as $stu)
                            <option value="{{ $stu->id }}" {{ (auth()->id() ? $stu->id === auth()->id() : $stu->nim === '103032400078') ? 'selected' : '' }}>
                                {{ $stu->name }} ({{ $stu->nim }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <span class="font-label-md text-label-md text-text-primary font-semibold">Peran Partisipasi</span>
                <input type="hidden" name="participation_role" id="participationRoleInput" value="Peserta / Individu"/>
                <div class="flex flex-wrap gap-2" id="role-container" role="group" aria-label="Pilih Peran Mahasiswa">
                    @foreach(['Peserta / Individu', 'Ketua Tim', 'Anggota Inti', 'Panitia Pelaksana'] as $index => $role)
                        <button
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                            class="role-btn px-3.5 py-2 min-h-[44px] rounded-full font-label-md text-label-md transition-all {{ $index === 0 ? 'bg-[#0096FF] text-[#091128] font-semibold' : 'bg-[#EDF0FD] text-[#000B7F] hover:bg-[#C2CDFF]' }}"
                            data-role="{{ $role }}"
                            type="button">
                            {{ $role }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-2.5">
                <label class="font-label-md text-label-md text-text-primary font-semibold" for="proofFileNameInput">Bukti Kegiatan <span class="text-error">*</span></label>
                <label for="fileUploadInput" class="group rounded-2xl bg-[#EDF0FD]/75 hover:bg-[#EDF0FD] px-5 py-4 flex items-center gap-4 cursor-pointer border border-dashed border-[#C2CDFF] transition-colors">
                    <div class="w-11 h-11 rounded-xl bg-[#0047BB] text-white flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">cloud_upload</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-label-md text-label-md text-[#000B7F] font-semibold truncate" id="fileDropLabel">Pilih file sertifikat, SK, atau dokumentasi</p>
                        <p class="font-body-sm text-body-sm text-text-muted">PDF, JPG, atau PNG (maks. 5 MB)</p>
                    </div>
                    <input id="fileUploadInput" accept=".pdf,.png,.jpg,.jpeg" class="sr-only" type="file" onchange="handleFileSelected(this)"/>
                </label>
                <input
                    id="proofFileNameInput"
                    name="proof_file_name"
                    required
                    placeholder="Nama file bukti (contoh: Sertifikat_Hackathon_2026.pdf)"
                    class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-transparent focus:border-[#0047BB] font-body-md text-body-md text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25 transition-all"
                    type="text"/>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-text-primary font-semibold" for="input-notes">
                    Catatan untuk Verifikator <span class="font-normal text-text-muted">(Opsional)</span>
                </label>
                <textarea
                    name="notes"
                    id="input-notes"
                    rows="2"
                    placeholder="Link drive bukti, nomor surat tugas, atau keterangan singkat jika perlu..."
                    class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-transparent focus:border-[#0047BB] font-body-md text-body-md text-text-primary placeholder:text-text-muted focus:bg-surface-card focus:ring-2 focus:ring-primary/25 transition-all resize-y"></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-2 border-t border-border-subtle">
                <a href="{{ route('missions.index') }}" class="w-full sm:w-auto px-5 py-2.5 min-h-[44px] rounded-full bg-surface-card border border-border-subtle hover:bg-[#EDF0FD] text-[#000B7F] font-label-md text-label-md font-semibold transition-colors inline-flex items-center justify-center">
                    Kembali ke Katalog
                </a>
                <button class="w-full sm:w-auto px-7 py-3 min-h-[44px] rounded-full bg-[#CBF36A] hover:bg-[#BCE853] text-[#143D2D] font-label-md text-label-md font-bold transition-colors inline-flex items-center justify-center gap-2" id="submit-btn" type="submit">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                    <span id="submitBtnText">Kirim Pengajuan (+{{ $activeMission->xp_reward ?? 150 }} XP)</span>
                </button>
            </div>
        </form>

        <aside class="lg:col-span-5 bg-surface-card p-6 rounded-[24px] border border-border-subtle flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-headline-sm text-headline-sm text-[#000B7F]">Riwayat Pengajuan</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-[#EDF0FD] text-[#000B7F] font-label-sm text-label-sm font-bold">{{ $submissions->count() }}</span>
            </div>

            <div class="divide-y divide-border-subtle">
                @forelse($submissions->take(6) as $sub)
                    <div class="py-3.5 first:pt-1 last:pb-1 flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="font-label-md text-label-md text-text-primary font-semibold truncate">{{ $sub->mission->title ?? 'Misi Kampus' }}</p>
                            <p class="font-body-sm text-body-sm text-text-muted truncate mt-0.5">
                                {{ $sub->user->name ?? 'Mahasiswa' }} &bull; {{ $sub->proof_file }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $sub->status === 'Disetujui' ? 'bg-[#CBF36A] text-[#143D2D]' : ($sub->status === 'Ditolak' ? 'bg-error-container text-on-error-container' : 'bg-[#FFF0D9] text-[#5C3400]') }}">
                                {{ $sub->status }}
                            </span>
                            <span class="font-label-sm text-label-sm text-[#0047BB] font-semibold">+{{ $sub->mission->xp_reward ?? 0 }} XP</span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-text-muted font-body-sm text-body-sm">
                        Belum ada riwayat pengajuan.
                    </p>
                @endforelse
            </div>
        </aside>
    </div>
</div>

<script>
    function updateSelectedQuestMeta(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        const xp = option.getAttribute('data-xp') || '150';
        const cat = option.getAttribute('data-category') || 'Akademik';
        const title = option.getAttribute('data-title') || '';
        const partner = option.getAttribute('data-partner') || '';
        const image = option.getAttribute('data-image') || '';
        const joined = option.getAttribute('data-joined') === '1';

        const thumbEl = document.getElementById('activeMissionThumb');
        if (thumbEl && image) {
            thumbEl.src = image;
            thumbEl.alt = title;
        }
        const catEl = document.getElementById('activeMissionCategory');
        if (catEl) catEl.textContent = cat;
        const titleEl = document.getElementById('activeMissionTitle');
        if (titleEl) titleEl.textContent = title;
        const partnerEl = document.getElementById('activeMissionPartner');
        if (partnerEl) partnerEl.textContent = partner;
        const xpEl = document.getElementById('activeMissionXp');
        if (xpEl) xpEl.textContent = '+' + xp + ' XP';
        const joinedEl = document.getElementById('activeMissionJoinedBadge');
        if (joinedEl) joinedEl.classList.toggle('hidden', !joined);

        const btnText = document.getElementById('submitBtnText');
        if (btnText) btnText.textContent = 'Kirim Pengajuan (+' + xp + ' XP)';
    }

    function handleFileSelected(inputEl) {
        if (inputEl.files && inputEl.files[0]) {
            const fileName = inputEl.files[0].name;
            document.getElementById('proofFileNameInput').value = fileName;
            document.getElementById('fileDropLabel').textContent = fileName;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const roleButtons = document.querySelectorAll('.role-btn');
        const roleInput = document.getElementById('participationRoleInput');
        roleButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                roleButtons.forEach(b => {
                    b.className = 'role-btn px-3.5 py-2 min-h-[44px] rounded-full font-label-md text-label-md transition-all bg-[#EDF0FD] text-[#000B7F] hover:bg-[#C2CDFF]';
                    b.setAttribute('aria-pressed', 'false');
                });
                this.className = 'role-btn px-3.5 py-2 min-h-[44px] rounded-full font-label-md text-label-md transition-all bg-[#0096FF] text-[#091128] font-semibold';
                this.setAttribute('aria-pressed', 'true');
                if (roleInput) {
                    roleInput.value = this.getAttribute('data-role') || 'Peserta / Individu';
                }
            });
        });

        const form = document.getElementById('submissionMainForm');
        const submitBtn = document.getElementById('submit-btn');
        if (form && submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                document.getElementById('submitBtnText').textContent = 'Mengirim...';
            });
        }
    });
</script>
@endsection
