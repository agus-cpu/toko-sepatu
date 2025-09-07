<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <h1 class="text-center text-3xl font-bold mb-8">
            Selamat Datang di <span class="text-red-600">BRAVE</span>
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($produk as $p)
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/' . $p->gambar) }}" 
                         alt="{{ $p->nama }}" 
                         class="w-full h-48 object-cover">
                    <div class="p-4 text-center">
                        <h5 class="text-lg font-semibold mb-2">{{ $p->nama }}</h5>
                        <p class="text-gray-600 text-sm mb-4">{{ $p->deskripsi }}</p>
                        <p class="text-red-600 font-bold mb-4">
                            Rp{{ number_format($p->harga, 0, ',', '.') }}
                        </p>
                        <a href="{{ url('/produk/'.$p->id) }}" 
                           class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                           Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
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
