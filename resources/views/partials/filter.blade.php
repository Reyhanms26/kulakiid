<form method="get" action="{{ route($route) }}" class="card p-3 mb-3 noprint"><div class="d-flex flex-wrap gap-2 align-items-center">
<input type="date" name="from" class="form-control w-auto" aria-label="Dari tanggal" value="{{ request('from') }}">
<input type="date" name="to" class="form-control w-auto" aria-label="Sampai tanggal" value="{{ request('to') }}">
<span class="flex-grow-1"></span>
@foreach(['harian','mingguan','bulanan'] as $p)<button name="period" value="{{ $p }}" onclick="this.form.from.value='';this.form.to.value=''" class="btn {{ $name===ucfirst($p)?'btn-primary':'btn-outline-primary' }}">{{ ucfirst($p) }}</button>@endforeach
<button class="btn btn-accent">Terapkan</button><a href="{{ route($route) }}" class="btn btn-outline-secondary">Reset</a></div></form>
<p>Periode aktif: <b>{{ $name }}</b> ({{ $label }}) · WIB</p>
