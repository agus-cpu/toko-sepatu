@extends('layouts.admin')

@section('content')
<h3>Edit Produk</h3>
<form method="POST" action="{{ route('admin.products.update',$product->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $product->nama }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $product->harga }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            @foreach(\App\Models\Category::all() as $cat)
            <option value="{{ $cat->id }}" @if($product->category_id==$cat->id) selected @endif>
                {{ $cat->nama }}
            </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
