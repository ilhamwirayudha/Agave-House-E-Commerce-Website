<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Agave House</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome sekarang menggunakan tag <i>, jadi kita pakai dari CDN Font Awesome langsung --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        
        body {
            font-family: 'sans-serif', Poppins;
        }

        .product-card {
            border-radius: 0.5rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: white;
            height: 100%;
            border: 2px solid transparent;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
            border-color: #198754;
            /* Warna hijau Bootstrap */
        }

        .product-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
            display: block;
        }

        .same-text h5 {
            font-size: 15px;
            font-weight: 700;
        }

        .same-text p {
            font-size: 13px;
            color: #4a5568;
        }
    </style>
</head>

<body class="bg-light">

    @include('Layout.header')

    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h4 fw-bold">All Products</h1>

            {{-- PENAMBAHAN 1: Tombol "Add Product" hanya muncul untuk admin --}}
            @role('admin')
                <a href="{{ route('products.create') }}" class="btn btn-success d-flex align-items-center">
                    <i class="fas fa-plus me-2"></i> Add Product
                </a>
            @endrole
        </div>

        <div class="row g-4" id="productGrid">
            @foreach ($products as $product)
                <div class="col-md-4">
                    <div class="product-card">
                        <a href="/productdetail/{{ $product->id_product }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('Photos/' . $product->image_product) }}" class="product-image"
                                alt="{{ $product->name_product }}">
                        </a>
                        <div class="p-3 same-text">
                            <h5>{{ $product->name_product }}</h5>
                            <p>{{ $product->description_product_cart }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center px-3 pb-3">
                            <span class="text-success fw-semibold">
                                Rp {{ number_format($product->price_product, 0, ',', '.') }}
                            </span>

                            {{-- PENAMBAHAN 2: Tampilkan tombol sesuai role --}}
                            <div class="d-flex gap-2">
                                @role('admin')
                                    {{-- Tampilkan tombol Edit & Delete untuk Admin --}}
                                    <a href="{{ route('products.edit', $product->id_product) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger delete-product"
                                        data-id="{{ $product->id_product }}" data-name="{{ $product->name_product }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    {{-- Tampilkan tombol Add to Cart untuk role lain (customer) --}}
                                    <a href="{{ route('detailProduct', ['id_product' => $product->id_product]) }}" class="btn btn-sm btn-success">
                                        View Details
                                    </a>
                                @endrole
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    @include('Layout.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika "Delete Product"
            const deleteButtons = document.querySelectorAll('.delete-product');
            if (deleteButtons) {
                deleteButtons.forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const productId = this.getAttribute('data-id');
                        const deleteButton = this;

                        Swal.fire({
                            title: 'Delete product?',
                            text: "This action cannot be undone.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, delete it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch(`/products/${productId}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector(
                                                    'meta[name="csrf-token"]')
                                                .getAttribute('content'),
                                            'Accept': 'application/json'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            deleteButton.closest('.col-md-4').remove();
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Deleted!',
                                                showConfirmButton: false,
                                                timer: 1500
                                            });
                                        }
                                    });
                            }
                        });
                    });
                });
            }
        });
    </script>
</body>

</html>
