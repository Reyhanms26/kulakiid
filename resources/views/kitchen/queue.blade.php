@extends('layouts.app')@section('title','Dapur '.$k)@section('content')
@unless($readonly)<meta http-equiv="refresh" content="30">@endunless
<div class="d-flex justify-content-between flex-wrap align-items-end mb-3"><div><h1>{{ $readonly?'Monitoring Dapur (read-only)':'Antrean Dapur '.$k.' – Shift '.ucfirst(auth()->user()->shift) }}</h1><p class="text-muted mb-0">Item masuk otomatis sesuai kategori; tidak ada pilihan dapur manual.</p></div>
@if($readonly)<div class="d-flex gap-2">@foreach([1,2] as $x)<a class="btn {{ $x==$k?'btn-primary':'btn-outline-primary' }}" href="{{ route('monitor.dapur',['dapur'=>$x]) }}">Dapur {{ $x }}</a>@endforeach</div>@endif</div>
<div class="row g-3">@foreach(['menunggu'=>'Menunggu','diproses'=>'Sedang Diproses','selesai'=>'Selesai'] as $st=>$title)
<div class="col-lg-4"><h2 class="h5">{{ $title }}</h2>@forelse($board[$st] as $j)
<div class="card job p-3 mb-2"><b>{{ $j->order->order_no }}</b> @if($j->order->jobs->count()>1)<span class="badge-s b-pr">Pesanan lintas dapur</span>@endif
<small class="text-muted">Masuk {{ $j->order->created_at->format('H:i') }} WIB @if($j->status==='diproses') · berjalan {{ $j->started_at->diffInMinutes(now()) }} mnt @endif @if($j->status==='selesai') · {{ $j->minutes }} mnt @endif @if($j->user) · {{ $j->user->name }} @endif</small>
<ul class="my-2">@foreach($j->items as $i)<li>{{ $i->qty }} × {{ $i->name }}</li>@endforeach</ul>@if($j->order->note)<small>Catatan: {{ $j->order->note }}</small>@endif
@if(!$readonly && !$offShift && $st==='menunggu')<form method="post" action="{{ route('koki.start',$j) }}">@csrf<button class="btn btn-sm btn-primary mt-2">Mulai</button></form>@endif
@if(!$readonly && !$offShift && $st==='diproses')<form method="post" action="{{ route('koki.finish',$j) }}">@csrf<button class="btn btn-sm btn-accent mt-2">Selesaikan</button></form>@endif</div>
@empty<p class="text-muted">Kosong.</p>@endforelse</div>@endforeach</div>
@if($history)@include('kitchen.history_table',['history'=>$history,'k'=>$k])@endif @endsection
