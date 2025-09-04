<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="Privacy Policy A&S Furniture, Designer's Choice Privacy" />
    <meta name="description" content="Understand how Designer's Choice - A&S Furniture handles your personal data with our Privacy Policy." />
    <meta name="author" content="MK Tech" />
    <link rel="icon" href="{{asset('dlogo.png')}}">
    <title>Privacy Policy</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="hero_area">
        @include('home.header')
    

    <!-- Privacy Policy Section -->
    <section class="privacy_section layout_padding py-5">
        <div class="container">
            <div class="heading_container heading_center mb-5">
                <h2>Privacy <span>Policy</span></h2>
                <p class="text-muted">Your privacy matters. Here's how we handle your personal information.</p>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="privacy_content text-muted">
                        <h5 class="fw-bold">1. Information We Collect</h5>
                        <p>We collect information you provide directly to us, such as your name, phone number, and delivery address when you place an order or contact us.</p>

                        <h5 class="fw-bold mt-4">2. How We Use Your Information</h5>
                        <p>We use your data to process orders, respond to inquiries, and improve our services. We may also send you updates and offers if you opt-in.</p>

                        <h5 class="fw-bold mt-4">3. Sharing Your Data</h5>
                        <p>We do not sell your personal data. We only share your information with delivery partners or trusted vendors for order fulfillment and services.</p>

                        <h5 class="fw-bold mt-4">4. Data Security</h5>
                        <p>We implement security measures to protect your information. However, no system is 100% secure, so we cannot guarantee absolute security.</p>

                        <h5 class="fw-bold mt-4">5. Cookies</h5>
                        <p>We may use cookies to enhance your browsing experience. You can control cookie settings through your browser.</p>

                        <h5 class="fw-bold mt-4">6. Your Rights</h5>
                        <p>You may request access to your personal data or ask us to delete it. To do so, contact us using the information provided on our Contact page.</p>

                        <h5 class="fw-bold mt-4">7. Third-Party Links</h5>
                        <p>Our website may contain links to third-party websites. We are not responsible for their privacy practices.</p>

                        <h5 class="fw-bold mt-4">8. Policy Updates</h5>
                        <p>We may update this policy to reflect changes in our practices. Updated versions will be posted on this page.</p>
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
