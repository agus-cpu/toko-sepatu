<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6">Keranjang Belanja</h1>

        @if(session('keranjang') && count(session('keranjang')) > 0)
            <form action="{{ url('/keranjang/update') }}" method="POST">
                @csrf
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-100 text-left text-sm font-semibold text-gray-700">
                            <tr>
                                <th class="px-6 py-3">Produk</th>
                                <th class="px-6 py-3">Harga</th>
                                <th class="px-6 py-3">Jumlah</th>
                                <th class="px-6 py-3">Subtotal</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-800">
                            @php $total = 0; @endphp
                            @foreach (session('keranjang') as $key => $item)
                                @php $subtotal = $item['harga'] * $item['jumlah']; $total += $subtotal; @endphp
                                <tr class="border-t">
                                    <td class="px-6 py-4 flex items-center gap-4">
                                        <img src="{{ asset('storage/' . $item['gambar']) }}" 
                                        class="w-16 h-16 object-cover rounded" 
                                        alt="{{ $item['nama'] }}">
                                        <div>
                                            <p class="font-semibold">{{ $item['nama'] }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <button type="submit" name="decrease" value="{{ $key }}" class="bg-gray-200 px-2 py-1 rounded">−</button>
                                            <span>{{ $item['jumlah'] }}</span>
                                            <button type="submit" name="increase" value="{{ $key }}" class="bg-gray-200 px-2 py-1 rounded">+</button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="submit" name="hapus" value="{{ $key }}" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="flex justify-end p-6 bg-gray-50 border-t">
                        <p class="text-xl font-semibold">Total: <span class="text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span></p>
                    </div>
                </div>
            </form>

            <div class="mt-6 flex justify-end gap-4">
                <a href="{{ url('/') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded">Lanjut Belanja</a>
                <a href="{{ url('/checkout') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded">Checkout</a>
            </div>
        @else
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded">
                Keranjang belanja kosong.
            </div>
        @endif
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
