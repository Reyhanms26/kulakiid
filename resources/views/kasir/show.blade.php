@extends('layouts.app')@section('title',$order->order_no)@section('content')
<div class="card p-4 mx-auto" style="max-width:640px"><div class="text-center text-muted">Nomor pesanan</div><div class="no">{{ $order->order_no }}</div>
<p class="text-center">@include('partials.badge',['k'=>$order->status,'t'=>$order->status_label]) @include('partials.badge',['k'=>$order->payment_status,'t'=>$order->pay_label]) · {{ ucfirst($order->payment_method) }} · {{ $order->created_at->format('d/m/Y H:i') }} WIB</p>
<table class="table"><tbody>@foreach($order->items as $i)<tr><td>{{ $i->name }}</td><td>{{ $i->qty }}</td><td class="text-end">Rp{{ number_format($i->price*$i->qty,0,',','.') }}</td></tr>@endforeach</tbody></table>
<p><b>Total Rp{{ number_format($order->total,0,',','.') }}</b>@if($order->cash_received) · Tunai Rp{{ number_format($order->cash_received,0,',','.') }} · Kembalian Rp{{ number_format($order->cash_received-$order->total,0,',','.') }}@endif</p>
@if($order->note)<p>Catatan: {{ $order->note }}</p>@endif
@if($order->jobs->count())<p>@foreach($order->jobs as $j)Dapur {{ $j->kitchen }}: @include('partials.badge',['k'=>$j->status,'t'=>ucfirst($j->status)]) @endforeach</p>@endif
@if($order->handed_over_at)<p>Diserahkan {{ $order->handed_over_at->format('d/m/Y H:i') }} WIB</p>@endif
@unless($readonly)
@if($order->payment_status==='menunggu' && $order->payment_method==='qris' && !$offShift)
 <div class="text-center">@if($order->qr_url)<img class="qr img-fluid" src="{{ $order->qr_url }}" alt="QRIS">@else<p class="text-danger">QR belum tersedia (periksa MIDTRANS_SERVER_KEY).</p>@endif<p>Scan QRIS · menunggu pembayaran terverifikasi Midtrans.</p>
 <form method="post" action="{{ route('kasir.qris',$order) }}">@csrf<button class="btn btn-primary">Cek status pembayaran</button></form></div>
@elseif($order->payment_status==='menunggu' && $order->payment_method==='transfer' && !$offShift)
 <p>Instruksi transfer: rekening ditetapkan pengelola. Aturan verifikasi final belum ditentukan; verifikasi manual dicatat di log.</p>
 <form method="post" action="{{ route('kasir.transfer',$order) }}">@csrf<button class="btn btn-primary">Verifikasi manual: terima</button></form>
@endif
@if($order->status==='selesai' && !$offShift)<hr><h2 class="h5">Pemeriksaan akhir</h2>
<form method="post" action="{{ route('kasir.handover',$order) }}">@csrf @foreach($order->items as $i)<div class="form-check"><input class="form-check-input chk" type="checkbox" name="checked[]" value="{{ $i->id }}" id="i{{ $i->id }}"><label class="form-check-label" for="i{{ $i->id }}">{{ $i->qty }} × {{ $i->name }}</label></div>@endforeach
<button id="hb" class="btn btn-accent mt-3" disabled>Semua sesuai, serahkan</button></form>
@push('scripts')<script>const c=[...document.querySelectorAll('.chk')];c.forEach(x=>x.onchange=()=>document.getElementById('hb').disabled=!c.every(y=>y.checked))</script>@endpush @endif
<a href="{{ route('kasir.order') }}" class="btn btn-outline-primary mt-3 noprint">Pesanan baru</a> <button class="btn btn-outline-secondary mt-3 noprint" onclick="print()">Cetak struk</button>
@else<a href="{{ route('monitor.kasir') }}" class="btn btn-outline-primary">Kembali</a>@endunless</div>@endsection
