<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="icon" href="{{asset('dlogo.png')}}">
    <title>Blog/Helpful Content</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">

    <!-- ✅ Bootstrap 5.3.3 CSS (ensures modal & dismiss works) -->

</head>

<body>

    <div class="hero_area">
        @include('home.header')


        <div class="container py-5">
            <h1 class="text-center mb-4">🪑 Furniture Blog</h1>
        
            @foreach($blogs as $blog)
                <div class="card mb-4 shadow-sm border-0 rounded-4">
                    @if($blog->image)
                        <img src="{{ asset('blog/' . $blog->image) }}" class="card-img-top rounded-top-4" alt="{{ $blog->title }}">
                    @endif
        
                    <div class="card-body">
                        <h3 class="card-title">{{ $blog->title }}</h3>
                        <p class="card-text text-muted small">Posted on {{ $blog->created_at->format('M d, Y') }}</p>
                        <p class="card-text">{{ Str::limit(strip_tags($blog->content), 150) }}</p>
                        <a href="{{ url('blogdetail/' . $blog->slug) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                    </div>
                </div>
            @endforeach
        
           
        </div>
        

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
