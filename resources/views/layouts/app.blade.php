<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1C2540">
    <link rel="shortcut icon" href="{{asset('img/favicon.png')}}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- <title>Unomax</title> -->
    <title>{{ $meta_content['title'] }}</title>
    <meta name="description" content="{{ $meta_content['description'] }}" />

    <!-- Styles -->
    <!-- Bootstrap -->
    <link type="text/css" href="{{asset('css/loader.css')}}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet" type="text/css">
    <link type="text/css" href="{{asset('css/animate.min.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/font-awesome.min.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/owl.carousel.min.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/bootstrap-select.min.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/lity.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/slick.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/aos.css')}}" rel="stylesheet">
    <link type="text/css" href="{{asset('css/jquery.mCustomScrollbar.min.css')}}" rel="stylesheet">
    <link type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet">
    <link type="text/css" rel='stylesheet' href="{{asset('css/swiper.min.css')}}">
    <link type="text/css" rel="stylesheet" href="{{asset('css/unomax-style.css')}}">
    <link type="text/css" rel="stylesheet" href="{{asset('css/responsive.css')}}">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-194955001-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-194955001-1');

    </script>
    <style>
        .video-wrapper {
            position: relative;
            width: 100vw;
            height: 100vh;
        }

        video {
            object-fit: cover;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }

        .loading-container {
            width: 100%;
        }

        .loader img {
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        /*
        .xzoom-source {
        left: auto !important;
        right: 0 !important;
        z-index: 99999;
        }
*/

        .xzoom-preview {
            z-index: 99999 !important;
        }

        /*
        .zoom {
        background-image: url("https://burst.shopifycdn.com/photos/forest-wildflowers_925x@2x.progressive.jpg");
        background-repeat: no-repeat;
        width: 1024px;
        overflow: hidden;
        cursor: zoom-in;
        margin: auto;
        filter: none !important;
        }
*/
        

    </style>
</head>

<body>
    <section id="section-loading" style="/* display: none; */">
        <div class="loading-container">
            @if (Route::getCurrentRoute()->uri() == '/')
            <div class="loader">
                <img src="{{asset('img/loader/Unomax-web-once.gif')}}" class="img-responsive hidden-xs">
                <img src="{{asset('img/loader/unomax-mobile-once.gif')}}" class="img-responsive visible-xs">
            </div>

            @endif
            @if (Route::getCurrentRoute()->uri() != '/')

            <div class="loading-wrapper">
                <span class="loader-1"> </span>
            </div>

            @endif



        </div>
    </section>

    @include('layouts.header')


    @yield('content')



    @include('layouts.footer')
    @yield('scripts')
</body>

</html>
