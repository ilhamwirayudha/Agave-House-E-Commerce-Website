<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'sans-serif', Poppins;
            background-color: #f8f9fa;
        }

        .card-summary {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .card-header {
            padding-top: 16px;
            padding-bottom: 16px;
            padding-left: 15px;
            padding-right: 20px;
        }

        .summary-icon {
            font-size: 20px;
            background-color: #e9f9ee;
            color: #28a745;
            width: 20px;
            height: 20px;
            padding: 20px;
            border-radius: 90%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .table-container {
            max-height: 300px;
            overflow-y: auto;
            overflow-x: auto;
        }

        .table thead {
            background-color: #525252;
            font-size: 12px;
        }

        .table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            font-size: 10px;
            color: #a09f9f;
            background-color: #eeeeee;
        }

        .badge {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 12px;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-primary {
            background-color: #cce5ff;
            color: #004085;
        }

        .top-products {
            margin-top: 40px;
        }

        .top-products h3 {
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        .table-hover {
            cursor: pointer;
        }

        .product {
            margin-bottom: 20px;
        }

        .info {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .dot {
            width: 10px;
            height: 10px;
            background-color: #38a169;
            border-radius: 50%;
            margin-right: 10px;
        }

        .bar-container {
            background-color: #e2e8f0;
            border-radius: 8px;
            height: 10px;
            width: 100%;
            overflow: hidden;
        }

        .bar-wrapper {
            background-color: #e2e8f0;
            border-radius: 8px;
            height: 20px;
            width: 100%;
            position: relative;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .bar {
            height: 100%;
            background-color: #38a169;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 8px;
            position: relative;
            color: white;
            font-size: 12px;
            font-weight: 500;
            max-width: 100%;
        }

        .sold {
            font-size: 14px;
            margin-top: 4px;
            display: inline-block;
        }

        @media (max-width: 768px) {
            .card-summary {
                flex-direction: column !important;
                align-items: flex-start !important;
                text-align: left;
            }

            .card-summary .card-body {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 0 10px;
            }

            .summary-icon {
                margin-bottom: 10px;
            }

            .table thead {
                display: none;
            }

            .table tbody td {
                display: none;
            }

            .table tbody td:first-child,
            .table tbody td:last-child {
                display: block;
                width: 100%;
                padding: 10px 15px;
                font-size: 14px;
                border-bottom: 1px solid #dee2e6;
            }

            .table tbody tr {
                display: block;
                margin-bottom: 10px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }

            .bar-wrapper {
                height: 14px;
            }

            .modal-dialog {
                margin: 1.5rem auto;
                max-width: 95%;
                width: 100%;
            }

            .modal-content {
                border-radius: 10px;
                padding: 1rem;
                word-break: break-word;
                overflow-x: hidden;
            }

            .modal-header {
                flex-wrap: wrap;
                text-align: center;
                justify-content: center;
            }

            .modal-title {
                width: 100%;
                font-size: 1.25rem;
            }

            .modal-header .btn-close {
                position: absolute;
                top: 10px;
                right: 10px;
            }

            .modal-body .row {
                display: flex;
                flex-direction: column;
            }

            .modal-body .col-6 {
                width: 100% !important;
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<!-- Main -->


<body>
    @include('Layout.header')
    <div class="container py-4">
        <h4 class="mb-4 fw-bold">Sales Report</h4>
        @if (session('Success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card card-summary p-3 d-flex flex-row align-items-center">
                    <div class="summary-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Revenue</small>
                        <h5 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-summary p-3 d-flex flex-row align-items-center">
                    <div class="summary-icon">
                        <i class="bi bi-bag"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Orders</small>
                        <h5 class="mb-0 fw-bold">{{ $totalOrders }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-summary p-3 d-flex flex-row align-items-center">
                    <div class="summary-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <small class="text-muted">Customers</small>
                        <h5 class="mb-0 fw-bold">{{ $customerCount }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Recent Orders</div>
            <div class="card-body p-0">
                <div class="table-container">
                    <table id="orders-table" class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr data-details='@json($order)'>
                                    <td data-label="Order ID">{{ $order->id_sales }}</td>
                                    <td data-label="Customer">{{ $order->customer_name }}</td>
                                    <td data-label="Date">
                                        {{ \Carbon\Carbon::parse($order->date_sales)->format('Y-m-d') }}</td>
                                    <td data-label="Amount">Rp {{ number_format($order->price_sales, 0, ',', '.') }}
                                    </td>
                                    <td data-label="Status">

                                        @if ($order->status_sales == 1)
                                            <span class="badge badge-success">Completed</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>


                                </tr>
                            @empty
                                <!-- If sales have nothing in them -->
                                <tr>
                                    <td colspan="5" class="text-center p-4">No orders found in the database.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="top-products">
            <h3><b>Top Selling Products</b></h3>

            @forelse($topProducts as $product)
                <div class="product">
                    <div class="info mb-1">
                        <span class="dot"></span>
                        <span>{{ $product->name_product }}</span>
                    </div>
                    <div class="bar-container">

                        <div class="bar" style="width: {{ $product->percentage }}%"></div>
                    </div>
                    <span class="sold">{{ $product->total_sold }} sold</span>
                </div>
            @empty

                <p>No sales data available to determine top products.</p>
            @endforelse
        </div>

        <!-- Transaction Modal -->
        <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="transactionModalLabel">Transaction Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Order ID:</strong> <span id="modal-order-id"></span></p>
                        <p><strong>Customer:</strong> <span id="modal-customer"></span></p>
                        <p><strong>Customer ID:</strong> <span id="modal-customerID"></span></p>
                        <p><strong>Phone:</strong> <span id="modal-phone"></span></p>
                        <p><strong>Email:</strong> <span id="modal-email"></span></p>
                        <p><strong>Location:</strong> <span id="modal-location"></span></p>
                        <p><strong>Date:</strong> <span id="modal-date"></span></p>
                        <p><strong>Amount:</strong> <span id="modal-amount"></span></p>
                        <p><strong>Status:</strong> <span id="modal-status"></span></p>
                    </div>

                    <div class="modal-footer">
                        {{-- This form has the confirmation pop-up built in --}}
                        <form id="complete-sale-form" action="#" method="POST"
                            onsubmit="return confirm('Are you sure you want to mark this sale as completed?');">
                            @csrf
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Mark as Completed</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll("#orders-table tbody tr");
            const modal = new bootstrap.Modal(document.getElementById('transactionModal'));
            const completeSaleForm = document.getElementById('complete-sale-form');
            const completeSaleButton = completeSaleForm ? completeSaleForm.querySelector('button[type="submit"]') :
                null;

            rows.forEach(row => {
                if (row.dataset.details) {
                    row.addEventListener("click", () => {
                        const data = JSON.parse(row.getAttribute("data-details"));

                        // Fill the modal with info (this part is the same)
                        document.getElementById("modal-order-id").innerText = data.id_sales || "-";
                        document.getElementById("modal-customer").innerText = data.customer_name ||
                            "-";
                        document.getElementById("modal-customerID").innerText = data.customer_id ||
                            "-";
                        document.getElementById("modal-phone").innerText = data.phone || "-";
                        document.getElementById("modal-email").innerText = data.email || "-";
                        document.getElementById("modal-date").innerText = data.date_sales ?
                            new Date(data.date_sales).toISOString().split('T')[0] : "-";
                        document.getElementById("modal-amount").innerText = data.price_sales ?
                            'Rp ' + new Intl.NumberFormat('id-ID').format(data.price_sales) : "-";
                        document.getElementById("modal-status").innerText = data.status_sales == 1 ?
                            'Completed' : 'Pending';

                        // This logic controls the button
                        if (completeSaleButton && data.status_sales == 0) {
                            let actionUrl = window.location.origin + '/sales/' + data.id_sales +
                                '/complete';

                            completeSaleForm.setAttribute('action', actionUrl);
                            completeSaleButton.style.display = 'inline-block';
                        } else if (completeSaleButton) {
                            completeSaleButton.style.display = 'none';
                        }
                        modal.show();
                    });
                }
            });
        });
    </script>


</body>

</html>
