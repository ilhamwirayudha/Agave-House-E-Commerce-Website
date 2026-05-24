{{-- resources/views/wishlist.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- FontAwesome jika perlu untuk ikon di header/footer --}}
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
            background-color: #f4f4f4;
        }

        .wishlist-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .wishlist-header {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* Styling untuk grid produk wishlist */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(450px, 1fr));
            gap: 20px;
        }

        .wishlist-item {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .wishlist-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0);
        }

        .wishlist-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 0px;
            flex-shrink: 0;
            /* Mencegah gambar menyusut */
        }

        .wishlist-details {
            flex-grow: 1;
            text-align: left;
        }

        .wishlist-details h3 {
            margin: 0 0 5px 0;
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
        }

        .wishlist-details p {
            margin: 5px 0;
            color: #777;
            font-size: 0.9em;
        }

        .wishlist-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding-left: 15px;
        }

        .btn-custom {
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85em;
            min-width: 120px;
            text-align: center;
        }

        .btn-add-cart {
            background-color: #0d6efd;
            /* Warna biru Bootstrap */
        }

        .btn-add-cart:hover {
            background-color: #0b5ed7;
        }

        .btn-remove {
            background-color: #dc3545;
            /* Warna merah Bootstrap */
        }

        .btn-remove:hover {
            background-color: #bb2d3b;
        }

        /* --- Styling untuk pesan "Wishlist Kosong" --- */
        .empty-wishlist-wrapper {
            /* Menggunakan Flexbox untuk centering vertikal dan horizontal */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            /* Tinggi minimum agar bisa di tengah layar */
        }

        .empty-wishlist-box {
            text-align: center;
            padding: 40px 50px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Di dalam tag <style> kamu */
        .btn-discover-green {
            background-color: #198754;
            /* Warna hijau gelap seperti header tabel */
            color: white;
            border-color: #198754;
            padding: 10px;
            border-radius: 10px;
            text-decoration: none;
            /* Tambahkan warna border agar konsisten */
        }


        .btn-discover-green:hover {
            background-color: #157347;
            /* Warna hijau sedikit lebih gelap untuk hover */
            color: white;
            border-color: #157347;
        }

        /* --- Media Query untuk Tampilan Mobile --- */
        @media (max-width: 768px) {
            .wishlist-grid {
                /* Ubah menjadi 1 kolom di mobile */
                grid-template-columns: 1fr;
            }

            .wishlist-header {
                font-size: 1.5rem;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .wishlist-item {
                /* Tumpuk elemen secara vertikal di layar sangat kecil */
                flex-direction: column;
                text-align: center;
            }

            .wishlist-item img {
                margin-right: 0;
                margin-bottom: 15px;
                /* Beri jarak antara gambar dan detail */
            }

            .wishlist-details {
                text-align: center;
                margin-bottom: 15px;
                /* Beri jarak antara detail dan tombol */
            }

            .wishlist-actions {
                padding-left: 0;
                /* Hapus padding kiri */
                flex-direction: row;
                /* Jejerkan tombol secara horizontal di mobile */
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    @include('Layout.header')
    <main class="flex-fill">
        <div class="wishlist-container">

            <div class="wishlist-container">
                <h1 class="wishlist-header">My Wishlist</h1>

                {{-- Tampilkan pesan sukses atau info --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif


                {{-- Cek apakah wishlist kosong atau tidak --}}
                @if ($wishlistItems->isEmpty())
                    {{-- Tampilan JIKA WISHLIST KOSONG --}}
                    <div class="empty-wishlist-wrapper">
                        <div class="empty-wishlist-box">
                            <p class="lead">Your wishlist is empty.</p>
                            <a href="{{ route('products.store') }}" class="btn-discover-green">Discover Products</a>
                            {{-- Ganti dengan route halaman produkmu --}}
                        </div>
                    </div>
                @else
                    {{-- Tampilan JIKA WISHLIST ADA ISINYA --}}
                    <div class="wishlist-grid">
                        @foreach ($wishlistItems as $item)
                            <div class="wishlist-item">
                                @if ($item->product)
                                    <img src="{{ asset('Photos/' . $item->product->image_product) }}"
                                        alt="{{ $item->product->name_product }}">
                                    <div class="wishlist-details">
                                        <h3>{{ $item->product->name_product }}</h3>
                                        <p>{{ $item->product->description_product_cart }}</p>
                                        <p class="fw-bold text-success">Rp
                                            {{ number_format($item->product->price_product, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="wishlist-actions">
                                        <button class="btn btn-custom btn-success add-to-cart"
                                            data-id="{{ $item->product->id_product }}"
                                            data-name="{{ $item->product->name_product }}"
                                            data-price="{{ $item->product->price_product }}"
                                            data-description="{{ $item->product->description_product_cart }}">
                                            Add to Cart
                                        </button>

                                        {{-- Form untuk Remove from Wishlist --}}
                                        <form
                                            action="{{ route('wishlist.destroy', ['wishlist' => $item->id_wishlist]) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-custom btn-remove">Remove</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>

    @include('Layout.footer')

    {{-- Bootstrap JS (opsional, jika diperlukan) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- Pastikan SweetAlert2 di-load --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Pilih SEMUA tombol dengan querySelectorAll
            const addToCartButtons = document.querySelectorAll('.add-to-cart');

            // 2. Loop setiap tombol dan pasang event listener
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // 'this' mengacu pada tombol yang sedang diklik
                    const productId = this.dataset.id;
                    const productName = this.dataset.name;
                    const productPrice = this.dataset.price;
                    const productDescription = this.dataset.description;
                    const quantity = 1;

                    // Tampilkan notifikasi atau kirim data ke server
                    console.log('Adding:', {
                        productName,
                        productId
                    }); // Untuk debugging

                    // Logika fetch ke endpoint /cart tetap sama
                    fetch('/cart', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                id_product: productId,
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
            });
        });
    </script>
</body>

</html>
