<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BRUTAL.STORE — E-Commerce')</title>
    
    <!-- Google Fonts: Space Grotesk & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Space Grotesk', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    boxShadow: {
                        'brutal': '4px 4px 0px 0px #000000',
                        'brutal-lg': '8px 8px 0px 0px #000000',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#FFFDF5] text-black font-sans antialiased selection:bg-[#FFDE00] selection:text-black">

    <!-- Running Text Top Bar -->
    <div class="bg-black text-[#FFDE00] font-mono text-xs py-2 border-b-2 border-black overflow-hidden whitespace-nowrap">
        <div class="inline-block animate-pulse px-4">
            ★ GRATIS ONGKIR SE-INDONESIA • DISKON 20% KODE: BRUTAL26 • PENGIRIMAN INSTAN SETIAP HARI ★
        </div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-40 bg-white border-b-[3px] border-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="{{ route('shop.index') }}" class="flex items-center gap-2 group">
                <div class="bg-[#FFDE00] border-2 border-black px-3 py-1 font-extrabold text-2xl tracking-tight shadow-brutal group-hover:translate-x-[2px] group-hover:translate-y-[2px] group-hover:shadow-none transition-all">
                    BRUTAL.
                </div>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden md:flex flex-1 max-w-md">
                <input type="text" id="searchInput" placeholder="Cari produk..." 
                    class="w-full bg-[#FFFDF5] border-2 border-black px-4 py-2 font-medium focus:outline-none focus:bg-[#FFDE00]/20 shadow-brutal">
            </div>

            <!-- Cart Button -->
            <button onclick="toggleCart()" 
                class="relative bg-[#38BDF8] hover:bg-[#7DD3FC] border-2 border-black px-4 py-2 font-bold flex items-center gap-2 shadow-brutal active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                <span>KERANJANG</span>
                <span id="cartCount" class="bg-black text-[#FFDE00] font-mono text-xs px-2 py-0.5 rounded-none">0</span>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-black text-white border-t-[3px] border-black mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="font-extrabold text-xl text-[#FFDE00]">BRUTAL.STORE</div>
            <p class="font-mono text-xs text-gray-300">© {{ date('Y') }} Dibangun dengan Laravel & Tailwind CSS.</p>
        </div>
    </footer>

    <!-- Slide-Over Cart Drawer -->
    <div id="cartDrawer" class="fixed inset-0 z-50 hidden">
        <div onclick="toggleCart()" class="absolute inset-0 bg-black/50 backdrop-blur-[1px]"></div>
        <div class="absolute right-0 top-0 h-full w-full max-w-md bg-[#FFFDF5] border-l-[3px] border-black p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b-2 border-black pb-4">
                    <h2 class="text-2xl font-extrabold uppercase">Keranjang Kamu</h2>
                    <button onclick="toggleCart()" class="bg-[#FF6B6B] border-2 border-black px-3 py-1 font-bold shadow-brutal active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">
                        X
                    </button>
                </div>
                <div id="cartItems" class="mt-6 space-y-4 max-h-[60vh] overflow-y-auto pr-1">
                    <p class="font-mono text-sm text-gray-600">Keranjang masih kosong.</p>
                </div>
            </div>

            <div class="border-t-2 border-black pt-4 bg-white p-4 border-2 shadow-brutal">
                <div class="flex justify-between items-center font-bold text-lg mb-4">
                    <span>TOTAL</span>
                    <span id="cartTotal" class="font-mono">Rp 0</span>
                </div>
                <button onclick="alert('Lanjut ke halaman Checkout Laravel!')" 
                    class="w-full bg-[#4ADE80] hover:bg-[#22C55E] border-2 border-black py-3 font-extrabold text-lg uppercase shadow-brutal active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                    Checkout Sekarang →
                </button>
            </div>
        </div>
    </div>

    <!-- Script Interaksi Keranjang & Pencarian -->
    <script>
        let cart = [];

        function toggleCart() {
            document.getElementById('cartDrawer').classList.toggle('hidden');
        }

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            renderCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const countEl = document.getElementById('cartCount');
            const totalEl = document.getElementById('cartTotal');

            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

            countEl.innerText = totalQty;
            totalEl.innerText = formatRupiah(totalPrice);

            if (cart.length === 0) {
                container.innerHTML = '<p class="font-mono text-sm text-gray-600">Keranjang masih kosong.</p>';
                return;
            }

            container.innerHTML = cart.map(item => `
                <div class="bg-white border-2 border-black p-3 shadow-brutal flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-sm">${item.name}</h4>
                        <p class="font-mono text-xs text-gray-700">${formatRupiah(item.price)} x ${item.qty}</p>
                    </div>
                    <button onclick="removeFromCart(${item.id})" class="bg-[#FF6B6B] border-2 border-black px-2 py-1 text-xs font-bold">
                        Hapus
                    </button>
                </div>
            `).join('');
        }
    </script>
    @stack('scripts')
</body>
</html>