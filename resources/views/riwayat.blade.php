<x-app-layout>
    <div class="max-w-6xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-4">Riwayat Pembelian</h1>
        
        <table class="w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Nama</th>
                    <th class="border px-4 py-2">No Transaksi</th>
                    <th class="border px-4 py-2">Total Belanja</th>
                    <th class="border px-4 py-2">Kode Unik</th>
                    <th class="border px-4 py-2">Total Bayar</th>
                    <th class="border px-4 py-2">Metode</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembelian as $data)
                    <tr>
                        <td class="border px-4 py-2">{{ $data->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border px-4 py-2">{{ $data->nama }}</td>
                        <td class="border px-4 py-2">{{ $data->no_transaksi }}</td>
                        <td class="border px-4 py-2">Rp {{ number_format($data->total, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2">{{ $data->kode_unik }}</td>
                        <td class="border px-4 py-2 text-red-600">Rp {{ number_format($data->total_bayar, 0, ',', '.') }}</td>
                        <td class="border px-4 py-2">{{ $data->metode_pembayaran }}</td>
                        <td class="border px-4 py-2 text-center">
                            <a href="{{ route('riwayat.detail', $data->id) }}" 
                               class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                               Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
<footer class="bg-gray-900 text-white mt-12 py-8">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Tentang Toko -->
        <div>
            <h3 class="font-bold text-lg mb-3">Tentang BRAVE</h3>
            <p class="text-sm text-gray-300">
                BRAVE adalah toko sepatu terpercaya yang menyediakan berbagai pilihan sepatu olahraga, kasual, hingga formal.
            </p>
        </div>

        <!-- Kontak -->
        <div>
            <h3 class="font-bold text-lg mb-3">Kontak Kami</h3>
            <ul class="text-sm text-gray-300 space-y-2">
                <li>📍 Alamat: Jl. Blang Bintang Lama, Kec. Krueng Barona Jaya, Kab Aceh Besar, Aceh</li>
                <li>📞 Telp: 0812-3456-7890</li>
                <li>✉️ Email: tokosepatu@brave.com</li>
            </ul>
        </div>

        <!-- Sosial Media -->
        <div>
            <h3 class="font-bold text-lg mb-3">Ikuti Kami</h3>
            <ul class="flex space-x-4">
                <li><a href="#" class="hover:text-blue-400">Facebook</a></li>
                <li><a href="#" class="hover:text-sky-400">Twitter</a></li>
                <li><a href="#" class="hover:text-pink-400">Instagram</a></li>
            </ul>
        </div>
    </div>

    <div class="text-center text-gray-400 text-sm mt-6 border-t border-gray-700 pt-4">
        © 2025 BRAVE - Semua Hak Dilindungi
    </div>
</footer>
</x-app-layout>
