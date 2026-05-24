<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'sans-serif', Poppins;
        }

        .order-history-container {
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .order-history-title {
            font-size: 1.75rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        .table-container {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            overflow-x: auto;
        }

        .table thead th {
            background-color: #198754;
            color: white;
            text-transform: uppercase;
            font-size: 0.875em;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table th,
        .table td {
            padding: 15px;
            /* Ganti padding yang lebih sesuai */
            vertical-align: middle;
        }

        .product-list {
            list-style-type: decimal;
            padding-left: 20px;
            margin-bottom: 0;
        }

        .status-badge {
            padding: 0.35em 0.75em;
            font-size: 0.75em;
            font-weight: 500;
            border-radius: 50rem;
        }

        .status-selesai {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-diproses {
            background-color: #fff3cd;
            color: #664d03;
        }

        .status-dibatalkan {
            background-color: #f8d7da;
            color: #842029;
        }

        /* Styling untuk tampilan mobile */
        @media (max-width: 768px) {
            .order-history-title {
                font-size: 1.5rem;
                text-align: center;
            }

            .table th,
            .table td {
                padding: 10px;
                font-size: 0.875em;
            }

            .table thead th {
                font-size: 0.75em;
            }

            .product-list {
                padding-left: 15px;
            }

            /* Menyembunyikan kolom yang tidak perlu pada tampilan mobile */
            .d-none {
                display: none !important;
            }

            /* Menambahkan scroll horizontal pada tabel */
            .table-container {
                overflow-x: auto;
            }
        }
    </style>

</head>

<body>
    @include('Layout.header')

    <div class="container order-history-container">
        <h1 class="order-history-title">Riwayat Pesanan Saya</h1>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="d-none d-md-table-cell">#Order</th>
                        <th class="d-none d-md-table-cell">Tanggal Pickup</th>
                        <th>Produk</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $order)
                        <tr>
                            <td>{{ $order->id_sales }}</td>
                            <td>{{ $order->date_pickup }} {{ $order->time_pickup }}</td>
                            <td>{{ $order->name_product }}</td>
                            <td>Rp {{ number_format($order->price_sales, 0, ',', '.') }}</td>
                            <td>
                                @if ($order->status_sales == 0)
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-success">Sukses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
