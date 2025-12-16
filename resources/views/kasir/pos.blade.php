@extends('layouts.app')
@section('title', 'Cafe Menu • ' . auth()->user()->name)

@section('content')
<style>
    /* Main Layout */
    .pos-container {
        display: grid;
        grid-template-columns: 1fr 380px;
        min-height: 100vh;
        background: #f5f5f5;
    }

    /* Left Panel - Products */
    .products-panel {
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    /* Right Panel - Cart */
    .cart-panel {
        background: #ffffff;
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: sticky;
        top: 0;
        border-left: 1px solid #e0e0e0;
    }

    .cart-header {
        background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
        padding: 24px 20px;
        text-align: left;
    }

    .cart-header h3 {
        color: white;
        font-weight: 700;
        font-size: 1.3rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cart-header .item-count {
        color: rgba(255,255,255,0.8);
        font-size: 0.9rem;
        font-weight: 400;
        margin-top: 4px;
    }

    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 0;
        background: #f8f9fa;
    }

    .cart-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #888;
        padding: 40px;
    }

    .cart-empty i {
        font-size: 4rem;
        color: #ccc;
        margin-bottom: 16px;
    }

    .cart-empty p {
        font-size: 1rem;
        color: #666;
        margin: 0;
    }

    .cart-empty small {
        font-size: 0.85rem;
        color: #888;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #e0e0e0;
        background: #ffffff;
    }

    .cart-item:hover {
        background: #f5f5f5;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        color: #333;
        font-weight: 500;
        font-size: 0.95rem;
        margin-bottom: 4px;
    }

    .cart-item-qty {
        color: #666;
        font-size: 0.85rem;
    }

    .cart-item-price {
        color: #333;
        font-weight: 600;
        font-size: 0.95rem;
        text-align: right;
    }

    .cart-item-actions {
        display: flex;
        gap: 8px;
        margin-left: 12px;
    }

    .cart-item-actions button {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-qty-minus {
        background: #dc3545;
        color: white;
    }

    .btn-qty-plus {
        background: #28a745;
        color: white;
    }

    .btn-remove {
        background: #e0e0e0;
        color: #666;
    }

    .cart-footer {
        background: #ffffff;
        padding: 20px;
        border-top: 1px solid #e0e0e0;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .cart-total-label {
        color: #666;
        font-size: 0.95rem;
    }

    .cart-total-amount {
        color: #f97316;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .btn-checkout {
        width: 100%;
        background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 16px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(91, 33, 182, 0.4);
        color: white;
    }

    /* Header */
    .pos-header {
        background: white;
        padding: 20px 24px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pos-header .logo {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pos-header .logo i {
        font-size: 1.8rem;
        color: #f97316;
    }

    .pos-header .logo h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #f97316;
        margin: 0;
    }

    .pos-header .logo p {
        font-size: 0.85rem;
        color: #666;
        margin: 0;
    }

    .pos-header .header-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .pos-header .header-actions a,
    .pos-header .header-actions button {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .pos-header .header-actions a:hover,
    .pos-header .header-actions button:hover {
        background: #f5f5f5;
        border-color: #ccc;
    }

    /* Search & Filters */
    .search-filters {
        background: white;
        padding: 16px 24px;
        border-bottom: 1px solid #e0e0e0;
    }

    .search-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 16px;
        align-items: end;
    }

    .search-box {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .search-box label {
        font-size: 0.75rem;
        color: #888;
        text-transform: uppercase;
        font-weight: 600;
    }

    .search-box .input-wrapper {
        position: relative;
    }

    .search-box .input-wrapper i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .search-box input {
        width: 100%;
        padding: 12px 12px 12px 42px;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .search-box input:focus {
        border-color: #7c3aed;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .filter-group label {
        font-size: 0.75rem;
        color: #888;
        text-transform: uppercase;
        font-weight: 600;
    }

    .filter-group select {
        padding: 10px 32px 10px 14px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9rem;
        background: white;
        cursor: pointer;
        outline: none;
        min-width: 120px;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23666' viewBox='0 0 16 16'%3E%3Cpath d='M8 10.5l-5-5h10l-5 5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    /* Product Grid */
    .products-grid-container {
        flex: 1;
        overflow-y: auto;
        padding: 20px 24px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #e0e0e0;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .product-image {
        height: 140px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image .no-image {
        color: #ccc;
        font-size: 3rem;
    }

    .product-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
    }

    .badge-category {
        background: #f97316;
    }

    .badge-stock {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
    }

    .badge-habis {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(220, 53, 69, 0.9);
        color: white;
        padding: 8px 20px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .product-info {
        padding: 14px;
    }

    .product-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        height: 40px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .product-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #f97316;
        margin: 0;
    }

    /* Dark Mode */
    body.dark-mode .pos-container {
        background: #121212;
    }

    body.dark-mode .products-panel {
        background: #121212;
    }

    body.dark-mode .pos-header {
        background: #1e1e1e;
        border-color: #333;
    }

    body.dark-mode .pos-header .logo h2 {
        color: #f97316;
    }

    body.dark-mode .pos-header .logo p {
        color: #888;
    }

    body.dark-mode .pos-header .header-actions a,
    body.dark-mode .pos-header .header-actions button {
        background: #2d2d2d;
        border-color: #444;
        color: #ccc;
    }

    body.dark-mode .search-filters {
        background: #1e1e1e;
        border-color: #333;
    }

    body.dark-mode .search-box label {
        color: #888;
    }

    body.dark-mode .search-box input {
        background: #2d2d2d;
        border-color: #444;
        color: white;
    }

    body.dark-mode .search-box input::placeholder {
        color: #888;
    }

    body.dark-mode .filter-group label {
        color: #888;
    }

    body.dark-mode .filter-group select {
        background: #2d2d2d;
        border-color: #444;
        color: white;
    }

    body.dark-mode .products-grid-container {
        background: #121212;
    }

    body.dark-mode .product-card {
        background: #1e1e1e;
        border-color: #333;
    }

    body.dark-mode .product-name {
        color: white;
    }

    body.dark-mode .product-image {
        background: #2d2d2d;
    }

    /* Dark Mode - Cart Panel */
    body.dark-mode .cart-panel {
        background: #1a1a2e;
        border-color: #333;
    }

    body.dark-mode .cart-items {
        background: #1a1a2e;
    }

    body.dark-mode .cart-item {
        background: #1a1a2e;
        border-color: #2d2d44;
    }

    body.dark-mode .cart-item:hover {
        background: #252542;
    }

    body.dark-mode .cart-item-name {
        color: white;
    }

    body.dark-mode .cart-item-qty {
        color: #888;
    }

    body.dark-mode .cart-item-price {
        color: white;
    }

    body.dark-mode .btn-remove {
        background: #444;
        color: #aaa;
    }

    body.dark-mode .cart-footer {
        background: #1a1a2e;
        border-color: #2d2d44;
    }

    body.dark-mode .cart-total-label {
        color: #888;
    }

    body.dark-mode .cart-empty {
        color: #666;
    }

    body.dark-mode .cart-empty i {
        color: #444;
    }

    body.dark-mode .cart-empty p {
        color: #666;
    }

    body.dark-mode .cart-empty small {
        color: #555;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .pos-container {
            grid-template-columns: 1fr;
        }

        .cart-panel {
            position: fixed;
            right: -100%;
            top: 0;
            width: 100%;
            max-width: 380px;
            z-index: 1000;
            transition: right 0.3s ease;
        }

        .cart-panel.open {
            right: 0;
        }

        .cart-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .cart-overlay.open {
            display: block;
        }

        .mobile-cart-btn {
            display: flex !important;
        }
    }

    @media (min-width: 993px) {
        .mobile-cart-btn {
            display: none !important;
        }

        .cart-overlay {
            display: none !important;
        }

        .cart-close-btn {
            display: none !important;
        }
    }

    @media (max-width: 768px) {
        .search-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .products-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .product-image {
            height: 120px;
        }

        .pos-header {
            padding: 16px;
        }

        .pos-header .logo h2 {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }
    }

</style>

<script>
    // Format number to Rupiah
    function formatRupiah(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Refresh cart UI without page reload
    function refreshCartUI() {
        fetch("{{ route('kasir.api.cart') }}")
            .then(response => response.json())
            .then(data => {
                updateCartDisplay(data);
            })
            .catch(error => console.error('Error refreshing cart:', error));
    }

    // Refresh products UI without page reload
    function refreshProductsUI() {
        fetch("{{ route('kasir.api.products') }}")
            .then(response => response.json())
            .then(data => {
                updateProductsDisplay(data.products);
            })
            .catch(error => console.error('Error refreshing products:', error));
    }

    // Update cart display
    function updateCartDisplay(data) {
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotalAmount = document.querySelector('.cart-total-amount');
        const cartItemCount = document.querySelector('.cart-header .item-count');
        const mobileCartBadge = document.querySelector('.mobile-cart-btn span');

        // Update total
        if (cartTotalAmount) {
            cartTotalAmount.textContent = data.formatted_total;
        }

        // Update item count
        if (cartItemCount) {
            cartItemCount.textContent = data.count + ' Item';
        }

        // Update mobile badge
        if (data.count > 0) {
            if (mobileCartBadge) {
                mobileCartBadge.textContent = data.count;
                mobileCartBadge.style.display = 'flex';
            } else {
                const btn = document.querySelector('.mobile-cart-btn');
                if (btn) {
                    const badge = document.createElement('span');
                    badge.style.cssText = 'position: absolute; top: -4px; right: -4px; background: #dc3545; color: white; font-size: 0.7rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center;';
                    badge.textContent = data.count;
                    btn.appendChild(badge);
                }
            }
        } else if (mobileCartBadge) {
            mobileCartBadge.style.display = 'none';
        }

        // Update cart items
        if (cartItemsContainer) {
            if (data.count === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="cart-empty">
                        <i class="fas fa-shopping-bag"></i>
                        <p>Keranjang Kosong</p>
                        <small>Klik menu untuk menambahkan</small>
                    </div>
                `;
            } else {
                let html = '';
                for (const [id, item] of Object.entries(data.cart)) {
                    const subtotal = item.price * item.quantity;
                    html += `
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-qty">${item.quantity} x ${formatRupiah(item.price)}</div>
                            </div>
                            <div class="cart-item-price">${formatRupiah(subtotal)}</div>
                            <div class="cart-item-actions">
                                <button type="button" class="btn-qty-minus" onclick="event.stopPropagation(); updateCartItem(${id}, -1)">−</button>
                                <button type="button" class="btn-qty-plus" onclick="event.stopPropagation(); updateCartItem(${id}, 1)">+</button>
                                <button type="button" class="btn-remove" onclick="event.stopPropagation(); removeCartItem(${id})"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;
                }
                cartItemsContainer.innerHTML = html;
            }
        }
    }

    // Update products display
    function updateProductsDisplay(products) {
        products.forEach(product => {
            const card = document.querySelector(`.product-card[data-product-id="${product.id}"]`);
            if (card) {
                // Update stock badge
                const stockBadge = card.querySelector('.badge-stock');
                const habisLabel = card.querySelector('.badge-habis');

                if (product.stock > 0) {
                    if (stockBadge) {
                        stockBadge.innerHTML = `<i class="fas fa-shopping-cart"></i> ${product.stock}`;
                        stockBadge.style.display = 'block';
                    }
                    if (habisLabel) habisLabel.remove();
                    card.onclick = function() { addToCart(product.id, product.stock); };
                } else {
                    if (stockBadge) stockBadge.style.display = 'none';
                    if (!habisLabel) {
                        const imgDiv = card.querySelector('.product-image');
                        if (imgDiv) {
                            const label = document.createElement('span');
                            label.className = 'badge-habis';
                            label.textContent = 'HABIS';
                            imgDiv.appendChild(label);
                        }
                    }
                    card.onclick = function() { alert('Stok habis!'); };
                }

                // Update data attribute
                card.dataset.stock = product.stock;
            }
        });
    }

    function addToCart(productId, stock) {
        if (stock <= 0) {
            alert('Stok habis!');
            return;
        }

        const audio = document.getElementById('pling');
        if (audio) audio.play();

        fetch("{{ route('kasir.pos.add') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh tanpa reload halaman
                refreshCartUI();
                refreshProductsUI();
            } else {
                alert(data.error || 'Gagal menambahkan ke keranjang');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }

    function updateCartItem(productId, change) {
        fetch("{{ route('kasir.pos.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId, change: change })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh tanpa reload halaman
                refreshCartUI();
                refreshProductsUI();
            } else {
                alert(data.error || 'Gagal mengupdate keranjang');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }

    function removeCartItem(productId) {
        fetch("{{ route('kasir.pos.remove') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh tanpa reload halaman
                refreshCartUI();
                refreshProductsUI();
            } else {
                alert(data.error || 'Gagal menghapus item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }

    function toggleCart() {
        document.querySelector('.cart-panel').classList.toggle('open');
        document.querySelector('.cart-overlay').classList.toggle('open');
    }

    function closeCart() {
        document.querySelector('.cart-panel').classList.remove('open');
        document.querySelector('.cart-overlay').classList.remove('open');
    }

    // Auto refresh setiap 5 detik untuk sync data real-time
    setInterval(function() {
        refreshProductsUI();
    }, 5000);
</script>

<div class="pos-container">
    <!-- Left Panel - Products -->
    <div class="products-panel">
        <!-- Header -->
        <div class="pos-header" data-section="header">
            <div class="logo">
                <a href="{{ route('kasir.dashboard') }}" style="width: 40px; height: 40px; border-radius: 10px; border: 1px solid #e0e0e0; background: white; display: flex; align-items: center; justify-content: center; color: #666; font-size: 1rem; text-decoration: none; margin-right: 8px; transition: all 0.2s ease;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'" title="Kembali">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <i class="fas fa-mug-hot"></i>
                <div>
                    <h2>Cafe Menu</h2>
                    <p>Pilih menu favorit Anda</p>
                </div>
            </div>
            <div class="header-actions">
                <button type="button" class="mobile-cart-btn" onclick="toggleCart()" style="position: relative;">
                    <i class="fas fa-shopping-bag"></i>
                    @if(count(session('cart', [])) > 0)
                        <span style="position: absolute; top: -4px; right: -4px; background: #dc3545; color: white; font-size: 0.7rem; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            {{ count(session('cart', [])) }}
                        </span>
                    @endif
                </button>
                <a href="{{ route('kasir.history') }}" title="Riwayat">
                    <i class="fas fa-history"></i>
                </a>
                <button type="button" id="darkModeToggleHeader" title="Settings">
                    <i class="fas fa-cog"></i>
                </button>
            </div>
        </div>

        <!-- Search & Filters -->
        <div class="search-filters" data-section="search">
            <div class="search-row">
                <div class="search-box">
                    <label>CARI PRODUK</label>
                    <div class="input-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchProduct" placeholder="Ketik nama produk..." autocomplete="off">
                    </div>
                </div>
                <div class="filter-group">
                    <label>KATEGORI</label>
                    <select id="filterCategory">
                        <option value="">Semua</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>


            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-grid-container">
            <div class="products-grid" id="productGrid">
                @foreach($products as $p)
                <div class="product-card" data-product-id="{{ $p->id }}" data-category="{{ $p->category_id }}" data-price="{{ $p->price }}" data-name="{{ strtolower($p->name) }}" data-stock="{{ $p->stock }}"
                     onclick="addToCart({{ $p->id }}, {{ $p->stock }})">
                    <div class="product-image">
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}">
                        @else
                            <i class="fas fa-utensils no-image"></i>
                        @endif

                        @if($p->category)
                            <span class="product-badge badge-category">{{ $p->category->name }}</span>
                        @endif

                        @if($p->stock > 0)
                            <span class="badge-stock"><i class="fas fa-shopping-cart"></i> {{ $p->stock }}</span>
                        @else
                            <span class="badge-habis">HABIS</span>
                        @endif
                    </div>
                    <div class="product-info">
                        <h4 class="product-name">{{ $p->name }}</h4>
                        <p class="product-price">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Cart Overlay for Mobile -->
    <div class="cart-overlay" onclick="closeCart()"></div>

    <!-- Right Panel - Cart -->
    <div class="cart-panel">
        <button type="button" class="cart-close-btn" onclick="closeCart()" style="position: absolute; top: 16px; right: 16px; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; z-index: 10;">
            <i class="fas fa-times"></i>
        </button>

        <div class="cart-header">
            <h3><i class="fas fa-shopping-bag"></i> Pesanan Anda</h3>
            <p class="item-count">{{ count(session('cart', [])) }} Item</p>
        </div>

        <div class="cart-items">
            @php
                $cart = session('cart', []);
                $total = 0;
            @endphp

            @if(count($cart) > 0)
                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">{{ $item['name'] }}</div>
                            <div class="cart-item-qty">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </div>
                        <div class="cart-item-price">Rp {{ number_format($subtotal, 0, ',', '.') }}</div>
                        <div class="cart-item-actions">
                            <button type="button" class="btn-qty-minus" onclick="event.stopPropagation(); updateCartItem({{ $id }}, -1)">−</button>
                            <button type="button" class="btn-qty-plus" onclick="event.stopPropagation(); updateCartItem({{ $id }}, 1)">+</button>
                            <button type="button" class="btn-remove" onclick="event.stopPropagation(); removeCartItem({{ $id }})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="cart-empty">
                    <i class="fas fa-shopping-bag"></i>
                    <p>Keranjang Kosong</p>
                    <small>Klik menu untuk menambahkan</small>
                </div>
            @endif
        </div>

        <div class="cart-footer">
            <div class="cart-total">
                <span class="cart-total-label">Total Pembayaran</span>
                <span class="cart-total-amount">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('kasir.pos.checkout.show') }}" class="btn-checkout" style="text-decoration: none;">
                <i class="fas fa-wallet"></i>
                BAYAR SEKARANG
            </a>
        </div>
    </div>
</div>

<audio id="pling" src="{{ asset('sounds/pling.mp3') }}" preload="auto"></audio>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchProduct');
    const categoryFilter = document.getElementById('filterCategory');
    const sortFilter = document.getElementById('filterSort');

    function filterProducts() {
        const query = searchInput.value.toLowerCase().trim();
        const categoryId = categoryFilter.value;

        document.querySelectorAll('.product-card').forEach(card => {
            const name = card.dataset.name;
            const category = card.dataset.category;

            const matchesSearch = query === '' || name.includes(query);
            const matchesCategory = categoryId === '' || category === categoryId;

            card.style.display = matchesSearch && matchesCategory ? 'block' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterProducts);
    if (categoryFilter) categoryFilter.addEventListener('change', filterProducts);
});
</script>
@endsection

