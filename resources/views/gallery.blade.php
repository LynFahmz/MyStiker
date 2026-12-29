@extends('layout')
@section('isi')
<h2>Stiker Saya</h2>
<form><input name="q" value="{{ request('q') }}" placeholder="Cari judul"> <button>Cari</button></form>
<div class="grid" style="margin-top:16px">
@forelse($stickers as $s)
<div class="box">
<img src="{{ asset('storage/'.$s->path) }}" alt="{{ $s->title }}">
<form method="post" action="{{ route('stickers.update', $s) }}">@csrf @method('PUT')<input name="title" value="{{ $s->title }}" maxlength="40"><button>Ubah judul</button></form>
<a href="{{ route('stickers.download', $s) }}">Unduh</a>
<form method="post" action="{{ route('stickers.destroy', $s) }}" onsubmit="return confirm('Hapus stiker ini?')">@csrf @method('DELETE')<button>Hapus</button></form>
</div>
@empty <p>Belum ada stiker. <a href="{{ route('home') }}">Buat stiker pertama</a></p>
@endforelse
</div>
<p>@if($stickers->previousPageUrl())<a href="{{ $stickers->previousPageUrl() }}">Sebelumnya</a> @endif
@if($stickers->nextPageUrl())<a href="{{ $stickers->nextPageUrl() }}">Berikutnya</a>@endif</p>
@endsection
