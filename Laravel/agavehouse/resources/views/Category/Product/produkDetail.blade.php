<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* General styles for desktop */
        body {
            font-family: 'sans-serif', Poppins;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .product-image {
            flex: 1 1 45%;
            margin-right: 20px;
        }

        .product-image img {
            width: 100%;
            border-radius: 12px;
        }

        .product-image {
            width: 600px;
            height: 500px;
            position: relative;
            background-color: #d3d3d3;
            /* Warna abu-abu untuk area kosong */
            overflow: hidden;
            margin-right: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: solid 1px green;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* Menjaga rasio aspek gambar */
        }

        .product-details {
            flex: 1 1 45%;
        }

        .product-details h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .product-details .price {
            font-size: 22px;
            color: #38a169;
            margin-bottom: 15px;
        }

        .product-details .description {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }

        .product-details .quantity {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .product-details .quantity button {
            padding: 5px 10px;
            border: 1px solid #ddd;
            background-color: #f1f1f1;
            cursor: pointer;
        }

        .product-details .quantity input {
            width: 50px;
            text-align: center;
            padding: 5px;
            margin: 0 0px;
            border: 1px solid #ddd;
        }

        .product-details .add-to-cart,
        .product-details .buy-now {
            padding: 10px 20px;
            background-color: #38a169;
            color: white;
            font-size: 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            display: inline-block;
            width: 100%;
            text-align: center;
        }

        .product-details .buy-now {
            background-color: #2f855a;
        }

        .product-details .add-to-cart:hover,
        .product-details .buy-now:hover {
            background-color: #2f855a;
        }

        .product-details .love-icon {
            font-size: 24px;
            color: #ccc;
            /* Grey when not clicked */
            cursor: pointer;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        .product-details .love-icon.loved {
            color: #e53e3e;
            /* Red when clicked */
        }

        .product-info {
            margin-top: 30px;
            font-size: 14px;
            color: #777;
        }

        .product-info a {
            color: #38a169;
            text-decoration: none;
        }

        .product-info a:hover {
            text-decoration: underline;
        }

        .stock {
            margin-left: 10px;
        }

        /* Media Query for mobile devices */
        @media screen and (max-width: 768px) {

            /* Stack image and details vertically on small screens */
            .container {
                flex-direction: column;
                align-items: center;
                padding: 10px;
            }

            .product-image,
            .product-details {
                flex: 1 1 100%;
                margin: 0px 25px 25px 20px;
                margin-right: 50px;
            }

            .product-details h1 {
                font-size: 20px;
            }

            .product-details .price {
                font-size: 20px;
            }

            .product-details .description {
                font-size: 14px;
            }

            .product-details .quantity button {
                font-size: 14px;
            }

            .product-details .quantity input {
                width: 40px;
                font-size: 14px;
            }

            .product-details .add-to-cart,
            .product-details .buy-now {
                font-size: 14px;
                padding: 8px 18px;
            }

            .product-info {
                font-size: 12px;
            }
        }

        /* Remove border & background from wishlist button */
        .wishlist-icon-btn {
            all: unset;
            /* Reset semua gaya default browser */
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            margin: 0;
        }

        .wishlist-icon-btn:hover,
        .wishlist-icon-btn:focus,
        .wishlist-icon-btn:active {
            background: none !important;
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
            color: inherit !important;
        }

        .love-icon {
            font-size: 24px;
            color: #ccc;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .love-icon.loved {
            color: #e53e3e;
        }

        .wishlist-icon-btn:hover .love-icon {
            transform: scale(1.1);
            color: #e53e3e;
            /* Optional: merah saat hover */
        }
    </style>
</head>

<body>

    @include('Layout.header')
    <div class="container">
        <div class="product-image">
            <img src="{{ asset('Photos/' . $product->image_product) }}" alt="{{ $product->name_product }}" />
        </div>
        <div class="product-details">
            <h1>{{ $product->name_product }}</h1>
            <p class="price">Rp {{ number_format($product->price_product, 0, ',', '.') }}</p>
            <p class="description">{{ $product->description_product_detail }}</p>

            <!-- Add Icon Love -->

            <form action="{{ route('wishlist.store') }}" method="POST" id="wishlistForm"
                style="display: inline-block; margin-bottom: 20px;">
                @csrf
                <input type="hidden" name="id_product" value="{{ $product->id_product }}">
                <button type="submit" class="wishlist-icon-btn" title="Add to Wishlist">
                    <i id="loveIcon" class="fas fa-heart love-icon {{ $isWishlisted ? 'loved' : '' }}"></i>
                </button>
            </form>

            <!-- Quantity Section -->

            <button class="btn btn-sm btn-success add-to-cart" data-id="{{ $product->id_product }}"
                data-name="{{ $product->name_product }}" data-price="{{ $product->price_product }}"
                data-description="{{ $product->description_product_cart }}">
                Add to Cart
            </button>


            <div class="product-info">
                <p>Pickup available at <strong>308 Jay Street</strong><br>
                    Usually ready in 2-4 days</p>
                <a href="#">View store information</a>
            </div>
        </div>
    </div>
</body>

{{-- Letakkan di bagian bawah file Blade, sebelum </body> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- Pastikan SweetAlert2 sudah ada --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- Pastikan SweetAlert2 sudah ada --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- LOGIKA UNTUK WISHLIST ---
        const wishlistForm = document.getElementById('wishlistForm');
        if (wishlistForm) {
            wishlistForm.addEventListener('submit', function(event) {
                event.preventDefault(); // Mencegah form refresh halaman
                const form = this;
                const loveIcon = form.querySelector('#loveIcon');
                const formData = new FormData(form);

                fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => {
                        if (response.redirected) {
                            window.location.href = response
                                .url; // Arahkan ke halaman login jika di-redirect
                            return;
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data) return;

                        if (data.status === 'success') {
                            loveIcon.classList.add('loved');
                            Swal.fire({
                                title: 'Success!',
                                text: data.message,
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else if (data.status === 'removed') { // Tambahkan logika untuk remove
                            loveIcon.classList.remove('loved');
                            Swal.fire({
                                title: 'Removed',
                                text: data.message,
                                icon: 'info',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else if (data.status === 'info') {
                            Swal.fire({
                                title: 'Info',
                                text: data.message,
                                icon: 'info'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error saat wishlist:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan.',
                            icon: 'error'
                        });
                    });
            });
        }

        // --- LOGIKA UNTUK QUANTITY BUTTONS (BARU) ---
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');
        const quantityInput = document.getElementById('quantityInput');

        if (decreaseBtn && increaseBtn && quantityInput) {
            decreaseBtn.addEventListener('click', () => {
                let currentValue = parseInt(quantityInput.value, 10);
                if (currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });

            increaseBtn.addEventListener('click', () => {
                let currentValue = parseInt(quantityInput.value, 10);
                let maxStock = parseInt(quantityInput.max, 10);
                if (currentValue < maxStock) {
                    quantityInput.value = currentValue + 1;
                }
            });
        }

        // --- LOGIKA UNTUK ADD TO CART (DIPERBAIKI) ---
        const addToCartBtn = document.querySelector('.add-to-cart');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const productId = this.dataset.id;
                const productName = this.dataset.name;
                const productPrice = this.dataset.price;
                const productDescription = this.dataset.description;
                const quantity = 1;

                fetch('/cart', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            id_product: productId, // Sesuaikan key dengan backend
                            name_product: productName,
                            price_product: productPrice,
                            description: productDescription,
                            quantity: quantity
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Added to Cart!',
                                text: `${productName} has been added to your cart.`,
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            // Opsional: update cart count di header
                            // document.getElementById('cart-count').innerText = data.cartCount;
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.message || 'Gagal menambahkan produk.',
                                icon: 'error'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error adding product to cart:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'Failed to add product to cart.',
                            icon: 'error'
                        });
                    });
            });
        }
    });
</script>

</html>
