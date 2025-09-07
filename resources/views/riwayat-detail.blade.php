<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
        <h2 class="text-2xl font-bold mb-4">Detail Pesanan #{{ $order->id }}</h2>

        <p><strong>Nama:</strong> {{ $order->user->nama ?? '-' }}</p>
        <p><strong>No Transaksi:</strong> {{ $order->no_transaksi }}</p>
        <p><strong>Total Belanja:</strong> Rp{{ number_format($order->total,0,',','.') }}</p>
        <p><strong>Kode Unik:</strong> {{ $order->kode_unik ?? '-' }}</p>
        <p><strong>Total Bayar:</strong> Rp{{ number_format($order->total_bayar,0,',','.') }}</p>
        <p><strong>Status:</strong> 
            @if($order->status_pembayaran == 'pending')
                <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">Pending</span>
            @elseif($order->status_pembayaran == 'diproses')
                <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded">Diproses</span>
            @elseif($order->status_pembayaran == 'selesai')
                <span class="px-2 py-1 bg-purple-200 text-purple-800 rounded">Selesai</span>
            @elseif($order->status_pembayaran == 'dikirim')
                <span class="px-2 py-1 bg-green-200 text-green-800 rounded">Dikirim</span>
            @elseif($order->status_pembayaran == 'batal')
                <span class="px-2 py-1 bg-red-200 text-red-800 rounded">Batal</span>
            @endif
        </p>

        <h3 class="text-lg font-semibold mt-6 mb-2">Daftar Produk</h3>
        <ul class="list-disc pl-6">
            @foreach($order->items as $item)
                <li>{{ $item->nama_produk }} - Rp{{ number_format($item->harga,0,',','.') }} x {{ $item->jumlah }}</li>
            @endforeach
        </ul>

        <a href="{{ url('/riwayat') }}" class="inline-block mt-6 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Kembali
        </a>
    </div>
</x-app-layout>
