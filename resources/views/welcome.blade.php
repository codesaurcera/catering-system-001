<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta
            content="catering services, ordering system, html dashboard, laravel dashboard, jQuery, catering web site, ordering web site, bootstrap 5, css 3, npm, sass, lighbox,  "
            name="keywords"
        />
        <meta
            content="A Complete Catering Services And Ordering System"
            name="description"
        />
        <meta
            content="Jobet Guarte"
            name="author"
        />
        <title> Catering Services | {{ ucfirst($_page) }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="_token" content="{{ csrf_token() }}"/>
        @vite(['resources/css/sb.css', 'resources/js/dash.js', 'resources/css/app.css', 'resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body id="page-top">
        @yield('content')
        @yield('modals')
        <div id="preloader"></div>
        <a href="#" class="back-to-top d-flex align-items-center justify-content-center text-decoration-none"><i class="fa-solid fa-arrow-up"></i></a>
        <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
        @yield('script')
    </body>
</html>
