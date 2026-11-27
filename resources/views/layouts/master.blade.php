<!doctype html>
<html lang="{{ config('app.locale') }}" class="no-focus">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

        <title>Yeya &amp; Memo - Nuestra Boda</title>

        <meta name="description" content="Los momentos de amor siempre debemos celebrarlos, este será nuestro primer mayor momento">
        <meta name="author" content="SysBytes">
        <meta name="robots" content="noindex, nofollow">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Icons -->
        <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}">
        <link rel="icon" sizes="192x192" type="image/png" href="{{ asset('img/favicon.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/favicon.png') }}">

        <!-- Fonts and Styles -->
        @yield('css_before')
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400,400i,600,700">
        {{-- <link rel="stylesheet" id="css-main" href="{{ mix('/css/styles.css') }}"> --}}

        <link rel="stylesheet" href="{{ asset('css/theme/bootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme/normalize.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme/owl.carousel.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('css/theme/main.css') }}" type="text/css">

        <script src="{{ asset('js/theme/jquery-1.12.4.min.js') }}"></script>
        <script src="{{ asset('js/theme/modernizr.custom.js') }}"></script>

        <link rel="stylesheet" href="{{ asset('css/app.css') }}" type="text/css">

        @yield('css_after')

        <!-- Scripts -->
        <script>window.Laravel = {!! json_encode(['csrfToken' => csrf_token(),]) !!};</script>
    </head>
    <body>
        @include('partials.loading')
        <div id="main-container">
            @include('partials.header')

            <div class="sections">
                @yield('content')
            </div>
        </div>

        <!-- Codebase Core JS -->
        {{-- 
        <script src="{{ mix('js/codebase.app.js') }}"></script>

        
        <script src="{{ mix('js/app.js') }}"></script> 
        --}}
        <script src="{{ mix('js/app.js') }}"></script> 
        <script src="{{ asset('js/theme/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/theme/jquery.stellar.min.js') }}"></script>
        <script src="{{ asset('js/theme/validator.js') }}"></script>
        <script src="{{ asset('js/theme/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('js/theme/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('js/theme/jquery.countdown.js') }}"></script>
        <script src="{{ asset('js/theme/jquery.malihu.PageScroll2id.min.js') }}"></script>
        <script src="{{ asset('js/theme/main.js') }}"></script>

        @yield('js_after')
    </body>
</html>
