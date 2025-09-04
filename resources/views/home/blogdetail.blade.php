<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="{{ $blog->title }}" />
    <meta name="description" content="{{ Str::limit(strip_tags($blog->content), 150) }}" />
    <meta name="author" content="MK Tech" />
    <link rel="icon" href="{{asset('dlogo.png')}}">
    <title>{{ $blog->title }} | MK Tech Blog</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">
</head>

<body>

    @include('home.header')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                {{-- Blog Title --}}
                <h1 class="mb-3">{{ $blog->title }}</h1>

                {{-- Blog Date --}}
                <p class="text-muted mb-4">Published on {{ $blog->created_at->format('F d, Y') }}</p>

                {{-- Blog Image --}}
                @if ($blog->image)
                    <img src="{{ asset('blog/' . $blog->image) }}" alt="{{ $blog->title }}"
                        class="img-fluid rounded mb-4">
                @endif

                {{-- Blog Content --}}
                <div class="blog-content">
                    {!! $blog->content !!}
                </div>

                {{-- Back Link --}}
                <div class="mt-4">
                    <a href="{{ url('/blog-post') }}" class="btn btn-outline-secondary">← Back to Blog</a>
                </div>

            </div>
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
