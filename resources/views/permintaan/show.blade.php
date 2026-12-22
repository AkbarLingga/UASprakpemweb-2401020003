@extends('layouts.app')

@section('judul', 'Detail '.$permintaan->kode)

@section('isi')
<h1>Detail Permintaan {{ $permintaan->kode }}</h1>
<p>Pemohon: {{ $permintaan->user->name }}</p>
<p>Ruang: {{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</p>
<p>Status: {{ $permintaan->status }}</p>
<p>Catatan: {{ $permintaan->catatan }}</p>
<p>Catatan admin: {{ $permintaan->catatan_admin ?? '-' }}</p>

@can('putuskan', $permintaan)
<h2>Putusan</h2>
@if ($errors->any())
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif
<form method="POST" action="{{ route('permintaan.putuskan', $permintaan) }}">
@csrf
@method('PATCH')
<p><label><input type="radio" name="status" value="disetujui" @checked(old('status') === 'disetujui')> Setujui</label>
<label><input type="radio" name="status" value="ditolak" @checked(old('status') === 'ditolak')> Tolak</label></p>
<p>Catatan keputusan (maksimal 200 karakter)<br><textarea name="catatan_admin" rows="3" cols="40">{{ old('catatan_admin') }}</textarea></p>
<button type="submit">Simpan putusan</button>
</form>
@endcan
@can('batal', $permintaan)
<form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}">
@csrf
@method('DELETE')
<button type="submit">Batalkan permintaan</button>
</form>
@endcan
<p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
@endsection
