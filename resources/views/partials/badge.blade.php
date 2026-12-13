@php $c=['berhasil'=>'ok','diserahkan'=>'ok','selesai'=>'pr','diproses'=>'wa','menunggu'=>'wa','menunggu_pembayaran'=>'wa','gagal'=>'er','kedaluwarsa'=>'er'][$k]??'';@endphp
<span class="badge-s b-{{ $c }}">{{ $t }}</span>
