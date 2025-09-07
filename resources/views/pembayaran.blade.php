@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Instruksi Pembayaran</h2>
    <div class="card mb-4">
        <div class="card-body">
            <p>Terima kasih telah berbelanja!</p>
            <p>Silakan lakukan pembayaran ke rekening berikut:</p>
            <ul>
                <li><strong>Bank:</strong> BCA</li>
                <li><strong>No Rekening:</strong> 1234567890</li>
                <li><strong>Atas Nama:</strong> Toko Sepatu</li>
            </ul>
            <p><strong>Total Tagihan:</strong> Rp {{ number_format($pembelian->total, 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('konfirmasi.pembayaran', $pembelian->id) }}">
        @csrf
        <button class="btn btn-success" type="submit">Saya Sudah Membayar</button>
    </form>
</div>
@endsection
