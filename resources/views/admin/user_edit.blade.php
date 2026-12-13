@extends('layouts.app')@section('title','Edit Karyawan')@section('content')
<h1>Edit karyawan</h1><p class="text-muted">Dapur hanya untuk Koki; shift untuk Kasir dan Koki.</p>
<form method="post" action="{{ route('admin.users.update',$user) }}" class="card p-3" style="max-width:560px">@csrf @method('PUT')
<label class="form-label" for="name">Nama</label><input class="form-control mb-2" id="name" name="name" value="{{ old('name',$user->name) }}" required>
<label class="form-label" for="username">Username</label><input class="form-control mb-2" id="username" name="username" value="{{ old('username',$user->username) }}" required>
<label class="form-label" for="password">Password baru (kosongkan jika tidak diganti)</label><input class="form-control mb-2" id="password" type="password" name="password" autocomplete="new-password">
<label class="form-label" for="role">Role</label><select class="form-select mb-2" id="role" name="role" @disabled($user->id===auth()->id())>@foreach(\App\Models\User::ROLES as $k=>$l)<option value="{{ $k }}" @selected(old('role',$user->role)==$k)>{{ $l }}</option>@endforeach</select>
<label class="form-label" for="kit">Dapur</label><select class="form-select mb-2" id="kit" name="kitchen"><option value="">-</option><option value="1" @selected(old('kitchen',$user->kitchen)==1)>Dapur 1</option><option value="2" @selected(old('kitchen',$user->kitchen)==2)>Dapur 2</option></select>
<label class="form-label" for="shf">Shift</label><select class="form-select mb-3" id="shf" name="shift"><option value="">-</option><option value="pagi" @selected(old('shift',$user->shift)=='pagi')>Pagi</option><option value="sore" @selected(old('shift',$user->shift)=='sore')>Sore</option></select>
<div class="d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">Batal</a></div></form>
@push('scripts')<script>
function ar(){const r=document.getElementById('role').value,k=document.getElementById('kit'),s=document.getElementById('shf');k.disabled=r!=='koki';s.disabled=!(r==='koki'||r==='kasir');if(k.disabled)k.value='';if(s.disabled)s.value=''}
document.getElementById('role').onchange=ar;ar();</script>@endpush @endsection
