<x-app-layout>
    <div class="max-w-3xl mx-auto py-10">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            
            <!-- Gambar produk -->
            <img src="{{ asset('storage/' . $produk->gambar) }}" 
                 alt="{{ $produk->nama }}"
                 class="w-full h-64 object-cover">

            <div class="p-6">
                <!-- Nama produk -->
                <h2 class="text-2xl font-bold mb-2">{{ $produk->nama }}</h2>

                <!-- Deskripsi -->
                <p class="text-gray-600 mb-4">{{ $produk->deskripsi }}</p>

                <!-- Harga -->
                <p class="text-red-600 font-bold text-xl mb-4">
                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                </p>

                <!-- Tombol keranjang & checkout -->
                <div class="flex space-x-3">
                    <!-- Form Tambah ke Keranjang -->
                    <form action="{{ url('/keranjang/tambah') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $produk->id }}">
                        <input type="hidden" name="nama" value="{{ $produk->nama }}">
                        <input type="hidden" name="harga" value="{{ $produk->harga }}">
                        <input type="hidden" name="gambar" value="{{ $produk->gambar }}">
                        <input type="hidden" name="jumlah" value="1">

                        <button type="submit" 
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            + Tambah ke Keranjang
                        </button>
                    </form>

                    <!-- Tombol Checkout -->
                    <a href="{{ url('/checkout') }}" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Checkout
                    </a>
                </div>
            </div>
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
