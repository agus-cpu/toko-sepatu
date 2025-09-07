<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6">Checkout</h1>

        @php
            $total = 0;
        @endphp

        @if(session('keranjang') && count(session('keranjang')) > 0)
            <div class="space-y-6">
                @foreach (session('keranjang') as $item)
                    @php
                        $subtotal = $item['harga'] * $item['jumlah'];
                        $total += $subtotal;
                    @endphp
                    <div class="flex items-center justify-between bg-white shadow rounded p-4">
                        <div class="flex items-center space-x-4">
                        <img src="{{ asset('storage/' . $item['gambar']) }}" 
                            class="w-16 h-16 object-cover rounded" 
                            alt="{{ $item['nama'] }}">
                            <div>
                                <h2 class="text-lg font-semibold">{{ $item['nama'] }}</h2>
                                <p class="text-sm text-gray-600">Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['jumlah'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-red-600">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 text-right text-xl font-semibold">
                Total: <span class="text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <!-- Formulir Pembayaran -->
            <div class="mt-10 bg-white p-6 rounded shadow">
                <form action="{{ url('/checkout') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" class="w-full border border-gray-300 rounded px-3 py-2" rows="3" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">No. HP</label>
                        <input type="text" name="no_hp" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-1">Pilih Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="w-full border border-gray-300 rounded px-3 py-2" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">Bayar di Tempat (COD)</option>
                            <option value="E-Wallet">E-Wallet (OVO, DANA, GoPay)</option>
                        </select>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        @else
            <p class="text-gray-500">Keranjang kosong.</p>
        @endif
    </div>
</x-app-layout>
