<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog</title>

    @include('admin.css')
</head>

<body>
    <div class="container-scroller">

        @include('admin.sidebar')
        @include('admin.navebar')

        <div class="container py-4">
            <div class="row justify-content-center">

                <div class="col-lg-8">
                    
                    <h2 class="mb-4">✏️ Edit Blog Post</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> Please fix the following issues:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session()->get('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ url('blog/update/' . $blog->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Blog Title</label>
                            <input style ="color: white;" type="text" name="title" id="title" class="form-control"
                                value="{{ old('title', $blog->title) }}" required>
                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input style ="color: white;" type="text" name="slug" id="slug" class="form-control"
                                value="{{ old('slug', $blog->slug) }}">
                        </div>

                        {{-- Current Image --}}
                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            @if ($blog->image)
                                <img src="{{ asset('blog/' . $blog->image) }}" width="200" class="mb-2">
                            @else
                                <p>No image uploaded</p>
                            @endif
                        </div>

                        {{-- Upload New Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Replace Image (optional)</label>
                            <input style ="color: white;" type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea style ="color: white;" name="content" id="content" class="form-control" rows="10" required>{{ old('content', $blog->content) }}</textarea>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="btn btn-success">Update Blog</button>
                        <a href="{{ url('/redirect') }}" class="btn btn-secondary">Cancel</a>
                    </form>

                </div>
            </div>
        </div>

        @include('admin.script')
    </div>
</body>

</html>
