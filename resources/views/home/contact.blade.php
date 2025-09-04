<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="MK Tech, Contact, Support, Karachi" />
    <meta name="description" content="Contact page for MK Tech – Find our phone number, email, and address." />
    <meta name="author" content="MK Tech" />
    <link rel="icon" href="{{asset('dlogo.png')}}">
    <title>Contact Us</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">

    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="hero_area">
        @include('home.header')
    

    <!-- Contact Details Section -->
    <section class="contact_section layout_padding py-5">
        <div class="container">
            <div class="heading_container heading_center mb-5">
                <h2>Contact <span>Information</span></h2>
                <p class="text-muted">Reach out to us for any inquiries or support. We’re here to help!</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm rounded-4 border-0 p-4">
                        <div class="mb-4 d-flex align-items-center">
                            <i class="bi bi-telephone-fill fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Phone</h6>
                                <p class="mb-0 text-muted">+92 328 0666333</p>
                            </div>
                        </div>

                        <div class="mb-4 d-flex align-items-center">
                            <i class="bi bi-envelope-fill fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Email</h6>
                                <p class="mb-0 text-muted">172saleem@gmail.com</p>
                            </div>
                        </div>

                        <div class="mb-4 d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Address</h6>
                                <p class="mb-0 text-muted">Plot # 638, sector G, street # 12, Mohammadi Furniture Market , Manzor Colony near Mukhtar Masjid., Karachi, Pakistan</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-fill fs-4 text-primary me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Working Hours</h6>
                                <p class="mb-0 text-muted">Monday – Saturday: 10:00 AM – 8:00 PM</p>
                            </div>
                        </div>
                    </div>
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
