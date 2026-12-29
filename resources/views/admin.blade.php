@extends('layout')
@section('isi')
<h2>Admin: {{ $users->count() }} pengguna, {{ $stickers->total() }} stiker</h2>
<div class="box">
@foreach($users as $u)
<form method="post" action="{{ route('admin.user', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')
{{ $u->name }} ({{ $u->email }}), {{ $u->stickers_count }} stiker @unless($u->is_admin)<button>Hapus</button>@endunless</form>
@endforeach
</div>
<div class="grid" style="margin-top:16px">
@foreach($stickers as $s)
<form class="box" method="post" action="{{ route('admin.sticker', $s) }}">@csrf @method('DELETE')
<img src="{{ asset('storage/'.$s->path) }}" alt="{{ $s->title }}"><p>{{ $s->title }} oleh {{ $s->user->name }}</p><button>Hapus</button></form>
@endforeach
</div>
<p>@if($stickers->previousPageUrl())<a href="{{ $stickers->previousPageUrl() }}">Sebelumnya</a> @endif
@if($stickers->nextPageUrl())<a href="{{ $stickers->nextPageUrl() }}">Berikutnya</a>@endif</p>
@endsection
