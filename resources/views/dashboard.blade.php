@extends('layouts.app')@section('title','Dashboard')@section('content')
<h1>Dashboard monitoring</h1><p class="text-muted">Ringkasan operasional berdasarkan data pada periode terpilih.</p>
@include('partials.filter',['route'=>'dashboard'])
<div class="row g-3 mb-3"><div class="col"><div class="card kpi p-3"><small class="text-muted">Total Pesanan</small><div class="v">{{ $d['count'] }}</div></div></div>
@foreach(['menunggu'=>'Menunggu','diproses'=>'Diproses','selesai'=>'Selesai','diserahkan'=>'Diserahkan'] as $k=>$l)<div class="col"><div class="card kpi p-3"><small class="text-muted">{{ $l }}</small><div class="v">{{ $d['status'][$k] ?? 0 }}</div></div></div>@endforeach</div>
<div class="card p-3 mb-3"><h2 class="h5">Temuan dari data</h2>@if($d['count'])<ul class="mb-0"><li>{{ $d['count'] }} pesanan; {{ $d['mixed'] }} lintas dapur.</li>@if($d['sold']->count())<li>Produk terlaris: {{ $d['sold']->keys()->first() }} ({{ $d['sold']->first() }} porsi).</li>@endif @if($d['hours']->count())<li>Jam tersibuk: {{ $d['hours']->sortDesc()->keys()->first() }} WIB.</li>@endif<li>{{ collect($d['kpis'])->where('ok',false)->count() }} KPI belum tercapai.</li></ul>@else<p class="text-muted mb-0">Data belum cukup untuk menarik kesimpulan.</p>@endif</div>
@include('partials.kpi')
<small class="text-muted">Target KPI mengikuti config/kulaki.php (nilai contoh; sesuaikan dengan master KPI).</small>
<div class="row g-3 mt-1">
@foreach(['c1'=>'Pesanan per dapur','c2'=>'Tren waktu produksi (menit/hari)','c3'=>'Jam tersibuk (WIB)','c4'=>'Utilisasi dapur (%) vs target','c5'=>'Pekerjaan per karyawan','c6'=>'Produk terjual (qty, 8 teratas)'] as $id=>$t)
<div class="col-lg-6"><div class="card p-3"><h3 class="h6">{{ $t }}</h3><div style="height:240px"><canvas id="{{ $id }}"></canvas></div></div></div>@endforeach</div>
<div class="card p-3 mt-3 table-responsive"><h2 class="h5">Produktivitas karyawan</h2><table class="table"><thead><tr><th>Karyawan</th><th>Peran</th><th>Pekerjaan</th><th>Rata-rata menit</th></tr></thead><tbody>
@forelse($d['cooks'] as $n=>$c)<tr><td>{{ $n }}</td><td>Koki</td><td>{{ $c['n'] }}</td><td>{{ $c['avg'] }}</td></tr>@empty<tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>@endforelse</tbody></table></div>
@php $chart=['pk'=>$d['perKitchen'],'hours'=>$d['hours'],'trend'=>$d['trend'],'util'=>$d['util'],'cooks'=>$d['cooks'],'sold'=>$d['sold'],'T'=>$d['target']]; @endphp
@push('scripts')<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script><script>
const D=@json($chart);
const C=['#6F4E37','#E8B04A','#B3261E','#8a6a50','#2e7d4f'],R='#B3261E',O={maintainAspectRatio:false,plugins:{legend:{display:false}}};
new Chart(c1,{type:'doughnut',data:{labels:['Dapur 1','Dapur 2'],datasets:[{data:[D.pk[1],D.pk[2]],backgroundColor:[C[0],C[1]]}]},options:{maintainAspectRatio:false}});
const tl=Object.keys(D.trend),tv=Object.values(D.trend);
new Chart(c2,{type:'line',data:{labels:tl,datasets:[{data:tv,borderColor:C[0],pointRadius:5,pointBackgroundColor:tv.map(v=>v>D.T.prod_minutes?R:C[4])},{data:tl.map(()=>D.T.prod_minutes),borderColor:R,borderDash:[5,5],pointRadius:0}]},options:O});
new Chart(c3,{type:'bar',data:{labels:Object.keys(D.hours),datasets:[{data:Object.values(D.hours),backgroundColor:C[1]}]},options:O});
new Chart(c4,{type:'bar',data:{labels:['Dapur 1','Dapur 2'],datasets:[{data:[D.util[1],D.util[2]],backgroundColor:[D.util[1]>=D.T.util_percent?C[4]:R,D.util[2]>=D.T.util_percent?C[4]:R]},{type:'line',data:[D.T.util_percent,D.T.util_percent],borderColor:R,borderDash:[5,5],pointRadius:0}]},options:{...O,scales:{y:{max:100,beginAtZero:true}}}});
new Chart(c5,{type:'bar',data:{labels:Object.keys(D.cooks),datasets:[{data:Object.values(D.cooks).map(x=>x.n),backgroundColor:C[3]}]},options:{...O,indexAxis:'y'}});
new Chart(c6,{type:'bar',data:{labels:Object.keys(D.sold),datasets:[{data:Object.values(D.sold),backgroundColor:C[0]}]},options:{...O,indexAxis:'y'}});
</script>@endpush @endsection
