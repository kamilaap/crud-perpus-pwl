@extends('layoutadmin.main')
@section('content')
<h2>Form Buku</h2>
<form method="POST" action="/buku/store" enctype="multipart/form-data">
  {{ csrf_field() }}

  @if ($errors->any())
    <div class="alert alert-danger">
      @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
  @endif

  <div class="mb-3">
    <label class="form-label">KODE BUKU</label>
    <input type="text" name="kd_buku" class="form-control" value="{{ old('kd_buku') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">JUDUL BUKU</label>
    <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">TAHUN TERBIT</label>
    <input type="number" name="tahun_terbit" class="form-control" min="1901" max="2100"
           value="{{ old('tahun_terbit') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">KATEGORI</label>
    <select name="kd_kategori" class="form-control" required>
      <option value="">Pilih</option>
      @foreach ($dataKategori as $item)
        <option value="{{ $item->kd_kategori }}" {{ old('kd_kategori') == $item->kd_kategori ? 'selected' : '' }}>
          {{ $item->nama_kategori }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">FOTO COVER</label>
    <input type="file" name="foto" class="form-control" accept="image/*">
    <small class="text-muted">JPG/PNG/WEBP, maksimal 2 MB</small>
  </div>

  <a href="/buku" class="btn btn-secondary">KEMBALI</a>
  <button type="submit" class="btn btn-primary">SIMPAN</button>
</form>
@endsection