<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="{{ url('redirect') }}">
            <img src="admin/assets/images/logo.svg" alt="logo" />
        </a>
        <a class="sidebar-brand brand-logo-mini" href="index.html">
            <img src="admin/assets/images/logo-mini.svg" alt="logo" />
        </a>
    </div>
    <ul class="nav">
        <li class="nav-item profile">
            <div class="profile-desc">
                <div class="profile-pic">
                    <div class="count-indicator">
                        <img class="img-xs rounded-circle" src="{{ asset('/logopicture.jpg') }}" alt="">
                        <span class="count bg-success"></span>
                    </div>
                    <div class="profile-name">
                        <h5 class="mb-0 font-weight-normal">{{ Auth::user()->name }}</h5>
                        <span>Gold Member</span>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('/redirect') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-speedometer"></i>
                </span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>


        <!-- Blog Menu -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-bs-toggle="collapse" href="#blog-menu" aria-expanded="false"
                aria-controls="blog-menu">
                <span class="menu-icon">
                    <i class="mdi mdi-note-text"></i>
                </span>
                <span class="menu-title">Blogs</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="blog-menu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/blogcreate') }}">Add Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/show_blog') }}">Show Blogs</a>
                    </li>
                </ul>
            </div>
        </li>


        <!-- Products Menu -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-bs-toggle="collapse" href="#products-menu" aria-expanded="false"
                aria-controls="products-menu">
                <span class="menu-icon">
                    <i class="mdi mdi-laptop"></i>
                </span>
                <span class="menu-title">Products</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="products-menu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/view_product') }}">Add Products</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/show_product') }}">Show Product</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('view_catagory') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-playlist-play"></i>
                </span>
                <span class="menu-title">Category</span>
            </a>
        </li>

        <!-- Orders Menu -->
        <li class="nav-item menu-items">
            <a class="nav-link" data-bs-toggle="collapse" href="#orders-menu" aria-expanded="false"
                aria-controls="orders-menu">
                <span class="menu-icon">
                    <i class="mdi mdi-shopping"></i> <!-- Changed icon for orders -->
                </span>
                <span class="menu-title">Orders</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="orders-menu">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/order') }}">User Order</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ url('/guestOrder') }}">Guest Order</a></li>
                </ul>
            </div>
        </li>
    </ul>
</nav>
