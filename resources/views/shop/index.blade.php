@extends('layouts.app')

@section('title', 'Katalog Produk — BRUTAL.STORE')

@section('content')
    <!-- Hero Section -->
    <section class="bg-[#FFDE00] border-[3px] border-black shadow-brutal-lg p-8 md:p-12 mb-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
        <div class="md:col-span-8 space-y-4">
            <span class="inline-block bg-black text-white font-mono text-xs px-3 py-1 uppercase">
                Koleksi Terbaru 2026
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-none uppercase">
                Gaya Tanpa Kompromi.
            </h1>
            <p class="text-base md:text-lg font-medium max-w-xl">
                Kurasi gadget, streetwear, dan aksesoris harian dengan desain berani dan kualitas solid.
            </p>
            <div class="pt-2">
                <a href="#katalog" class="inline-block bg-[#FF6B6B] border-2 border-black px-6 py-3 font-extrabold uppercase shadow-brutal hover:-translate-x-0.5 hover:-translate-y-0.5 active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                    Belanja Sekarang ↓
                </a>
            </div>
        </div>
        <div class="md:col-span-4 bg-white border-2 border-black p-4 shadow-brutal rotate-2">
            <div class="bg-[#38BDF8] border-2 border-black p-6 text-center">
                <p class="font-mono text-xs font-bold uppercase">Promo Spesial</p>
                <p class="text-5xl font-extrabold my-2">20%</p>
                <p class="font-mono text-xs">Gunakan kode: <strong>BRUTAL26</strong></p>
            </div>
        </div>
    </section>

    <!-- Filter Kategori -->
    <section id="katalog" class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-3" id="categoryFilters">
            <button onclick="filterCategory('ALL', this)" class="filter-btn bg-black text-white border-2 border-black px-4 py-2 font-bold text-sm shadow-brutal">
                SEMUA
            </button>
            <button onclick="filterCategory('Gadget', this)" class="filter-btn bg-white hover:bg-[#FFDE00] border-2 border-black px-4 py-2 font-bold text-sm shadow-brutal">
                GADGET
            </button>
            <button onclick="filterCategory('Apparel', this)" class="filter-btn bg-white hover:bg-[#FFDE00] border-2 border-black px-4 py-2 font-bold text-sm shadow-brutal">
                APPAREL
            </button>
            <button onclick="filterCategory('Aksesoris', this)" class="filter-btn bg-white hover:bg-[#FFDE00] border-2 border-black px-4 py-2 font-bold text-sm shadow-brutal">
                AKSESORIS
            </button>
        </div>
        <p class="font-mono text-sm font-bold">Menampilkan {{ count($products) }} Produk</p>
    </section>

    <!-- Grid Produk -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="productGrid">
        @foreach ($products as $product)
            <div class="product-card bg-white border-[3px] border-black shadow-brutal flex flex-col justify-between group" 
                 data-category="{{ $product['category'] }}" 
                 data-name="{{ strtolower($product['name']) }}">
                
                <div>
                    <!-- Gambar Produk + Badge -->
                    <div class="relative border-b-[3px] border-black aspect-square overflow-hidden bg-gray-100">
                        <span class="absolute top-3 left-3 z-10 {{ $product['badge_color'] }} border-2 border-black px-2.5 py-0.5 font-mono text-xs font-bold shadow-[2px_2px_0px_0px_#000]">
                            {{ $product['badge'] }}
                        </span>
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>

                    <!-- Detail Produk -->
                    <div class="p-4">
                        <span class="font-mono text-xs uppercase text-gray-600">{{ $product['category'] }}</span>
                        <h3 class="font-extrabold text-lg leading-snug mt-1">{{ $product['name'] }}</h3>
                    </div>
                </div>

                <!-- Harga & Tombol Aksi -->
                <div class="p-4 pt-0 mt-2">
                    <div class="font-mono font-bold text-lg mb-3">
                        Rp {{ number_format($product['price'], 0, ',', '.') }}
                    </div>
                    <button onclick="addToCart({{ $product['id'] }}, '{{ addslashes($product['name']) }}', {{ $product['price'] }})"
                        class="w-full bg-[#FFDE00] hover:bg-[#FACC15] border-2 border-black py-2.5 font-extrabold text-sm uppercase shadow-brutal active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                        + Keranjang
                    </button>
                </div>
            </div>
        @endforeach
    </section>
@endsection

@push('scripts')
<script>
    // Filter Kategori Client-Side
    function filterCategory(category, btnElement) {
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('bg-black', 'text-white');
            btn.classList.add('bg-white', 'text-black');
        });
        btnElement.classList.remove('bg-white', 'text-black');
        btnElement.classList.add('bg-black', 'text-white');

        document.querySelectorAll('.product-card').forEach(card => {
            if (category === 'ALL' || card.dataset.category === category) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    // Live Search dari Navbar
    document.getElementById('searchInput')?.addEventListener('input', function(e) {
        const keyword = e.target.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            const match = card.dataset.name.includes(keyword);
            card.classList.toggle('hidden', !match);
        });
    });
</script>
@endpush