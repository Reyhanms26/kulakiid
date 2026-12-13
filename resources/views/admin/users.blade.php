@extends('layouts.app')@section('title','Karyawan')@section('content')
<h1>Karyawan</h1><p class="text-muted">Hanya Superadmin yang dapat membuat dan mengelola akun. Tidak ada pendaftaran mandiri.</p>
<form method="post" action="{{ route('admin.users.store') }}" class="card p-3 mb-3">@csrf<h2 class="h5">Tambah karyawan</h2><div class="d-flex flex-wrap gap-2 align-items-start">
<div><input class="form-control" name="name" placeholder="Nama" autocomplete="off" required aria-label="Nama"></div><div><input class="form-control" name="username" placeholder="Username" autocomplete="off" required aria-label="Username"></div>
<div><input class="form-control" type="password" name="password" placeholder="Password (min 8)" autocomplete="new-password" required aria-label="Password"></div>
<div><select class="form-select" id="role" name="role" aria-label="Role">@foreach(\App\Models\User::ROLES as $k=>$l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
<div><select class="form-select" id="kit" name="kitchen" aria-label="Dapur"><option value="">Dapur (Koki)</option><option value="1">Dapur 1</option><option value="2">Dapur 2</option></select></div>
<div><select class="form-select" id="shf" name="shift" aria-label="Shift"><option value="">Shift (Koki/Kasir)</option><option value="pagi">Pagi</option><option value="sore">Sore</option></select></div>
<div><button class="btn btn-primary">Simpan</button></div></div></form>
<div class="card p-2 table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Dapur</th><th>Shift</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->role_label }}</td><td>{{ $u->kitchen ? 'Dapur '.$u->kitchen : '-' }}</td><td>{{ $u->shift ? ucfirst($u->shift) : '-' }}</td>
<td><span class="badge-s {{ $u->is_active?'b-ok':'b-er' }}">{{ $u->is_active?'Aktif':'Nonaktif' }}</span></td>
<td><div class="d-flex gap-1 align-items-center">@if($u->id!==auth()->id())<form method="post" action="{{ route('admin.users.toggle',$u) }}" class="d-flex m-0">@csrf<button class="btn btn-sm btn-outline-primary">{{ $u->is_active?'Nonaktifkan':'Aktifkan' }}</button></form>@endif<a class="btn btn-sm btn-outline-secondary text-nowrap" href="{{ route('admin.users.edit',$u) }}">Edit</a></div></td></tr>@endforeach</tbody></table></div>@push('scripts')<script>
function ar(){const r=document.getElementById('role').value,k=document.getElementById('kit'),s=document.getElementById('shf');k.disabled=r!=='koki';s.disabled=!(r==='koki'||r==='kasir');if(k.disabled)k.value='';if(s.disabled)s.value=''}
document.getElementById('role').onchange=ar;ar();</script>@endpush
@endsection