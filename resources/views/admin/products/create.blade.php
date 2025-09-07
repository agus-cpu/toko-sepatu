@extends('layouts.admin')

@section('content')
<h3>Tambah Produk</h3>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Gambar Produk</label>
        <input type="file" name="gambar" class="form-control">
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
