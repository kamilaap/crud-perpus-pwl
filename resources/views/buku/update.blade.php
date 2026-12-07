@extends('layoutadmin.main')
@section('content')
<h2>Update Buku</h2>
<form method="POST" action="/buku/update/{{ $dataBuku->kd_buku }}" enctype="multipart/form-data">
  {{ csrf_field() }}

  @if ($errors->any())
    <div class="alert alert-danger">
      @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
  @endif

  <div class="mb-3">
    <label class="form-label">KODE BUKU</label>
    <input type="text" class="form-control" value="{{ $dataBuku->kd_buku }}" disabled>
  </div>
  <div class="mb-3">
    <label class="form-label">JUDUL BUKU</label>
    <input type="text" name="judul_buku" class="form-control" value="{{ $dataBuku->judul_buku }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">TAHUN TERBIT</label>
    <input type="number" name="tahun_terbit" class="form-control" value="{{ $dataBuku->tahun_terbit }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">KATEGORI</label>
    <select name="kd_kategori" class="form-control" required>
      @foreach ($dataKategori as $item)
        <option value="{{ $item->kd_kategori }}" {{ $item->kd_kategori == $dataBuku->kd_kategori ? 'selected' : '' }}>
          {{ $item->nama_kategori }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">FOTO COVER</label><br>
    @if ($dataBuku->foto)
      <img src="{{ asset('foto_buku/' . $dataBuku->foto) }}" class="img-thumbnail mb-2"
           style="width:120px; height:160px; object-fit:cover;"><br>
    @endif
    <input type="file" name="foto" class="form-control" accept="image/*">
    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
  </div>

  <a href="/buku" class="btn btn-secondary">KEMBALI</a>
  <button type="submit" class="btn btn-primary">UPDATE</button>
</form>
@endsection