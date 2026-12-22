@extends('layouts.app')

@section('judul', 'Buat Permintaan')

@section('isi')
<h1>Buat Permintaan Ruang</h1>
<form method="POST" action="{{ route('permintaan.store') }}">
<input type="hidden" name="user_id" value="{{ auth()->id() }}">
<input type="hidden" name="status" value="menunggu">
<p>Ruang
<select name="ruang_id">
@foreach ($ruangs as $ruang)
<option value="{{ $ruang->id }}">{{ $ruang->kode }} - {{ $ruang->nama }}</option>
@endforeach
</select></p>
<p>Catatan<br><textarea name="catatan" rows="3" cols="40"></textarea></p>
<button type="submit">Kirim</button>
</form>
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
@endsection
