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
        <link rel="stylesheet" id="css-main" href="{{ mix('/css/styles.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}" type="text/css">

        @yield('css_after')

        <!-- Scripts -->
        <script>window.Laravel = {!! json_encode(['csrfToken' => csrf_token(),]) !!};</script>
    </head>
    <body>
        <div id="page-container" class="main-content-boxed">
            <main id="main-container">
                @yield('content')
            </div>
        </div>

        <!-- Codebase Core JS -->
        <script src="{{ mix('js/codebase.app.js') }}"></script>

        
        <script src="{{ mix('js/app.js') }}"></script> 
       
        @yield('js_after')
    </body>
</html>
