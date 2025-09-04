<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- External CSS -->
    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">

    <!-- Additional Admin CSS -->
    @include('admin.css')

    <!-- Inline CSS -->
    <style>
        .div_center {
            text-align: center;
            padding-top: 40px;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="https://www.bootstrapdash.com/product/corona-free/"><i class="mdi mdi-home me-3 text-white"></i></a>
                        <button id="bannerClose" class="btn border-0 p-0">
                            <i class="mdi mdi-close text-white me-0"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.sidebar')

        <div class="container-fluid page-body-wrapper">
            @include('admin.navebar')

            <div class="container py-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="mb-4">📝 Create New Blog Post</h2>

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
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ url('blogstore') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Title --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Blog Title</label>
                                <input style="color: white" type="text" name="title" id="title"
                                    class="form-control" required value="{{ old('title') }}">
                            </div>

                            {{-- Slug --}}
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug (optional)</label>
                                <input style="color: white" type="text" name="slug" id="slug"
                                    class="form-control" value="{{ old('slug') }}">
                                <small class="text-muted">e.g. "modern-wooden-bed-design"</small>
                            </div>

                            {{-- Image --}}
                            <div class="mb-3">
                                <label for="image" class="form-label">Feature Image</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            </div>

                            {{-- Content --}}
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea style="color: white" name="content" id="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
                            </div>

                            {{-- Submit --}}
                            <button type="submit" class="btn btn-primary">Publish Blog</button>
                            <a href="{{ url('/redirect') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>

            @include('admin.script')

            <!-- jQuery (Must come before Summernote JS) -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <!-- Summernote JS -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>

            <!-- Initialize Summernote -->
            <script>
                $(document).ready(function () {
                    $('#content').summernote({
                        height: 300,
                        placeholder: 'Write your blog content here...',
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline']],
                            ['fontsize', ['fontsize']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['insert', ['link', 'picture', 'video']],
                            ['view', ['fullscreen', 'codeview']]
                        ]
                    });
                });
            </script>
        </div>
    </div>
</body>

</html>
