@extends('layouts.app')

@section('judul', 'Daftar Permintaan')

@section('isi')
<h1>Daftar Permintaan Ruang</h1>
@can('create', App\Models\Permintaan::class)
<p><a href="{{ route('permintaan.create') }}">Buat permintaan</a></p>
@endcan
@if ($permintaans->isEmpty())
<p>Belum ada permintaan.</p>
@else
<table border="1" cellpadding="4">
<tr><th>Kode</th><th>Pemohon</th><th>Ruang</th><th>Status</th><th>Aksi</th></tr>
@foreach ($permintaans as $permintaan)
<tr>
<td>{{ $permintaan->kode }}</td>
<td>{{ $permintaan->user->name }}</td>
<td>{{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</td>
<td>{{ $permintaan->status }}</td>
<td>
<a href="{{ route('permintaan.show', $permintaan) }}">Detail</a>
@can('batal', $permintaan)
<form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}">
@csrf
@method('DELETE')
<button type="submit">Batalkan</button>
</form>
@endcan
</td>
</tr>
@endforeach
</table>
@endif
@endsection
