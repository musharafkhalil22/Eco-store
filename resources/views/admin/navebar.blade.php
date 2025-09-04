<nav class="navbar p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
        <a class="navbar-brand brand-logo-mini" href="index.html"><img src="assets/images/logo-mini.svg"
                alt="logo" /></a>
    </div>
    <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
        
        
        <ul class="navbar-nav navbar-nav-right">
            @auth
                <li class="nav-item dropdown">
                    <!-- Admin Name Display -->
                    <a class="nav-link dropdown-toggle" id="userDropdown" href="#" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="mdi mdi-account-circle"></i>
                        <!-- Display admin name dynamically -->
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="mdi mdi-account"></i> Profile
                        </a>
                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-item">
                            @csrf
                            <button type="submit" class="btn btn-link p-0"
                                style="color: white; text-decoration: none; background-color: transparent;">
                                <i class="mdi mdi-logout"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            @else
                <!-- For guests -->
                <li class="nav-item">
                    <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger" href="{{ route('register') }}">Register</a>
                </li>
            @endauth
        </ul>
    </div>
</nav>
