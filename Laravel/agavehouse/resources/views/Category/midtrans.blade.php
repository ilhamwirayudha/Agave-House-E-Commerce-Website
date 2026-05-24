<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>
    {{-- This script includes your Midtrans Client Key --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}">
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            margin: 0;
        }

        .loading-container {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: #333;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Mempersiapkan Pembayaran...</h1>
        <p>Anda akan segera dialihkan ke halaman pembayaran Midtrans.</p>
    </div>

    <script>
        window.onload = function() {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    /* Pembayaran berhasil. Redirect to the processing URL. */
                    window.location.href = "{{ route('checkout.store') }}";
                },
                onPending: function(result) {
                    /* Pembayaran tertunda. Redirect to the orders page. */
                    alert("Pembayaran Anda sedang diproses. Anda akan diarahkan ke halaman pesanan.");
                    window.location.href = "{{ route('pesananSaya') }}";
                },
                onError: function(result) {
                    /* Pembayaran gagal. Redirect back to the orders page. */
                    alert("Pembayaran Gagal. Silakan coba lagi.");
                    window.location.href = "{{ route('pesananSaya') }}";
                },
                onClose: function() {
                    /* Pelanggan menutup pop-up. Redirect back. */
                    alert('Anda menutup jendela pembayaran sebelum selesai.');
                    window.location.href = "{{ route('pesananSaya') }}";
                }
            });
        };
    </script>
</body>

</html>
