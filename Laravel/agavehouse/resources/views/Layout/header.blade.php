<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agave House</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            font-family: 'sans-serif', Poppins;
        }

        /* Styling Header */
        .header {
            background-color: #1dbf73;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 80px;
            color: white;
            position: relative;
        }

        .header .logo {
            font-size: 1.2rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            flex-shrink: 0;
        }

        .header .logo a {
            color: white;
            text-decoration: none;
        }

        .header .nav {
            display: flex;
            justify-content: center;
            flex-grow: 1;
            gap: 15px;
        }

        .header .nav a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
        }

        .header .icons {
            display: flex;
            gap: 15px;
            flex-shrink: 0;
        }

        .header .icons a {
            color: white;
            font-size: 1.2rem;
        }

        .header .icons a:hover,
        .header .nav a:hover {
            color: #f1f1f1;
        }

        .hamburger {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .search-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.2); /* A lighter background for the blur */
            z-index: 1050;

            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);

            display: flex;
            justify-content: center;
            align-items: center;

            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .search-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .search-container {
            width: 90%;
            max-width: 600px; 
        }

        .search-container .form-control,
        .search-container .btn {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);

            border: 1px solid #dee2e6;

        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 3rem;
            color: #333;
            background: none;
            border: none;
            cursor: pointer;
            line-height: 1;
        }

        .menu {
            display: flex;
            gap: 20px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
        }

        @media screen and (max-width: 768px) {
            .header .nav {
                display: none;
            }

            .header .icons {
                display: none;
            }

            .hamburger {
                display: block;
            }
        }

        .dropdown {
            display: none;
            position: fixed;
            top: 0;
            right: -100%;
            width: 60%;
            height: 100vh;
            background-color: #fff;
            color: #333;
            box-shadow: -4px 0 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: right 0.3s ease;
        }

        .dropdown a {
            display: block;
            padding: 15px;
            text-decoration: none;
            color: #333;
            border-bottom: 1px solid #ddd;
        }

        .dropdown a:hover {
            background-color: #f1f1f1;
        }

        .dropdown.show {
            display: block;
            right: 0;
        }

        .header .icons form {
            display: inline;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo"><a href="/">Agave House</a></div>

        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>

        <nav class="nav">
            @auth
                <a href="/">Home</a>
                <a href="/products">Products</a>
                <a href="/wishlist">Wishlist</a>
                <a href="/order">Orders</a>

                @if (auth()->user()->hasRole('admin'))
                    <a href="/sales">Sales</a>
                @endif
            @endauth
        </nav>


        <div class="icons">
            @auth
                Halo, {{ Auth::user()->username }}
                <a href="#" id="open-search-button"><i class="fas fa-search"></i></a>
                <a href="/cart" class="position-relative" style="display: inline-block;">
                    <i class="fas fa-shopping-cart"></i>
                    @if (isset($cartCount) && $cartCount > 0)
                        <span
                            style="position: absolute; top: -8px; right: -10px; background-color: red; color: white; font-size: 10px; font-weight: bold; border-radius: 50%; padding: 2px 6px;">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: white; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            @endauth
            @guest
                <a href="#" id="open-search-button"><i class="fas fa-search"></i></a>
                <a href="/cart"><i class="fas fa-shopping-cart"></i></a>
                <a href="{{ route('login') }}">Sign In</a>
            @endguest

        </div>

        <div class="dropdown" id="dropdownMenu">
            @if (session('role') === 'admin')
                <a href="/">Home</a>
                <a href="/products">Products</a>
                <a href="#">Pesanan saya</a>
                <a href="/sales">Sales</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="background: none; border: none; padding: 15px; width: 100%; text-align: left;">
                        Logout
                    </button>
                </form>
            @elseif (session('role') === 'user')
                <a href="/">Home</a>
                <a href="/products">Products</a>
                <a href="/order">Pesanan saya</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="background: none; border: none; padding: 15px; width: 100%; text-align: left;">
                        Logout
                    </button>
                </form>
            @else
                <a href="/">Home</a>
                <a href="/products">Products</a>
                <a href="#" id="open-search-button">Search</a>
                <a href="{{ route('login') }}">Login</a>
            @endif
        </div>

    </header>

    <div id="search-overlay" class="search-overlay">
        <button id="close-search" class="close-btn">&times;</button>
        <div class="search-container">
            <form action="{{ route('products.search') }}" method="GET" class="d-flex">
                <input class="form-control form-control-lg me-2" type="search" name="search" placeholder="Search for products..." aria-label="Search" required>
                <button class="btn btn-success btn-lg" type="submit">Search</button>
            </form>
        </div>
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
</script>
<script>
    function toggleMenu() {
        const dropdown = document.getElementById('dropdownMenu');
        dropdown.classList.toggle('show');
    }

    // This new section handles all the logic for our new search overlay.
    document.addEventListener('DOMContentLoaded', function() {
        // --- Get all the necessary elements ---
        const openSearchButtons = document.querySelectorAll('#open-search-button');
        const searchOverlay = document.getElementById('search-overlay');
        const closeSearchButton = document.getElementById('close-search');
        const menu = document.getElementById('dropdownMenu');

        // --- Logic to OPEN the search overlay ---
        // We loop through the search buttons (for guest and logged-in users)
        openSearchButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Stop the link from doing anything
                searchOverlay.classList.add('active');
            });
        });

        // --- Logic to CLOSE the search overlay ---
        closeSearchButton.addEventListener('click', function() {
            searchOverlay.classList.remove('active');
        });

        // --- Logic to close menus when clicking outside ---
        window.addEventListener('click', function(event) {
            const isHamburger = event.target.closest('.hamburger');
            const isDropdown = event.target.closest('#dropdownMenu');

            // Close hamburger menu if clicking outside (this is your original logic, preserved)
            if (!isHamburger && !isDropdown) {
                menu.classList.remove('show');
            }
            
            // Close search overlay if clicking on the dark background
            if (event.target === searchOverlay) {
                searchOverlay.classList.remove('active');
            }
        });
    });
</script>

</html>
