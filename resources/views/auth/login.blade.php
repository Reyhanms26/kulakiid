<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk – Kulaki</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=IBM+Plex+Sans:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/kulaki.css') }}" rel="stylesheet"></head>
<body><div class="login-wrap p-3"><div class="card p-4" style="width:min(400px,100%)"><div class="brand fs-2 text-center" style="color:var(--pri)">Kulaki</div>
<p class="text-center text-muted">Mie Aceh Fusion</p>
<form method="post" action="{{ route('login') }}">@csrf
<label class="form-label" for="username">Username</label><input class="form-control mb-2" id="username" name="username" value="{{ old('username') }}" autofocus required>
<label class="form-label" for="password">Password</label><input class="form-control mb-2" id="password" type="password" name="password" required>
@error('username')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
<button class="btn btn-primary w-100">Masuk</button></form></div></div></body></html>
