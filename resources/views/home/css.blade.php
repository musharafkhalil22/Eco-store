

   

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">




    <link rel="shortcut icon" href="{{asset('home/images/favicon.png')}}" type="">
    
    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="{{asset('home/css/bootstrap.css')}}" />
    <!-- font awesome style -->
    <link href="{{asset('css/font-awesome.min.css')}}" rel="stylesheet" />
    <!-- Custom styles for this template -->
    <link href="{{asset('home/css/style.css')}}" rel="stylesheet" />
    <!-- responsive style -->
    <link href="{{asset('home/css/responsive.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('home/images') }}">
    

    <style>
        body {
    padding-top: 130px; /* Adjust this value based on the final height of your header */
}
        .box {
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.box:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.img-box img {
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

    </style>



<!-- Include Bootstrap CSS & JS (Ensure no conflicting versions) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

{{-- userpage css --}}





{{-- cart --}}

<style>
    .product-image-wrapper {
        position: relative;
        overflow: hidden;
        border: 2px solid #ddd;
        padding: 10px;
        border-radius: 10px;
        background: #f9f9f9;
        cursor: zoom-in;
    }

    .product-image {
        width: 100%;
        transition: transform 0.4s ease-in-out;
    }

    .product-image-wrapper:hover .product-image {
        transform: scale(1.5);
        cursor: zoom-out;
    }

    .table img {
        border-radius: 8px;
    }

    .card {
        border: 1px solid #ddd;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card h4 {
        margin-bottom: 15px;
    }

    .btn-block {
        padding: 10px 20px;
        font-size: 16px;
    }
</style>


{{--       comment css        --}}

<style>
    /* Comments Section Styling */
.comment-section {
    margin: 50px auto;
    max-width: 800px;
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.comment-section h1 {
    font-size: 24px;
    color: #333;
    margin-bottom: 20px;
    text-align: center;
}

.comment-form textarea {
    width: 100%;
    height: 100px;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 5px;
    resize: none;
    outline: none;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
}

.comment-form textarea:focus {
    border-color: #007bff;
}

.comment-form input[type="submit"] {
    background: #007bff;
    color: white;
    font-size: 16px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.comment-form input[type="submit"]:hover {
    background: #0056b3;
}

/* Comments Display Styling */
.comments-display {
    margin: 30px auto;
    max-width: 800px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.comments-display h1 {
    font-size: 22px;
    color: #444;
    margin-bottom: 15px;
    text-align: center;
    border-bottom: 2px solid #ddd;
    padding-bottom: 10px;
}

.comment-item {
    padding: 15px 10px;
    border-bottom: 1px solid #eee;
    margin-bottom: 10px;
}

.comment-item:last-child {
    border-bottom: none;
}

.comment-item b {
    font-size: 18px;
    color: #007bff;
}

.comment-item p {
    font-size: 16px;
    color: #333;
    margin: 5px 0;
}

.reply-link {
    font-size: 14px;
    color: #007bff;
    text-decoration: underline;
    cursor: pointer;
}

.reply-link:hover {
    color: #0056b3;
}

/* Reply Section Styling */
.reply-item {
    margin-left: 20px;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 5px;
    border: 1px solid #ddd;
    margin-top: 10px;
}

.reply-item b {
    font-size: 16px;
    color: #007bff;
}

.reply-item p {
    font-size: 15px;
    color: #444;
}

/* Reply Box Styling */
.replyDiv {
    margin-top: 15px;
    padding: 10px;
    background: #f8f8f8;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.replyDiv textarea {
    width: 100%;
    height: 80px;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    resize: none;
    outline: none;
}

.replyDiv textarea:focus {
    border-color: #007bff;
}

.replyDiv button {
    background: #007bff;
    color: white;
    font-size: 14px;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-right: 10px;
    transition: background 0.3s ease;
}

.replyDiv button:hover {
    background: #0056b3;
}

.replyDiv .btn-danger {
    background: #dc3545;
    color: white;
}

.replyDiv .btn-danger:hover {
    background: #a71d2a;
}

/*    Cart CSS     */

.cart-link {
    position: relative;
    display: inline-block;
    color: #333;
    font-weight: bold;
    text-decoration: none;
    padding: 5px 10px;
    transition: color 0.3s ease;
}

.cart-link:hover {
    color: #007bff; /* Highlight color on hover */
}

.cart-icon {
    font-size: 18px; /* Adjust icon size */
    margin-right: 5px; /* Spacing between icon and text */
}

.cart-count {
    position: absolute;
    top: 0;
    right: -10px;
    background: #47ff6f; /* Badge color */
    color: #fff; /* Text color */
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    padding: 2px 6px;
    min-width: 20px;
    text-align: center;
    line-height: 1.5;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Slight shadow for better visibility */
}
 /*  order icon */

 .nav-link {
    display: flex;
    align-items: center;
    font-size: 16px;
    color: #333;
    position: relative;
}

.cart-icon, .order-icon {
    font-size: 18px;
    margin-right: 8px;
}

.cart-count, .order-count {
    background-color: #ffffff;
    color: #fa0606;
    font-size: 14px;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 50%;
    margin-left: 5px;
    position: absolute;
    top: -5px;
    right: -10px;
}



</style>