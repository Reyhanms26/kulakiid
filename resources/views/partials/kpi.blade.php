<div class="kg">@foreach($d['kpis'] as $k)
<div class="card kpi p-3 {{ $k['ok']===false?'warn':'' }}"><small class="text-muted">{{ $k['id'] }} · {{ $k['name'] }}</small>
<div class="v">{{ $k['value'] ?? '—' }} <small class="fs-6 text-muted">{{ $k['unit'] }}</small></div><small>Target {{ $k['target'] }}</small>
@if($k['ok']!==null)<div class="mt-1"><span class="badge-s {{ $k['ok']?'b-ok':'b-er' }}">{{ $k['ok']?'Tercapai':'Belum tercapai' }}</span></div>@endif</div>@endforeach</div>
