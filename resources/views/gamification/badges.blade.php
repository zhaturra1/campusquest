@extends('layouts.app')

@section('title', 'Kelola Badge | CampusQuest')

@section('content')
<div class="space-y-4 pb-10">
    <h1 class="font-headline-md text-headline-md text-[#000B7F]">Kelola Badge</h1>
    @if(session('success'))<p class="text-[#143D2D] font-semibold">{{ session('success') }}</p>@endif
    @foreach($errors->all() as $error)<p class="text-red-700">{{ $error }}</p>@endforeach

    @foreach($badges->concat([new \App\Models\Badge]) as $badge)
        <form method="POST" class="bg-surface-card rounded-[24px] p-4 border border-border-subtle grid grid-cols-1 md:grid-cols-12 gap-3"
              action="{{ $badge->exists ? route('admin.badges.update', $badge) : route('admin.badges.store') }}">
            @csrf
            @if($badge->exists) @method('PUT') @endif
        <div style="display:flex; flex-wrap:wrap; gap:12px; width:100%">
            <input name="icon" value="{{ $badge->icon ?? '🏅' }}" aria-label="Ikon" class="border rounded-xl p-2" style="width:64px; text-align:center" required>
            <input name="name" value="{{ $badge->name }}" placeholder="Nama badge baru" aria-label="Nama" class="border rounded-xl p-2" style="flex:2 1 180px" required>
            <input name="description" value="{{ $badge->description }}" placeholder="Deskripsi" aria-label="Deskripsi" class="border rounded-xl p-2" style="flex:4 1 240px" required>
            <input type="number" min="0" name="min_xp" value="{{ $badge->min_xp }}" placeholder="Minimal XP" aria-label="Minimal XP" class="border rounded-xl p-2" style="flex:1 1 110px" required>
            <button class="rounded-full bg-[#000B7F] text-white font-semibold p-2" style="flex:0 1 120px">{{ $badge->exists ? 'Simpan' : 'Tambah' }}</button>
        </div>
        </form>
    @endforeach
</div>
@endsection