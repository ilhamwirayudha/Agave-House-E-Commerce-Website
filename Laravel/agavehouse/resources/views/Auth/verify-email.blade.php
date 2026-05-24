<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        * {
            font-family: 'sans-serif', arial;
        }

        /* Mengatur tampilan latar belakang dengan gradasi */
        body {
            height: 100vh;
            background: linear-gradient(to right, #38a169, #48bb78);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: row;
            /* Default diatur horizontal */
        }

        .agave-house {
            font-size: 4rem;
            font-weight: bold;
            color: white;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.6);
            padding-left: 20px;
            margin-left: 10%;
            flex: 1;
        }

        /* Membuat tampilan kotak login di sisi kanan */
        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 500px;
            display: flex;
            flex-direction: column;
            margin-right: 10%;
            justify-content: center;
            align-items: center;
        }

        /* Menata input dan tombol */
        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 20px;
        }

        .form-control {
            width: 400px;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 25px;
            border: 1px solid #ddd;
        }

        .invalid-feedback {
            width: 400px;
            padding: 10px;
            margin-bottom: 5px;
            margin-left: 7%;
            margin-top: -20px;
            font-size: 0.7rem;
            color: red;
        }

        .is-invalid {
            border-color: red;
            /* Mengubah border menjadi merah */
        }

        .btn-login {
            background-color: #32CD32;
            border: none;
            color: white;
            border-radius: 25px;
            width: 100px;
            padding: 10px;
            cursor: pointer;
            text-align: center;
            margin-top: 20px;
            margin-left: 37%;
            margin-bottom: 20px;
        }

        .btn-login:hover {
            background-color: #28a745;
        }

        .Add-on {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-top: 10px;

        }

        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            transition: opacity 0.5s ease-in-out;

            /* Pastikan alert muncul di atas konten lainnya */
        }




        /* Media Query untuk tampilan mobile */
        @media screen and (max-width: 768px) {
            body {
                flex-direction: column;
                /* Mengubah layout ke vertikal pada mobile */
            }

            .agave-house {
                font-size: 70px;
                /* Menurunkan ukuran font pada perangkat mobile */
                margin-left: 27%;
                margin-bottom: 10%;
                margin-top: 10%;
                /* Memberikan sedikit jarak antara teks dan form */
            }

            .login-container {
                width: 90%;
                margin-left: 0;
                margin-right: 0;
                margin-bottom: 30%;
            }

            .btn-login {
                width: 40%;
                /* Membuat tombol lebih lebar pada perangkat mobile */
                margin-left: 30%;
            }
        }
    </style>
</head>

<body>

    <div class="agave-house">Agave House</div>

    <div class="login-container">
        <h2>Cek Email anda untuk melakukan verifikasi</h2>
        <br>
        <form action="/email/verification-notification" method="POST">
            @csrf
            <button type="submit">Kirim Ulang</button>
        </form>
    </div>

</body>

<script>
    // Menghilangkan alert setelah 5 detik
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {

            alert.classList.add('fade');
            // Mengurangi opacity untuk memberi efek hilang perlahan
            alert.style.opacity = 0;
            setTimeout(function() {
                alert.remove(); // Menghapus alert setelah fade selesai
            }, 500); // Durasi fade (500ms)
        }
    }, 5000); // Mengatur delay 5 detik sebelum mulai menghilangkan alert
</script>

</html>
