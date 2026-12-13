@extends('layouts.app')@section('title','Edit Menu')@section('content')
<h1>Edit menu</h1><p class="text-muted">Menu tanpa dapur tidak dapat dipesan Kasir.</p>
<form method="post" action="{{ route('admin.menu.save',$p) }}" class="card p-3" style="max-width:560px">@csrf @method('PUT')
<label class="form-label" for="name">Nama menu</label><input class="form-control mb-2" id="name" name="name" value="{{ old('name',$p->name) }}" required>
<label class="form-label" for="category">Kategori</label><select class="form-select mb-2" id="category" name="category">@foreach($cats as $c)<option @selected(old('category',$p->category)==$c)>{{ $c }}</option>@endforeach</select>
<label class="form-label" for="price">Harga (Rp)</label><input class="form-control mb-2" id="price" name="price" inputmode="numeric" value="{{ old('price',$p->price) }}" required>
<label class="form-label" for="kitchen">Dapur</label><select class="form-select mb-3" id="kitchen" name="kitchen"><option value="">Belum ditetapkan</option><option value="1" @selected(old('kitchen',$p->kitchen)==1)>Dapur 1</option><option value="2" @selected(old('kitchen',$p->kitchen)==2)>Dapur 2</option></select>
<div class="d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="{{ route('admin.menu') }}">Batal</a></div></form>@endsection
