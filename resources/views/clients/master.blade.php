<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BigStore</title>
    <link rel="stylesheet" href="{{ asset('clients/libs/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clients/libs/css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .decoration-none {
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <div id="main">
        <!-- begin header -->
        @include('clients.layouts.header')
        <!-- end header -->
        <!-- Main menu -->
        @include('clients.layouts.menu')
        <!-- End Menu -->
        @yield('content')
        <!-- Begin footer -->
        @include('clients.layouts.footer')
        <!-- End footer -->
    </div>
    <!-- back to top -->
    <a href="#header">
        <img src="{{asset('clients/images/arr.png') }}" alt="" id="back-to-top">
    </a>
    <!-- end back to top -->
    <script src="{{ asset('clients/libs/js/jQuery.js') }}"></script>
    <script src="{{ asset('clients/libs/js/bootstrap.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <script src="{{ asset('clients/libs/js/bigstore.js') }}"></script>
</body>
</html>