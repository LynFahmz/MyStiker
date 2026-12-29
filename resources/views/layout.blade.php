<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>MyStiker</title>
<style>
body{font-family:system-ui,sans-serif;color:#2b1550;background:#e8f1ff;max-width:960px;margin:auto;padding:20px}
a{color:#2b1550;font-weight:700}nav{display:flex;gap:16px;align-items:center;margin-bottom:24px}
.box{background:#fff;border:3px solid #2b1550;border-radius:18px;padding:16px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px}
img{width:100%}input{font:inherit;padding:8px;border:2px solid #cfc6e0;border-radius:8px;max-width:100%;box-sizing:border-box}
button{font:inherit;font-weight:700;background:#ff4f6d;color:#2b1550;border:2px solid #2b1550;border-radius:99px;padding:6px 14px;cursor:pointer;margin-top:6px}
</style></head><body>
<nav><a href="{{ route('home') }}">MyStiker</a>
@auth <a href="{{ route('stickers.index') }}">Stiker Saya</a> @if(auth()->user()->is_admin)<a href="{{ route('admin.index') }}">Admin</a>@endif @endauth</nav>
@if(session('status'))<p class="box">{{ session('status') }}</p>@endif
@if($errors->any())<p class="box">{{ $errors->first() }}</p>@endif
@yield('isi')
</body></html>
