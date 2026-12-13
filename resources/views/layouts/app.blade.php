<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Kulaki') – Kulaki</title><meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/kulaki.css') }}" rel="stylesheet"></head><body>
@php
$u=auth()->user();
$nav=match($u->role){
 'kasir'=>[['kasir.order','Pesanan'],['kasir.history','Riwayat Pesanan']],
 'koki'=>[['koki.queue','Antrean Dapur'],['koki.history','Riwayat Pesanan']],
 default=>array_merge([['dashboard','Dashboard'],['report','Laporan'],['monitor.kasir','Monitoring Kasir'],['monitor.dapur','Monitoring Dapur']],
   $u->role==='superadmin'?[['admin.menu','Menu'],['admin.users','Karyawan'],['admin.shifts','Jadwal Shift'],['admin.logs','Log Aktivitas']]:[])};
@endphp
<aside class="sidebar"><div class="brand">Kulaki</div><small class="mb-3">Mie Aceh Fusion</small>
@foreach($nav as [$r,$l])<a class="nav-i {{ request()->routeIs($r.'*') ? 'on':'' }}" href="{{ route($r) }}">{{ $l }}</a>@endforeach
<div class="mt-auto small text-white-50">{{ $u->name }}<br>{{ $u->role_label }}@if($u->kitchen) · Dapur {{ $u->kitchen }}@endif @if($u->shift) · {{ ucfirst($u->shift) }}@endif
<form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light mt-2">Keluar</button></form></div></aside>
<main class="content">
@if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($offShift)<div class="alert alert-warning">Anda sedang di luar jam Shift {{ ucfirst($u->currentShift() ?? '-') }} ({{ $u->currentShift()==='sore' ? '17.00–23.00' : '11.00–17.00' }} WIB). Halaman hanya dapat dibaca; tombol aksi dinonaktifkan.</div>@endif
@yield('content')</main>@stack('scripts')</body></html>
