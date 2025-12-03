<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>City School</title>
    <link rel="shortcut icon" href="https://thecityschool.edu.pk/wp-content/themes/the-city-school/images/favicon/favicon-16x16.png">
    <link rel="shortcut icon" sizes="114x114" href="{{ asset('favicon.ico') }}">
    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/font-awesome/css/font-awesome.min.css') }}"/>
{{--    <link rel="stylesheet" type="text/css" href="{{ asset('assets/datatables.net-bs/css/dataTables.bootstrap.min.css') }}"/>--}}
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/chosen/chosen.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}"/>
    <link href="{{ asset("assets/admin-lte/dist/css/AdminLTE.min.css")}}" rel="stylesheet" type="text/css" />
    {{--<link href="{{ asset('css/nestable.css') }}" type="text/css" rel="stylesheet">--}}
    {{--<link href="{{ asset('css/app.css') }}" type="text/css" rel="stylesheet">--}}
    @yield('header_scripts')
</head>
<body class="hold-transition login-page">
    <div id="app">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script type="text/javascript" src="{{ asset("assets/jquery/dist/jquery.min.js") }}"></script>

    <script type="text/javascript" src="{{ asset("assets/Sortable/Sortable.min.js") }}"></script>
    <script type="text/javascript" src="{{ asset("assets/bootstrap/dist/js/bootstrap.js") }}"></script>
    <script type="text/javascript" src="{{ asset("assets/chosen/chosen.jquery.js") }}"></script>
{{--    <script type="text/javascript" src="{{ asset("assets/datatables.net/js/jquery.dataTables.min.js") }}"></script>--}}
{{--    <script type="text/javascript" src="{{ asset("assets/datatables.net-bs/js/dataTables.bootstrap.min.js") }}"></script>--}}
    <script>
        $(document).ready(function () {
            $('.chosen').chosen();
        });
    </script>
    @yield('footer_scripts')
</body>
</html>
