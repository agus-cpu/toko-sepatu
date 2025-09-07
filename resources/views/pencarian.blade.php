<x-app-layout>
<div class="container">
    <h1>Hasil Pencarian: "{{ $keyword }}"</h1>

    @if($produk->isEmpty())
        <p>Tidak ada produk ditemukan.</p>
    @else
        <div class="row">
            @foreach($produk as $p)
                <div class="col-md-4">
                    <div class="card mb-3">
                        <img src="{{ asset('images/' . $p->gambar) }}" class="card-img-top" alt="{{ $p->nama }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $p->nama }}</h5>
                            <p class="card-text">{{ $p->deskripsi }}</p>
                            <p class="card-text"><strong>Rp {{ number_format($p->harga, 0, ',', '.') }}</strong></p>
                            <a href="/produk/{{ $p->id }}" class="btn btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
</x-app-layout>
