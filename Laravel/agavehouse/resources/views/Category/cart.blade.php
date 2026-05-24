@include('Layout.header')

<!DOCTYPE html>
<html lang="en">


<head>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}">
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        body {
            font-family: 'sans-serif', Poppins;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 960px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        h1 {
            text-align: center;
            color: #2f855a;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        input[type="number"],
        input[type="date"],
        input[type="time"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-grid div {
            flex: 1;
        }

        .summary {
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 8px;
        }

        .summary p {
            margin: 8px 0;
        }

        .btn-checkout {
            background-color: #38a169;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-checkout:hover {
            background-color: #2f855a;
        }

        .btn-remove {
            background: none;
            border: none;
            color: red;
            cursor: pointer;
        }

        .btn-remove:hover {
            text-decoration: underline;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #999;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            background: #fff url('data:image/svg+xml;base64,...') no-repeat right center;
            padding-right: 2rem;
        }
    </style>

</head>

<body>
    @if (session('success'))
        <div id="alertBox"
            style="
        text-align: center;
        text-align-last: center;
        background-color: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-left: 5px solid #28a745;
        border-radius: 5px;
        margin: 20px auto;
        max-width: 960px;
        opacity: 1;
        transition: opacity 1s ease;">
            {{ session('success') }}
        </div>
    @endif


    <div class="container">
        <h1>Shopping Cart</h1>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cartItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-remove">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Your cart is empty</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="form-grid">
            <div>
                <label for="delivery_date"><strong>Pickup Date</strong></label><br>
                <input type="date" name="delivery_date" id="delivery_date"
                    min="{{ date('Y-m-d', strtotime('+3 days')) }}">
            </div>
            <div>
                <label for="delivery_time"><strong>Pickup Time</strong></label><br>
                <select name="delivery_time" id="delivery_time" class="w-full border rounded px-3 py-2">
                    <option value="">-- Select Time --</option>
                    @for ($i = 10; $i <= 18; $i++)
                        <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}:00">
                            {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}:00
                        </option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="summary">
            <h2>Order Summary</h2>
            <p>Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
            <p>Shipping: Rp {{ number_format($shipping, 0, ',', '.') }}</p>
            <p>Tax (10%): Rp {{ number_format($tax, 0, ',', '.') }}</p>
            <p><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
            <form id="checkoutForm" action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="delivery_date" id="form_delivery_date">
                <input type="hidden" name="delivery_time" id="form_delivery_time">
                <button type="submit" class="btn-checkout">Check Out</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const form = document.getElementById('checkoutForm');
        const dateInput = document.getElementById('delivery_date');
        const timeInput = document.getElementById('delivery_time');
        const hiddenDate = document.getElementById('form_delivery_date');
        const hiddenTime = document.getElementById('form_delivery_time');

        form.addEventListener('submit', function(e) {
            if (!dateInput.value || !timeInput.value) {
                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Silakan pilih tanggal dan jam pickup terlebih dahulu.',
                    confirmButtonColor: '#38a169'
                });

                return;
            }

            hiddenDate.value = dateInput.value;
            hiddenTime.value = timeInput.value;
        });
    </script>
</body>

</html>

<script>
    setTimeout(() => {
        const alert = document.getElementById('alertBox');
        if (alert) {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 1000); // tunggu animasi selesai
        }
    }, 3000); // tunggu 3 detik sebelum fade out
</script>

@include('Layout.footer')
