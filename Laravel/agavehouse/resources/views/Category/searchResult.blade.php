<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Pencarian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'sans-serif', Poppins;
            padding-top: 0px;
            padding-bottom: 0px;
        }

        .container h3 {
            margin-top: 30px;
            margin-bottom: 30px;
            font-weight: bold;
            color: #198754;
        }

        .card {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
        }

        .card-text {
            color: #666;
            margin-bottom: 10px;
        }

        .btn-success {
            background-color: #1dbf73;
            border: none;
        }

        .btn-success:hover {
            background-color: #198754;
        }

        .not-found {
            text-align: center;
            color: #999;
            font-style: italic;
        }
    </style>
</head>

<body>
    @include('Layout.header')

    <div class="container">
        <h3>Hasil Pencarian untuk: <span class="text-dark">{{ $keyword }}</span></h3>

        @if ($products->isEmpty())
            <p class="not-found">Tidak ada produk ditemukan.</p>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach ($products as $product)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('Photos/' . $product->image_product) }}" class="card-img-top"
                                alt="{{ $product->name_product }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title">{{ $product->name_product }}</h5>
                                    <p class="card-text text-muted">Rp
                                        {{ number_format($product->price_product, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-end mt-2">
                                    <a href="{{ route('detailProduct', $product->id_product) }}"
                                        class="btn btn-success btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    @include('Layout.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
