<!DOCTYPE html>
<html>

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>All Products</title>
    @include('home.css')

    
</head>

<body>
    <div class="hero_area">
        <!-- header section starts -->
        @include('home.header')
        <!-- end header section -->

        <!-- product section -->
        @include('home.product_view')
        <!-- end product section -->
    </div>

    {{-- Comment and reply system start here --}}
    <div id="comments-section" class="comment-section">
        <h1>Comments</h1>
        <form action="{{ url('add_comment') }}" method="POST" class="comment-form">
            @csrf
            <textarea placeholder="Comment Something Here" name="comment" id="comment-textarea"></textarea><br>
            <input type="submit" value="Comment" class="btn btn-primary">
        </form>
    </div>

    <div class="comments-display">
        <h1>All Comments</h1>

        @foreach ($comment as $comment)
            <div class="comment-item">
                <b>{{ $comment->name }}</b>
                <p>{{ $comment->Comment }}</p>
                <a href="javascript:void(0);" class="reply-link" onclick="reply(this)" data-comment-id="{{ $comment->id }}">Reply</a>

                @foreach ($reply as $rep)
                    @if ($rep->comment_id == $comment->id)
                        <div class="reply-item">
                            <b>{{ $rep->name }}</b>
                            <p>{{ $rep->reply }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>

    {{-- Comment and reply system End here --}}

    <!-- footer start -->
    @include('home.footer')
    <!-- footer end -->
    <div class="cpy_">
        <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
            Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf Khalil - MK Tech</a>
        </p>
    </div>

    @include('home.script')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Check if there's a comment action, then scroll to the comment section
            if (window.location.hash === '#comments-section') {
                $('html, body').animate({
                    scrollTop: $('#comments-section').offset().top
                }, 1000);
            }
        });

        function reply(caller) {
            const commentId = $(caller).data('comment-id');

            // Hide all other reply boxes
            $('.replyDiv').hide();

            // Check if a reply box already exists for this specific comment
            if ($(caller).siblings('.replyDiv').length === 0) {
                // Create a new reply box dynamically
                const replyBox = `
                    <div class="replyDiv" style="display: block; padding-top: 10px;">
                        <form action="{{ url('add_reply') }}" method="POST">
                            @csrf
                            <input type="hidden" name="commentId" value="${commentId}">
                            <textarea style="height: 100px; width: 500px;" placeholder="Write Something Here" name="reply"></textarea>
                            <br>
                            <button type="submit" class="btn btn-primary">Reply</button>
                            <a href="javascript:void(0);" onclick="reply_close(this)" class="btn btn-danger">Close</a>
                        </form>
                    </div>`;
                // Append the reply box after the "Reply" link
                $(caller).after(replyBox);
            } else {
                // If reply box already exists, show it
                $(caller).siblings('.replyDiv').show();
            }
        }

        // Close the reply box when the "Close" button is clicked
        function reply_close(caller) {
            $(caller).closest('.replyDiv').hide();
        }
    </script>

</body>

</html>

