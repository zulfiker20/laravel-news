<!DOCTYPE html>

<html lang="en-US">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Easy News | Online New Portal </title>

    <link rel="shortcut icon" href="assets/images/favicon.gif" type="image/x-icon">


    <meta name="keywords" content="online newspaper, bangla news, news, bangla, newsportal">
    <meta name="description" content="Popular News Paper of Bangladesh">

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


        <div class="menu_section sticky" id="myHeader">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="mobileLogo">
                            <a href=" " title="NewsFlash">
                                <img src="assets/images/footer_logo.gif" alt="Logo" title="Logo">
                            </a>
                        </div>
                        <div class="stellarnav dark desktop"><a href="https://newssitedesign.com/newsflash/#"
                                class="menu-toggle full"><span
                                    class="bars"><span></span><span></span><span></span></span> </a>
                            <ul id="menu-main-menu" class="menu">
                                <li id="menu-item-89"
                                    class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-home menu-item-89">
                                    <a href="https://newssitedesign.com/newsflash" aria-current="page"> <i
                                            class="fa-solid fa-house-user"></i> Home</a>
                                </li>
                                <li id="menu-item-277"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-277">
                                    <a href=" ">International</a>
                                </li>
                                <li id="menu-item-291"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-has-children menu-item-291 has-sub">
                                    <a href=" ">Sports</a>
                                    <ul class="sub-menu">
                                        <li id="menu-item-294"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-294">
                                            <a href=" ">Sub Sports</a>
                                        </li>
                                        <li id="menu-item-292"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-292">
                                            <a href=" ">Sub Sports</a>
                                        </li>
                                        <li id="menu-item-293"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-293">
                                            <a href=" ">Sub Sports</a>
                                        </li>
                                        <li id="menu-item-295"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-295">
                                            <a href=" ">Sub Sports</a>
                                        </li>

                                    </ul>
                                    <a class="dd-toggle" href=" "><span class="icon-plus"></span></a>
                                </li>
                                <li id="menu-item-270"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-270">
                                    <a href=" ">Opinion</a>
                                </li>
                                <li id="menu-item-287"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-287">
                                    <a href=" ">Business</a>
                                </li>
                                <li id="menu-item-267"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-267">
                                    <a href=" ">Youth</a>
                                </li>
                                <li id="menu-item-274"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-274">
                                    <a href=" ">Entertainment</a>
                                </li>
                                <li id="menu-item-284"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-284">
                                    <a href=" ">Lifestyle</a>
                                </li>
                                <li id="menu-item-278"
                                    class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-278">
                                    <a href=" ">EDUCATION </a>
                                </li>

                                <li id="menu-item-301"
                                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-301 has-sub">
                                    <a href=" ">SCI-TECH</a>
                                    <ul class="sub-menu">
                                        <li id="menu-item-269"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-269">
                                            <a href=" ">SCI-TECH</a>
                                        </li>
                                        <li id="menu-item-273"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-273">
                                            <a href=" ">SCI-TECH</a>
                                        </li>
                                        <li id="menu-item-275"
                                            class="menu-item menu-item-type-taxonomy menu-item-object-category menu-item-275">
                                            <a href=" ">SCI-TECH</a>
                                        </li>



                                    </ul>
                                    <a class="dd-toggle" href=" "><span class="icon-plus"></span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="top-scroll-section5">
            <div class="container">
                <div class="alert" role="alert">
                    <div class="scroll-section5">
                        <div class="row">
                            <div class="col-md-12 top_scroll2">
                                <div class="scroll5-left">
                                    <div id="scroll5-left">
                                        <span> Breaking News :: </span>
                                    </div>
                                </div>
                                <div class="scroll5-right">
                                    <marquee direction="left" scrollamount="5px" onmouseover="this.stop()"
                                        onmouseout="this.start()">
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                        <a href=" ">
                                            <img src="assets/images/favicon.gif" alt="Logo" title="Logo"
                                                width="30px" height="auto">
                                            Pakistan bring back Hayden for T20 </a>
                                    </marquee>
                                </div>
                                <div class="scroolbar5">
                                    <button data-bs-dismiss="alert" aria-label="Close"><span
                                            aria-hidden="true">×</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
