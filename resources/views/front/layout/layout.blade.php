<!doctype html>
<html lang="en">
<head>
    <title>Voyage - Free Bootstrap Template</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('front_template/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/loaders.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/font-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/nivo-lightbox.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/nivo_themes/default/default.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/hover-min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front_template/css/contact-input-style.css') }}" />
</head>
<body>
    @include('front.layout.loader')

    @include('front.layout.header')

    @yield('content')

    @include('front.layout.footer')

    <script src="{{ asset('front_template/js/jquery.js') }}"></script>
    <script src="{{ asset('front_template/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front_template/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front_template/js/jquery.backstretch.min.js') }}"></script>
    <script src="{{ asset('front_template/js/isotope.js') }}"></script>
    <script src="{{ asset('front_template/js/imagesloaded.min.js') }}"></script>
    <script src="{{ asset('front_template/js/nivo-lightbox.min.js') }}"></script>
    <script src="{{ asset('front_template/js/jquery.parallax.js') }}"></script>
    <script src="{{ asset('front_template/js/smoothscroll.js') }}"></script>
    <script src="{{ asset('front_template/js/wow.min.js') }}"></script>
    <script src="{{ asset('front_template/js/core.js') }}"></script>

    <script>
    $(document).ready(function() {
        $('#banner').backstretch([
            "{{ asset('front_template/images/home-bg-slideshow1.jpg') }}",
            "{{ asset('front_template/images/home-bg-slideshow2.jpg') }}",
            "{{ asset('front_template/images/home-bg-slideshow3.jpg') }}"
        ], {
            duration: 3000,
            fade: 750
        });
    });
    </script>

</body>
</html>
