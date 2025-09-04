<style>
    /* Navbar Styling */
    .header_section {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 2000;
        background: linear-gradient(90deg, #6e6d6d, #ffcc99);
        transition: all 0.4s ease-in-out;
        box-shadow: none;
        padding: 5px 0;
    }

    .header_section.scrolled {
        background: linear-gradient(90deg, #ffc198, #706c6c);
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        padding: 3px 0;
    }

    /* Navbar animation */
    .navbar {
        transform: translateY(-100%);
        opacity: 0;
        transition: transform 0.6s ease-out, opacity 0.6s ease-out;
        min-height: 45px;
    }

    .navbar.show {
        transform: translateY(0);
        opacity: 1;
    }

    /* Logo animation */
    .navbar-brand img {
        width: 100px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .header_section.scrolled .navbar-brand img {
        width: 80px;
    }

    /* Navbar link hover animations */
    .nav-item .nav-link {
        font-size: 13px;
        padding: 6px 10px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Main nav items hover effect */
    .navbar-nav:not(.ml-auto) .nav-link:not(.dropdown-toggle):hover {
        transform: translateY(-2px);
        color: #ff884d !important;
    }

    /* Cart/Orders specific hover */
    .ml-auto .nav-link:hover {
        background: rgba(255, 167, 38, 0.2) !important;
        transform: scale(1.05);
    }

    /* Active state animation */
    .nav-item.active .nav-link {
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 167, 38, 0.4);
        }

        70% {
            box-shadow: 0 0 0 6px rgba(255, 167, 38, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(255, 167, 38, 0);
        }
    }

    /* Badge hover effects */
    .badge {
        font-size: 11px;
        font-weight: bold;
        color: white;
        padding: 3px 6px;
        border-radius: 50%;
        min-width: 18px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .ml-auto .nav-link:hover .badge {
        transform: scale(1.2);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .cart-badge {
        background-color: #ff884d;
    }

    .order-badge {
        background-color: #111111;
    }

    /* Dropdown animations */
    .dropdown-menu {
        opacity: 0;
        transform: translateY(-10px);
        display: block;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .dropdown:hover .dropdown-menu {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    .dropdown-item {
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background-color: #ff884d;
        transform: translateX(5px);
    }

    /* Button animations */
    .btn-outline-orange {
        border: 1px solid #ff884d;
        color: #ff884d;
        transition: all 0.3s ease;
    }

    .btn-outline-orange:hover {
        background: #ff884d;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 136, 77, 0.3);
    }

    .btn-orange {
        background: #ff884d;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-orange:hover {
        background: #e6733f;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 136, 77, 0.3);
    }



    :root {
        --light-orange: #FFA726;
        /* Light orange (adjust shade as needed) */
    }

    .bg-light-orange {
        background-color: var(--light-orange) !important;
    }

    .nav-link {
        transition: all 0.2s ease;
        color: #333 !important;
        /* Dark text */
    }

    .nav-link:hover {
        background: rgba(255, 167, 38, 0.1) !important;
        /* Light orange hover */
    }

    .nav-link.active {
        background: rgba(255, 167, 38, 0.2) !important;
        /* Slightly darker active state */
        font-weight: 500;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.25em 0.6em;
    }
</style>

<header class="header_section">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light" style="background: transparent;">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('onlylogo.png') }}" alt="Logo" class="img-fluid">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>

                    <li class="nav-item {{ Request::is('products') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('products') }}">Products</a>
                    </li>

                    <li class="nav-item {{ Request::is('blog') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('blog-post') }}">Blog/Helpful Content</a>
                    </li>

                    <li class="nav-item {{ Request::is('privacy') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('privacy') }}">Privacy Policy</a>
                    </li>

                    <li class="nav-item {{ Request::is('about') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('about') }}">About Us</a>
                    </li>

                    <li class="nav-item {{ Request::is('terms') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('terms') }}">Terms & Conditions</a>
                    </li>

                    <li class="nav-item {{ Request::is('contact') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('contact') }}">Contact Us</a>
                    </li>

                </ul>

                <ul class="navbar-nav ml-auto">




                    <li class="nav-item {{ Request::is('show_cart') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center gap-1 py-2 px-3 rounded"
                            href="{{ url('show_cart') }}">
                            🛒 Cart
                            @if ($cartQuantity > 0)
                                <span class="badge bg-danger">{{ $cartQuantity }}</span>
                            @endif
                        </a>
                    </li>
                    
                    <li class="nav-item {{ Request::is('show_order') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center gap-1 py-2 px-3 rounded"
                            href="{{ url('show_order') }}">
                            📦 Orders
                            @if ($orderCount > 0)
                                <span class="badge bg-danger">{{ $orderCount }}</span>
                            @endif
                        </a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                                    <div class="dropdown-divider"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </div>
                            </li>
                        @else
                            <li class="nav-item d-flex align-items-center">
                                <a class="btn btn-outline-orange btn-sm mr-2" href="{{ route('login') }}">Login</a>
                                <a class="btn btn-orange btn-sm" href="{{ route('register') }}">Register</a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector(".navbar").classList.add("show");
    });

    window.addEventListener("scroll", function() {
        let header = document.querySelector(".header_section");
        if (window.scrollY > 50) {
            header.classList.add("scrolled");
        } else {
            header.classList.remove("scrolled");
        }
    });
</script>
