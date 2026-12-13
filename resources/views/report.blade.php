@extends('layouts.app')@section('title','Laporan')@section('content')
<div class="d-flex justify-content-between flex-wrap align-items-end mb-3"><div><h1>Laporan</h1><p class="text-muted mb-0">Dibuat {{ now()->format('d/m/Y H:i') }} WIB</p></div>
<div class="d-flex gap-2 noprint"><a class="btn btn-primary" href="{{ route('report.csv',request()->query()) }}">Unduh CSV</a><a class="btn btn-outline-primary" href="{{ route('report.pdf',request()->query()) }}">Unduh PDF</a></div></div>
@include('partials.filter',['route'=>'report'])
<div class="card p-3 mb-3"><h2 class="h5">Analisis periode {{ $name }}</h2><p class="mb-0">{{ \App\Services\Analytics::narrative($d,$label) }}</p></div>
@include('partials.kpi')
<div class="card p-2 mt-3 table-responsive"><table class="table table-sm"><thead><tr><th>No. pesanan</th><th>Tanggal</th><th>Masuk</th><th>Dapur</th><th>Karyawan</th><th>Mulai</th><th>Selesai</th><th>Menit produksi</th><th>Menit total</th><th>Status</th></tr></thead><tbody>
@forelse($d['orders'] as $o)@foreach($o->jobs as $j)<tr><td>{{ $o->order_no }}</td><td>{{ $o->created_at->format('d/m/Y') }}</td><td>{{ $o->created_at->format('H:i') }}</td><td>Dapur {{ $j->kitchen }}</td><td>{{ $j->user?->name }}</td><td>{{ $j->started_at?->format('H:i') }}</td><td>{{ $j->finished_at?->format('H:i') }}</td><td>{{ $j->minutes }}</td><td>{{ $o->handed_over_at?round($o->created_at->diffInSeconds($o->handed_over_at)/60,1):'' }}</td><td>{{ $o->status_label }}</td></tr>@endforeach
@empty<tr><td colspan="10" class="text-muted">Data tidak cukup untuk periode ini.</td></tr>@endforelse</tbody></table></div>@endsection
