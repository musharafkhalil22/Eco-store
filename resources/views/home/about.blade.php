<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="About A&S Furniture, Designer's Choice, Karachi Furniture" />
    <meta name="description" content="Learn more about Designer's Choice - A&S Furniture, your trusted source for premium furniture in Karachi." />
    <meta name="author" content="MK Tech" />
    <link rel="icon" href="{{asset('dlogo.png')}}">
    <title>About Us</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="hero_area">
        @include('home.header')
    

    <!-- About Us Section -->
    <section class="about_section layout_padding py-5">
        <div class="container">
            <div class="heading_container heading_center mb-5">
                <h2>About <span>Us</span></h2>
                <p class="text-muted">Learn more about Designer's Choice – where elegance meets comfort.</p>
            </div>

            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <img src="{{ asset('logopicture.jpg') }}" alt="Our Showroom" class="img-fluid rounded-4 shadow-sm" />
                </div>
                <div class="col-md-6">
                    <h4 class="fw-bold">Who We Are</h4>
                    <p class="text-muted">
                        Designer’s Choice, also known as A&S Furniture, is a leading furniture brand based in Karachi, Pakistan. We specialize in high-quality, luxurious sofa sets, beds, and tables at factory-direct prices. With a deep passion for craftsmanship and design, we provide custom furniture solutions that elevate your living spaces.
                    </p>

                    <h4 class="fw-bold mt-4">Our Mission</h4>
                    <p class="text-muted">
                        Our mission is to offer elegant, comfortable, and durable furniture that brings life to your home or office — all at affordable prices. We believe great design should be accessible to everyone.
                    </p>

                    <h4 class="fw-bold mt-4">Why Choose Us?</h4>
                    <ul class="text-muted list-unstyled">
                        <li><i class="bi bi-check-circle text-primary me-2"></i>Custom handcrafted designs</li>
                        <li><i class="bi bi-check-circle text-primary me-2"></i>Premium quality materials</li>
                        <li><i class="bi bi-check-circle text-primary me-2"></i>Affordable factory rates</li>
                        <li><i class="bi bi-check-circle text-primary me-2"></i>Fast delivery across Karachi</li>
                        <li><i class="bi bi-check-circle text-primary me-2"></i>Up to 10 years warranty</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>
    @include('home.footer')

    <div class="cpy_">
        <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
            Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf
                Khalil - MK Tech</a>
        </p>
    </div>

    @include('home.script')

</body>

</html>
