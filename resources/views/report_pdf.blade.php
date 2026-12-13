<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#3B2A20}h1{color:#6F4E37}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:4px;text-align:left}.er{color:#B3261E;font-weight:bold}.ok{color:#2e7d4f}</style></head><body>
<h1>Laporan Kulaki</h1><p>Periode: {{ $name }} ({{ $label }}) · Dibuat {{ now()->format('d/m/Y H:i') }} WIB</p>
<h3>Ringkasan eksekutif</h3><p>{{ $text }}</p>
<h3>Tabel KPI</h3><table><tr><th>KPI</th><th>Indikator</th><th>Nilai</th><th>Target</th><th>Status</th></tr>
@foreach($d['kpis'] as $k)<tr><td>{{ $k['id'] }}</td><td>{{ $k['name'] }}</td><td>{{ $k['value'] ?? '—' }} {{ $k['unit'] }}</td><td>{{ $k['target'] }}</td><td class="{{ $k['ok']===false?'er':'ok' }}">{{ $k['ok']===null?'Data belum tersedia':($k['ok']?'Tercapai':'Belum tercapai') }}</td></tr>@endforeach</table>
<h3>Produk terjual (8 teratas)</h3><table><tr><th>Produk</th><th>Qty</th></tr>@foreach($d['sold'] as $n=>$q)<tr><td>{{ $n }}</td><td>{{ $q }}</td></tr>@endforeach</table>
<h3>Jam tersibuk</h3><table><tr><th>Jam</th><th>Pesanan</th></tr>@foreach($d['hours'] as $h=>$c)<tr><td>{{ $h }}</td><td>{{ $c }}</td></tr>@endforeach</table></body></html>
