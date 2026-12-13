@extends('layouts.app')@section('title','Pesanan')@section('content')
<h1>Pesanan</h1><p class="text-muted">Pilih menu, isi keranjang, lalu proses pembayaran.</p>
<div class="row g-3"><div class="col-lg-8">
<div id="cats" class="d-flex flex-wrap gap-2 mb-2"></div>
<input id="q" class="form-control mb-3" placeholder="Cari menu…" aria-label="Cari menu"><div id="grid" class="row g-2"></div></div>
<div class="col-lg-4"><div class="card p-3 position-sticky" style="top:1rem"><h2 class="h4">Keranjang</h2><div id="cart"></div>
<label class="form-label mt-2" for="note">Catatan pesanan</label><textarea id="note" class="form-control" rows="2"></textarea>
<div class="d-flex gap-2 my-2" id="pay"></div>
<div id="cashbox"><label class="form-label" for="cash">Uang diterima</label><input id="cash" class="form-control" inputmode="numeric"><div id="quick" class="d-flex gap-2 mt-1"></div></div>
<div class="d-flex justify-content-between fs-5 mt-3"><b>Total</b><b id="total">Rp0</b></div><div class="d-flex justify-content-between"><span>Kembalian</span><span id="chg">-</span></div>
<div id="err" class="text-danger small mt-2"></div><button id="go" class="btn btn-accent w-100 mt-2" disabled>Proses pesanan</button></div></div></div>
@push('scripts')<script>
const OFF=@json($offShift),P=@json($products),CATS=['Semua','Mie Aceh','Nasi Goreng Aceh','Mie Bangladesh','Tambahan','Minuman','Roti Cane & Kue'];
const S={cat:'Semua',q:'',cart:{},m:'tunai'},rp=n=>'Rp'+n.toLocaleString('id-ID'),$=s=>document.querySelector(s);
const tot=()=>Object.entries(S.cart).reduce((s,[id,q])=>s+P.find(p=>p.id==id).price*q,0);
function grid(){$('#grid').innerHTML=P.filter(p=>(S.cat=='Semua'||p.category==S.cat)&&p.name.toLowerCase().includes(S.q)).map(p=>`<div class="col-6 col-md-4"><div class="card prod p-2 ${p.kitchen?'':'off'}" ${p.kitchen?`onclick="add(${p.id},1)"`:''}><b>${p.name}</b><span style="color:var(--pri)">${rp(p.price)}</span>${p.kitchen?(S.cart[p.id]?`<small>Di keranjang: ${S.cart[p.id]}</small>`:'<small class="text-muted">Ketuk untuk menambah</small>'):'<small class="text-danger">Dapur belum ditetapkan</small>'}</div></div>`).join('')}
function ui(){$('#cats').innerHTML=CATS.map(c=>`<button class="btn btn-sm ${c==S.cat?'btn-primary':'btn-outline-primary'}" onclick="S.cat='${c.replace("'","\\'")}';ui()">${c}</button>`).join('');grid();
 const ids=Object.keys(S.cart);$('#cart').innerHTML=ids.length?ids.map(id=>{const p=P.find(x=>x.id==id),q=S.cart[id];return`<div class="d-flex justify-content-between border-bottom py-2"><div>${p.name}<br><small class="text-muted">${q} × ${rp(p.price)}</small></div><div class="text-end">${rp(p.price*q)}<br><button class="btn btn-sm btn-outline-secondary" onclick="add(${id},-1)">−</button> <button class="btn btn-sm btn-outline-secondary" onclick="add(${id},1)">+</button></div></div>`}).join(''):'<p class="text-muted">Belum ada item. Ketuk menu di sebelah kiri untuk menambah.</p>';
 $('#pay').innerHTML=['tunai','qris','transfer'].map(m=>`<button class="btn btn-sm ${m==S.m?'btn-primary':'btn-outline-primary'}" onclick="S.m='${m}';ui()">${m[0].toUpperCase()+m.slice(1)}</button>`).join('');
 $('#cashbox').style.display=S.m=='tunai'?'block':'none';const t=tot();$('#quick').innerHTML=[t,50000,100000].filter(x=>x>0).map(x=>`<button class="btn btn-sm btn-outline-primary" onclick="$('#cash').value=${x};chg()">${rp(x)}</button>`).join('');
 $('#total').textContent=rp(t);$('#go').disabled=!ids.length||OFF;chg()}
function chg(){const c=+$('#cash').value||0,t=tot();$('#chg').textContent=S.m=='tunai'&&c>=t&&t?rp(c-t):'-'}
function add(id,d){if(OFF)return;S.cart[id]=(S.cart[id]||0)+d;if(S.cart[id]<=0)delete S.cart[id];ui()}
$('#q').oninput=e=>{S.q=e.target.value.toLowerCase();grid()};$('#cash').oninput=chg;
$('#go').onclick=async()=>{$('#go').disabled=true;$('#err').textContent='';
 const r=await fetch('{{ route('kasir.store') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},
 body:JSON.stringify({items:Object.entries(S.cart).map(([id,qty])=>({id:+id,qty})),method:S.m,cash:+$('#cash').value||0,note:$('#note').value})});
 const j=await r.json();if(r.ok)location=j.url;else{$('#err').textContent=j.message||'Gagal menyimpan pesanan.';$('#go').disabled=false}};
ui();</script>@endpush @endsection
