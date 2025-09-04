<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Home</title>

    @include('home.css')
    <link rel="icon" href="{{ asset('dlogo.png') }}">

    <!-- ✅ Bootstrap 5.3.3 CSS (ensures modal & dismiss works) -->

</head>

<body>

    <div class="hero_area">
        @include('home.header')
        @include('home.slider')
    </div>

    @include('home.why')
    @include('home.products')

    {{-- 🗨️ Comment Section --}}
    <div id="comments-section" class="comment-section">
        <h1>Comments</h1>
        <form action="{{ url('add_comment') }}" method="POST" class="comment-form">
            @csrf
            <textarea placeholder="Write Comment Here" name="comment" id="comment-textarea"></textarea><br>
            <input type="submit" value="Comment" class="btn btn-primary">
        </form>
    </div>

    <div class="comments-display">
        <h1>All Comments</h1>
        @foreach ($comment as $comment)
            <div class="comment-item">
                <b>{{ $comment->name }}</b>
                <p>{{ $comment->Comment }}</p>
                <a href="javascript:void(0);" class="reply-link" onclick="reply(this)"
                    data-comment-id="{{ $comment->id }}">Reply</a>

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

    {{-- ✅ Success Modal --}}
    @if (session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 shadow">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="successModalLabel">🎉 Success</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="fs-5" style="color: #444;">Thank you for your order! We have received your purchase
                            details.</p>
                        <p class="fs-5" style="color: #444;">One of our representatives will contact you shortly to
                            confirm your order and provide further details.</p>
                    </div>
                    @if (session('success') && isset($buy))
                        <div class="modal fade" id="successModal" ...>
                            ...
                            <div class="modal-footer justify-content-center">
                                <a href="{{ url('receipt_pdf', $buy->id) }}" class="btn btn-sm btn-secondary">
                                    <i class="bi bi-printer"></i> Download Order Receipt
                                </a>
                            </div>
                        </div>
                        ...
                    @endif
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();
            });
        </script>
    @endif

    @include('home.footer')

    <div class="cpy_">
        <p class="mx-auto">© 2024 All Rights Reserved By MK-Tech<br>
            Developed by <a href="https://www.linkedin.com/in/musharaf-khalil-03911433b/" target="_blank">Musharaf
                Khalil - MK Tech</a>
        </p>
    </div>

    


    @include('home.script')

    {{-- 🛠️ Comment reply logic --}}
    <script type="text/javascript">
        $(document).ready(function() {
            if (window.location.hash === '#comments-section') {
                $('html, body').animate({
                    scrollTop: $('#comments-section').offset().top
                }, 1000);
            }
        });

        function reply(caller) {
            const commentId = $(caller).data('comment-id');
            $('.replyDiv').hide();

            if ($(caller).siblings('.replyDiv').length === 0) {
                const replyBox = `
                    <div class="replyDiv" style="display: block; padding-top: 10px;">
                        <form action="{{ url('add_reply') }}" method="POST">
                            @csrf
                            <input type="hidden" name="commentId" value="${commentId}">
                            <textarea style="height: 100px; width: 500px;" placeholder="Write Reply Here" name="reply"></textarea>
                            <br>
                            <button type="submit" class="btn btn-primary">Reply</button>
                            <a href="javascript:void(0);" onclick="reply_close(this)" class="btn btn-danger">Close</a>
                        </form>
                    </div>`;
                $(caller).after(replyBox);
            } else {
                $(caller).siblings('.replyDiv').show();
            }
        }

        function reply_close(caller) {
            $(caller).closest('.replyDiv').hide();
        }
    </script>
</body>

</html>
