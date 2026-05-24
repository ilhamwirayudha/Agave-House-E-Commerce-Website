<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        /* ... CSS kustom kamu ... */
        * {
            font-family: 'Arial', sans-serif;
            /* Diubah ke Arial sebagai contoh, atau gunakan Poppins jika sudah di-link */
        }

        body {
            min-height: 100vh;
            background: linear-gradient(to right, #38a169, #48bb78);
            margin: 0;
            display: flex;
            /* Hapus justify-content dan align-items jika alert di atas body mengganggu */
            /* justify-content: center; */
            /* align-items: center; */
            flex-direction: column;
            /* Ubah ke column agar alert bisa di atas */
            padding-top: 20px;
            /* Beri ruang untuk alert di atas */
        }

        .alert-top-right-container {
            position: fixed;
            /* Tetap di posisi yang sama meskipun di-scroll */
            top: 20px;
            /* Jarak 20px dari atas viewport */
            right: 20px;
            /* Jarak 20px dari kiri viewport */
            z-index: 1050;
            /* Pastikan tampil di atas elemen lain */
            min-width: 300px;
            /* Lebar minimal alert agar tidak terlalu kecil */
            max-width: 350px;
            /* Lebar maksimal alert */
        }

        .alert-top-right-container .alert {
            margin-bottom: 10px;
            /* Memberi jarak jika kedua jenis alert muncul bersamaan */
        }

        .main-content-wrapper {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            width: 100%;
            flex-grow: 1;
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
            width: 450px;
            display: flex;
            flex-direction: column;
            margin-right: 10%;
            justify-content: center;
            align-items: center;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            /* Kurangi sedikit untuk ruang error */
            margin-top: 20px;
        }

        .form-control {
            width: 90%;
            padding: 10px;
            margin-bottom: 5px;
            /* Kurangi agar pesan error pas di bawahnya */
            border-radius: 25px;
            border: 1px solid #ddd;
            margin-left: 6%;
            box-sizing: border-box;
            /* Tambahkan ini */
        }

        /* Styling untuk input yang invalid dari Bootstrap */
        .form-control.is-invalid {
            border-color: #dc3545 !important;
            /* Warna border error Bootstrap */
            /* background-image, background-repeat, background-position, background-size
               untuk ikon error bisa ditambahkan jika diinginkan, lihat contoh sebelumnya */
        }

        .invalid-feedback {
            display: none;
            width: 80%;
            margin-left: 7%;
            margin-top: 0px;
            margin-bottom: 10px;
            font-size: 0.7rem;
            color: #dc3545;
            text-align: left;
        }

        /* Tampilkan jika ada kelas is-invalid pada sibling sebelumnya (input) */
        .form-control.is-invalid+.invalid-feedback {
            display: block;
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
            margin-top: 15px;
            /* Kurangi sedikit margin atas */
            margin-left: 37%;
            margin-bottom: 20px;
        }

        .btn-login:hover {
            background-color: #28a745;
        }

        .Add-on {
            display: flex;
            justify-content: flex-end;
            width: 100%;
            margin-top: 10px;
        }

        /* Media Query untuk tampilan mobile */
        @media screen and (max-width: 768px) {
            body {
                flex-direction: column;
                height: auto;
                /* Biarkan tinggi body menyesuaikan konten */
                justify-content: flex-start;
                /* Mulai dari atas */
            }

            .main-content-wrapper {
                /* Wrapper agar agave-house dan login-container tetap bisa diatur */
                flex-direction: column;
                align-items: center;
            }

            .agave-house {
                font-size: 2.5rem;
                /* Diperkecil agar lebih pas */
                margin: 20px auto;
                /* Hapus margin-left, tengahkan */
                padding-left: 0;
                text-align: center;
                width: 90%;
            }

            .login-container {
                width: 90%;
                margin: 0 auto 20px auto;
                /* Hapus margin-right, tengahkan */
            }

            .form-control,
            .invalid-feedback {
                width: 90%;
                /* Input dan error lebih lebar */
                margin-left: 5%;
            }

            .btn-login {
                width: 50%;
                /* Tombol lebih lebar */
                margin-left: 25%;
                /* Tengahkan */
            }
        }
    </style>
</head>

<body>

    {{-- Menampilkan custom error 'RegisError' jika ada --}}
    <div class="alert-top-right-container">
        {{-- Alert RegisError akan di sini --}}
        @if (session()->has('RegisError') || session()->has('Error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('RegisError') ?: session('Error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Alert Validasi Umum akan di sini --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Oops! Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>


    <div class="main-content-wrapper"> {{-- Wrapper baru --}}
        <div class="agave-house">Agave House</div>

        <div class="login-container">
            <h2>Buat Akun Baru</h2> {{-- Judul diubah agar sesuai konteks registrasi --}}
            <form action="{{ route('CreateUser') }}" method="POST" style="width: 100%;">
                @csrf
                <div style="margin-bottom: 15px;"> {{-- Wrapper untuk input + error --}}
                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                        name="username" placeholder="Username" value="{{ old('username') }}" required>
                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" placeholder="Email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="text" class="form-control @error('phone_user') is-invalid @enderror" id="phone-user"
                        name="phone_user" placeholder="Nomer Telepon (maks. 15 digit)" value="{{ old('phone_user') }}"
                        required>
                    @error('phone_user')
                        <div class="invalid-feedback">
                            {{ $message }} {{-- Akan menampilkan "The phone user field must not be greater than 15 characters." --}}
                        </div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" placeholder="Password (min. 8 karakter)" required>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }} {{-- Akan menampilkan "The password field must be at least 8 characters." atau "The password field confirmation does not match." --}}
                        </div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        {{-- Jika ada error di password (misal karena konfirmasi), tandai juga field ini --}} id="password_confirmation" name="password_confirmation"
                        placeholder="Konfirmasi Password" required>
                    {{-- Pesan error untuk password_confirmation biasanya sudah tercakup oleh @error('password') dari aturan 'confirmed' --}}
                </div>

                <button type="submit" class="btn-login">Register</button>
            </form>
            <div class="Add-on">
                <a href="{{ route('login') }}" style="text-decoration: none; color: #38a169;">Sudah punya akun? <b>Log
                        In</b></a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script>
        // Menghilangkan semua alert setelah beberapa detik
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert.classList.contains('show')) { // Hanya jika alert masih tampil
                    new bootstrap.Alert(alert).close(); // Gunakan API Bootstrap untuk menutup dengan benar
                }
            });
        }, 7000); // Mengatur delay 7 detik

        // Script toggle password kamu sebelumnya (pastikan ada elemen dengan id="togglePassword" di HTML jika ingin digunakan)
        // const togglePassword = document.getElementById('togglePassword');
        // const passwordInput = document.getElementById('password');
        // if (togglePassword && passwordInput) {
        //     togglePassword.addEventListener('click', function() {
        //         if (passwordInput.type === 'password') {
        //             passwordInput.type = 'text';
        //         } else {
        //             passwordInput.type = 'password';
        //         }
        //     });
        // }
    </script>
</body>

</html>
