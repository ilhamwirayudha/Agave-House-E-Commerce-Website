<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'sans-serif', Poppins;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero {
            background: linear-gradient(to right, #38a169, #48bb78);
            color: white;
            border-radius: 12px;
            padding: 40px 30px;
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .hero-content {
            max-width: 60%;
        }

        .hero h1,
        .hero p {
            transition: all 0.5s ease;
        }

        .fade-slide {
            opacity: 0;
            transform: translateX(-30px);
        }

        .hero h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .hero p {
            margin-bottom: 20px;
        }

        .hero a {
            background-color: white;
            color: #2f855a;
            padding: 10px 20px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
        }

        .hero-icon {
            text-align: center;
            margin-top: 20px;
        }

        .hero-icon .circle {
            width: 100px;
            height: 100px;
            background-color: #c6f6d5;
            border-radius: 50%;
            margin: 0 auto;
            object-fit: fill;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            margin: 40px 0 20px;
        }

        .products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product-card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            flex: 1 1 calc(33.333% - 20px);
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }

        .product-card-top {
            background-color: #d1fae5;
            padding: 0px;
            text-align: center;
            position: relative;
            height: 250px;
        }

        .product-card-top img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            object-position: center;
        }

        .product-card-bottom {
            background-color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card-bottom h3 {
            font-size: 15px;
            font-weight: 700;
            color: #000;
            margin-bottom: 6px;
        }

        .product-card-bottom p {
            font-size: 13px;
            color: #4a5568;
            margin-bottom: 12px;
        }

        .product-card-bottom .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }

        .product-card-bottom .price {
            font-size: 14px;
            font-weight: 700;
            color: #2f855a;
        }

        .product-card-bottom .cart-btn {
            padding: 6px 14px;
            font-size: 13px;
            background-color: #2f855a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .product-card-bottom .cart-btn:hover {
            background-color: #276749;
        }

        @media (max-width: 900px) {
            .hero {
                flex-direction: column;
                align-items: flex-start;
            }

            .circle {
                display: none;
            }

            .hero-content {
                max-width: 100%;
            }

            .products {
                flex-direction: column;
            }

            .product-card {
                flex: 1 1 100%;
            }
        }

        .welcome-slide {
            background-color: #38a169;
            color: white;
            padding: 15px;
            margin: 0 auto 20px auto;
            width: 100%;
            text-align: center;
            font-weight: bold;
            opacity: 0;
            transform: translateY(-20px);
            animation: slideDownShow 0.5s ease-out forwards;
        }

        @keyframes slideDownShow {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUpHide {
            0% {
                opacity: 1;
                transform: translateY(0);
            }

            100% {
                opacity: 0;
                transform: translateY(-20px);
            }
        }
    </style>
</head>

<body>
    @include('Layout.header')

    @if (session('success'))
        <div id="welcomeMessage" class="welcome-slide text-center slide-message">
            {{ session('success') }}
        </div>
    @endif


    <div class="container">

        <!-- Hero Section -->
        <div class="hero">
            <div class="hero-content">
                <h1 id="hero-title">Agave Convallium</h1>
                <p id="hero-subtitle">A beautiful agave with a compact rosette.</p>
                <a href="/products">Shop Now</a>
            </div>
            <div class="hero-icon">
                <div><img class="circle" src="{{ asset('build/assets/newLogo.png') }}" alt="Agave Light" /></div>
            </div>
        </div>

        <!-- Featured Plants -->
        <h2 class="section-title">Featured Plants</h2>
        <div class="products">
            @foreach ($products as $product)
                <div class="product-card">
                    <div class="product-card-top">
                        <img src="{{ asset('Photos/' . $product->image_product) }}" alt="Agave Light" />
                    </div>
                    <div class="product-card-bottom">
                        <h3>{{ $product->name_product }}</h3>
                        <p>{{ $product->description_product_cart }}</p>
                        <div class="card-footer">
                            <span class="price">Rp {{ number_format($product->price_product, 0, ',', '.') }}</span>
                            <a href="/productdetail/{{ $product->id_product }}"
                                class="cart-btn text-decoration-none">Learn More</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- New Collection -->
        <h2 class="section-title">New Collection</h2>
        <div class="products">
            @foreach ($products as $product)
                <div class="product-card">
                    <div class="product-card-top">
                        <img src="{{ asset('Photos/' . $product->image_product) }}" alt="Agave Light" />
                    </div>
                    <div class="product-card-bottom">
                        <h3>{{ $product->name_product }}</h3>
                        <p>{{ $product->description_product_cart }}</p>
                        <div class="card-footer">
                            <span class="price">Rp {{ number_format($product->price_product, 0, ',', '.') }}</span>
                            <a href="/productdetail/{{ $product->id_product }}"
                                class="cart-btn text-decoration-none">Learn More</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    @include('Layout.footer')

    <script>
        const heroTitles = [
            "Agave for Every Home",
            "Agave Convallium",
            "Agave Durangensis",
            "Agave Rostrata"
        ];

        const heroSubtitles = [
            "From minimalism to jungle vibes, find your perfect plant.",
            "A beautiful agave with a compact rosette.",
            "A large, bold agave from northern Mexico.",
            "A slender agave with an elegant, rosette shape."
        ];

        let currentIndex = 0;
        const titleEl = document.getElementById("hero-title");
        const subtitleEl = document.getElementById("hero-subtitle");

        function updateHero() {
            // Tambahkan efek keluar
            titleEl.classList.add("fade-slide");
            subtitleEl.classList.add("fade-slide");

            setTimeout(() => {
                currentIndex = (currentIndex + 1) % heroTitles.length;
                titleEl.textContent = heroTitles[currentIndex];
                subtitleEl.textContent = heroSubtitles[currentIndex];

                // Efek masuk
                titleEl.classList.remove("fade-slide");
                subtitleEl.classList.remove("fade-slide");
            }, 800); // waktu fade-out
        }

        setInterval(updateHero, 5000); // update tiap 5 detik
    </script>

    <script>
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

    <script>
        setTimeout(() => {
            const msg = document.getElementById('welcomeMessage');
            if (msg) {
                msg.style.animation = 'slideUpHide 0.5s ease-in forwards';
                setTimeout(() => msg.remove(), 500); // hilangkan dari DOM setelah animasi
            }
        }, 3000); // tunggu 3 detik
    </script>

</body>

</html>
