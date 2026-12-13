@extends('layouts.app')@section('title','Jadwal Shift')@section('content')
<h1>Jadwal Shift</h1><p class="text-muted">Pagi 11.00–17.00 WIB · Sore 17.00–23.00 WIB (Asia/Jakarta)</p>
<form class="mb-3"><input type="date" name="date" value="{{ $date }}" class="form-control w-auto d-inline-block" aria-label="Tanggal" onchange="this.form.submit()"></form>
<div class="row g-3">@foreach(['pagi'=>$pagi,'sore'=>$sore] as $s=>$rows)<div class="col-md-6"><div class="card p-3"><h2 class="h5">Shift {{ ucfirst($s) }}</h2>
@forelse($rows as $r)<div class="d-flex justify-content-between border-bottom py-2">{{ $r->user->name }} ({{ $r->user->role_label }})<form method="post" action="{{ route('admin.shifts.destroy',$r) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-secondary">Hapus</button></form></div>@empty<p class="text-muted">Belum ada penugasan.</p>@endforelse
<form method="post" action="{{ route('admin.shifts.store') }}" class="d-flex gap-2 mt-3">@csrf<input type="hidden" name="date" value="{{ $date }}"><input type="hidden" name="shift" value="{{ $s }}">
<select name="user_id" class="form-select" aria-label="Karyawan">@foreach($staff as $u)<option value="{{ $u->id }}">{{ $u->name }} – {{ $u->role_label }}</option>@endforeach</select><button class="btn btn-primary">Tambah</button></form></div></div>@endforeach</div>
<div class="card p-3 mt-3"><b>Belum dijadwalkan:</b> {{ $unassigned->pluck('name')->join(', ') ?: '—' }}</div>@endsection
