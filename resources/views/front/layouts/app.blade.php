<!DOCTYPE html>
@php
    $seo = App\Models\SeoSetting::find(1);
@endphp
<html lang="en-US">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Easy News | Online New Portal </title>

    <meta name="title" content="{{ $seo->meta_title }}">
    <meta name="author" content="{{ $seo->meta_author }}">

    <link rel="shortcut icon" href="assets/images/favicon.gif" type="image/x-icon">

    <meta name="keywords" content="{{ $seo->meta_keyword }}">
    <meta name="description" content="{{ $seo->meta_description }}">

    <link rel="stylesheet" href="{{ asset('front/assets/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/headstyle.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">




    <style>
        img.wp-smiley,
        img.emoji {
            display: inline !important;
            border: none !important;
            box-shadow: none !important;
            height: 1em !important;
            width: 1em !important;
            margin: 0 0.07em !important;
            vertical-align: -0.1em !important;
            background: none !important;
            padding: 0 !important;
        }
    </style>
    <link rel="stylesheet" id="wp-block-library-css" href="{{ asset('front/assets/css/style.min.css') }}"
        media="all">
    <link rel="stylesheet" id="contact-form-7-css" href="{{ asset('front/assets/css/styles.css') }}" media="all">
    <link rel="stylesheet" id="newsflash-style-css" href="{{ asset('front/assets/css/style.css') }}" media="all">
    <link rel="stylesheet" id="common-themesbazar-css" href="{{ asset('front/assets/css/common-themesbazar.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-lineawesome-css" href="{{ asset('front/assets/css/line-awesome.min.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-stellarnav-css" href="{{ asset('front/assets/css/stellarnav.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-jquery-css" href="{{ asset('front/assets/css/jquery-ui.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-magnific-css" href="{{ asset('front/assets/css/magnific-popup.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-carousel-css" href="{{ asset('front/assets/css/owl.carousel.min.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-responsive-css" href="{{ asset('front/assets/css/responsive.css') }}"
        media="all">
    <link rel="stylesheet" id="newsflash-bootstrap-css" href="{{ asset('front/assets/css/bootstrap.min.css') }}"
        media="all">


    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/font-awesome-line-awesome/css/all.min.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <script charset="utf-8" src="assets/js/horizon_timeline.08c300ab95020b1109a05214ccb84dea.js"></script>
</head>

<body class="home blog" oncontextmenu="return true" data-new-gr-c-s-check-loaded="14.1078.0" data-gr-ext-installed="">

    <div class="main_website">



        {{-- header --}}
        @include('front.layouts.partials.header')





        <div class="main-section" style="overflow: hidden;">

            {{-- content --}}
            @yield('content')
        </div>

        {{-- footer --}}
        @include('front.layouts.partials.footer')

    </div>
    <script src="{{ asset('front/assets/regenerator-runtime.min.js') }}"></script>
    <script src="{{ asset('front/assets/wp-polyfill.min.js') }}"></script>

    <script src="{{ asset('front/assets/js/index.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/stellarnav.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('front/assets/js/lazyload.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/main.js') }}"></script>

    <script src="https://kit.fontawesome.com/97ff43f8ef.js" crossorigin="anonymous"></script>

</body>

</html>
