<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>@yield('judul') - UAS Paket A</title></head>
<body>
<p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit">Keluar</button>
</form>
<hr>
@if (session('pesan'))
<p><strong>{{ session('pesan') }}</strong></p>
@endif
@yield('isi')
</body>
</html>
