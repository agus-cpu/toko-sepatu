<x-app-layout>
    <div class="max-w-6xl mx-auto py-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

<p class="text-lg text-gray-600 mb-4">HALLO, {{ Auth::user()->name }}!</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold text-gray-700">Total Transaksi</h2>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    Rp {{ number_format(\App\Models\Pembelian::sum('total'), 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold text-gray-700">Jumlah Pembelian</h2>
                <p class="text-3xl font-bold text-blue-500 mt-2">
                    {{ \App\Models\Pembelian::count() }}
                </p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold text-gray-700">Item Terjual</h2>
                <p class="text-3xl font-bold text-purple-600 mt-2">
                    {{ \App\Models\PembelianItem::sum('jumlah') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/sepatu" class="bg-blue-500 text-white p-4 rounded-lg shadow hover:bg-blue-600 text-center font-semibold">
                Lihat Produk
            </a>
            <a href="/keranjang" class="bg-yellow-500 text-white p-4 rounded-lg shadow hover:bg-yellow-600 text-center font-semibold">
                Lihat Keranjang
            </a>
            <a href="/riwayat" class="bg-green-500 text-white p-4 rounded-lg shadow hover:bg-green-600 text-center font-semibold">
                Riwayat Pembelian
            </a>
        </div>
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
