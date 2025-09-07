@extends('layouts.admin')

@section('content')
<h3>Daftar Pesanan</h3>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $o)
        <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->nama ?? '-' }}</td>
            <td>Rp{{ number_format($o->total_bayar,0,',','.') }}</td>
            <td>
                @php
                    $colors = [
                        'pending' => 'warning',
                        'dibayar' => 'success',
                        'gagal' => 'danger',
                    ];
                    $status = $o->status_pembayaran ?? '-';
                    $color = $colors[$status] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $color }}">{{ ucfirst($status) }}</span>
            </td>
            <td>
                <a href="{{ route('admin.orders.show',$o->id) }}" class="btn btn-sm btn-info">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
