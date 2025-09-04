<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="full">
                    <div class="logo_footer">
                        <a class="navbar-brand" href="{{ url('/') }}">
                            <img width="250" src="{{ asset('logopicture.jpg') }}" alt="#" />
                        </a>

                    </div>
                    <div class="information_f">
                        <p><strong>ADDRESS:</strong> Plot # 638, sector G, street # 12, Mohammadi Furniture Market ,
                            Manzor Colony near Mukhtar Masjid., Karachi, Pakistan</p>
                        <p><strong>TELEPHONE:</strong>
                            +92 328 0666333</p>
                        <p><strong>EMAIL:</strong> dchoice033@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="widget_menu">
                                    
                                    <ul>
                                       <h3 style="padding-top: 50px">Menu</h3>
                                        <li>
                                            <a href="{{ url('/') }}">Home</a>
                                        </li>

                                        <!-- Products -->
                                        <li>
                                            <a href="{{ url('products') }}">Products</a>
                                        </li>

                                        <!-- Contact -->


                                        <!-- Cart -->
                                        <li>
                                            <a href="{{ url('show_cart') }}">Cart</a>
                                        </li>

                                        <!-- Order -->
                                        <li>
                                            <a href="{{ url('show_order') }}">Order</a>
                                        </li>

                                    </ul>
                                </div>
                                
                            </div>
                            <div class="col-md-6">
                                <div class="">
                                    <h3 style="padding-top: 50px">Account</h3>
                                    <ul>

                                        @if (Route::has('login'))
                                            @auth
                                                <!-- Profile and Logout -->
                                                <li class="nav-item dropdown">
                                                    <a class="nav-link dropdown-toggle" href="#"
                                                        data-toggle="dropdown" role="button" aria-haspopup="true"
                                                        aria-expanded="false">{{ Auth::user()->name }}</a>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item"
                                                            href="{{ route('profile.edit') }}">Profile</a>
                                                        <form method="POST" action="{{ route('logout') }}">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item">Logout</button>
                                                        </form>
                                                    </div>
                                                </li>
                                            @else
                                                <!-- Login and Register -->
                                                <li class="nav-item">
                                                    <a id="logincs"
                                                        href="{{ route('login') }}">Login</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{ route('register') }}">Register</a>
                                                </li>
                                            @endauth
                                        @endif
                                        <li><a href="{{ url('products') }}">Shopping</a></li>

                                    </ul>

                                    <h3 style="padding-top: 50px">Facebook Page</h3>
                                    <ul>

                                        <li><a href="https://www.facebook.com/AandSF">Designer's Choice</a></li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
</footer>
