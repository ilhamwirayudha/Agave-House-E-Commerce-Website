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

        body {
            height: 100vh;
            background: linear-gradient(to right, #38a169, #48bb78);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: row;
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

        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            margin-top: 10px;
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

        @media screen and (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .agave-house {
                font-size: 70px;
                margin-left: 27%;
                margin-bottom: 10%;
                margin-top: 10%;
            }

            .login-container {
                width: 90%;
                margin-left: 0;
                margin-right: 0;
                margin-bottom: 30%;
            }

            .btn-login {
                width: 40%;
                margin-left: 30%;
            }
        }
    </style>
</head>

<body>

    <div class="agave-house">Agave House</div>

    <div class="login-container">

        {{-- ✅ Notifikasi logout (abu-abu) --}}
        @if (session('success'))
            <div id="alertBox" class="alert w-100 text-center"
                style="
        background-color: #e2e3e5;
        color: #41464b;
        border: 1px solid #d3d6d8;
        margin-bottom: 15px;
    ">
                {{ session('success') }}
            </div>
        @endif

        {{-- ❌ Notifikasi error (tetap merah) --}}
        @if (session('error'))
            <div id="alertBox" class="alert alert-danger w-100 text-center" style="margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <h2>Masuk ke Agave House</h2>
        <form action="{{ route('login.auth') }}" method="POST">
            @csrf
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                placeholder="Email" required id="email" autofocus value="{{ old('email') }}">
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <input type="password" name="password" class="form-control" placeholder="Password" required id="password">
            <button type="submit" class="btn-login">Login</button>
        </form>
        <div class="Add-on">
            <a href="/register" class="Daftar" style="text-decoration: none; color: #38a169;">Baru di sini?
                <b>Daftar</b></a>
            <a href="/lupa_password" class="Lupa Password" style="text-decoration: none; color: #38a169;">Lupa
                Password</a>
        </div>
    </div>

    <script>
        // Fade out alert after 3 seconds
        setTimeout(function() {
            let alert = document.getElementById('alertBox');
            if (alert) {
                alert.style.transition = 'opacity 1s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 1000);
            }
        }, 3000);
    </script>

</body>

</html>
