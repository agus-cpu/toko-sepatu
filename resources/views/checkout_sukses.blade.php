<x-app-layout>
    <div class="max-w-xl mx-auto py-12">
        <h1 class="text-2xl font-bold text-green-600 mb-4">Checkout Berhasil!</h1>

        <div class="bg-white rounded shadow p-6">
            <p class="mb-2"><strong>Nama:</strong> {{ $pembelian->nama }}</p>
            <p class="mb-2"><strong>Nomor Transaksi:</strong> {{ $pembelian->no_transaksi }}</p>
            <p class="mb-2"><strong>Total Belanja:</strong> Rp {{ number_format($pembelian->total, 0, ',', '.') }}</p>
            <p class="mb-2"><strong>Kode Unik:</strong> {{ $pembelian->kode_unik }}</p>
            <p class="mb-2"><strong>Total yang Harus Dibayar:</strong> 
                <span class="text-red-600 font-bold">Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</span>
            </p>
            <p class="mb-2"><strong>Metode Pembayaran:</strong> {{ $pembelian->metode_pembayaran }}</p>

            @if($pembelian->metode_pembayaran === 'transfer')
                <hr class="my-4">
                <h2 class="font-semibold text-lg mb-2">Instruksi Transfer:</h2>
                <ul class="list-disc list-inside text-sm text-gray-700">
                    <li>Bank Tujuan: {{ strtoupper($pembelian->bank) }}</li>
                    <li>Nomor Rekening: 1234567890</li>
                    <li>Atas Nama: PT Toko Sepatu</li>
                    <li>Nominal Transfer: 
                        <span class="text-red-600 font-bold">Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</span>
                    </li>
                    <li>Konfirmasi ke WhatsApp: 08xx-xxxx-xxxx</li>
                </ul>
            @endif

            <div class="mt-6">
                <a href="{{ url('/riwayat') }}" class="text-blue-600 hover:underline">Lihat Riwayat Transaksi</a>
            </div>
        </div>
    </div>
</x-app-layout>
