@extends('layouts.admin')

@section('content')
<h3>Detail Pesanan #{{ $order->id }}</h3>

    <p><strong>Nama:</strong> {{ $order->nama }}</p>
    <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
    <p><strong>No HP:</strong> {{ $order->no_hp }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>

<hr>

<h4>Ubah Status</h4>
<form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="status">Status</label>
    <select name="status" id="status" class="form-control">
        <option value="pending" {{ $order->status_pembayaran == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="diproses" {{ $order->status_pembayaran == 'diproses' ? 'selected' : '' }}>Diproses</option>
        <option value="dikirim" {{ $order->status_pembayaran == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
        <option value="selesai" {{ $order->status_pembayaran == 'selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="batal" {{ $order->status_pembayaran == 'batal' ? 'selected' : '' }}>Batal</option>
    </select>

    <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
</form>

<hr>

<h4>Daftar Produk</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @forelse($order->items as $item)
            <tr>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>Rp{{ number_format($item->harga,0,',','.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">Tidak ada produk</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
