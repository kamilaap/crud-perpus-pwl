@extends('layoutadmin.main')
@section('content')
<table class="table table-bordered table-striped" id="example1">
  <thead>
    <tr>
      <th>FOTO</th><th>KODE</th><th>JUDUL</th><th>TAHUN</th><th>KATEGORI</th>
      <th><a href="/buku/create" class="btn btn-success">Tambah Data</a></th>
    </tr>
  </thead>
  <tbody>
  @foreach ($dataBuku as $item)
    <tr>
      <td>
        @if ($item->foto)
          <img src="{{ asset('foto_buku/' . $item->foto) }}" alt="{{ $item->judul_buku }}"
               style="width:60px; height:80px; object-fit:cover;" class="img-thumbnail">
        @else
          <span class="text-muted">Tidak ada foto</span>
        @endif
      </td>
      <td>{{ $item->kd_buku }}</td>
      <td>{{ $item->judul_buku }}</td>
      <td>{{ $item->tahun_terbit }}</td>
      <td>{{ $item->nama_kategori }}</td>
      <td>
        <a href="/buku/edit/{{ $item->kd_buku }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="/buku/destroy/{{ $item->kd_buku }}" class="btn btn-sm btn-danger"
           onclick="return confirm('Hapus buku ini?')">Hapus</a>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection