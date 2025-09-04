<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.css')
    <style>
        .table td.text-wrap {
            word-wrap: break-word;
            white-space: normal;
            max-width: 300px;
        }

        .table img {
            border-radius: 6px;
            object-fit: cover;
        }

        .card-custom {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }

        .btn {
            min-width: 80px;
        }

        h4.page-title {
            font-weight: 600;
            color: #343a40;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        @include('admin.sidebar')

        <div class="container-fluid page-body-wrapper">
            @include('admin.navebar')

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row justify-content-center">
                        <div class="col-lg-11 grid-margin stretch-card">
                            <div class="card card-custom">
                                <h4 class="page-title">Blog List</h4>

                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Slug</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($blogs as $blog)
                                            <tr>
                                                <td>{{ $blog->id }}</td>
                                                <td>
                                                    @if($blog->image)
                                                        <img src="{{ asset('blog/' . $blog->image) }}" width="80" height="60" alt="Image">
                                                    @else
                                                        <span class="text-muted">No Image</span>
                                                    @endif
                                                </td>
                                                <td class="text-wrap">{{ $blog->title }}</td>
                                                <td class="text-wrap">{{ $blog->slug }}</td>
                                                <td>
                                                    <a href="{{ url('update_blog/' . $blog->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                    <a href="{{ url('delete_blog/' . $blog->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this blog?')">Delete</a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No blog posts found.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div> <!-- content-wrapper -->
            </div> <!-- main-panel -->

        </div> <!-- page-body-wrapper -->
    </div> <!-- container-scroller -->

    @include('admin.script')
</body>

</html>
