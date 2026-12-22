@extends('layouts.app')

@section('judul', 'Buat Permintaan')

@section('isi')
<h1>Buat Permintaan Ruang</h1>
@if ($errors->any())
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif
<form method="POST" action="{{ route('permintaan.store') }}">
@csrf
<p>Ruang
<select name="ruang_id">
<option value="">-- pilih ruang --</option>
@foreach ($ruangs as $ruang)
<option value="{{ $ruang->id }}" @selected(old('ruang_id') == $ruang->id)>{{ $ruang->kode }} - {{ $ruang->nama }}</option>
@endforeach
</select></p>
<p>Catatan (maksimal 200 karakter)<br><textarea name="catatan" rows="3" cols="40">{{ old('catatan') }}</textarea></p>
<button type="submit">Kirim</button>
</form>
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
@endsection
