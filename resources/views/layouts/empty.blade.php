<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CCMS</title>
    <link rel="shortcut icon" sizes="114x114" href="{{ asset('favicon.ico') }}">
    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/font-awesome/css/font-awesome.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/datatables.net-bs/css/dataTables.bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/chosen/chosen.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/select2/dist/css/select2.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/select2-bootstrap-theme/dist/select2-bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}"/>
    <link href="{{ asset('assets/fancybox/dist/jquery.fancybox.css') }}" rel="stylesheet">

<!-- Main Header -->
    <!-- Ionicons -->
    <link href="https://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="{{ asset("assets/admin-lte/dist/css/AdminLTE.min.css")}}" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
          page. However, you can choose any other skin. Make sure you
          apply the skin class to the body tag so the changes take effect.
    -->
    <link href="{{ asset("assets/admin-lte/dist/css/skins/skin-blue.min.css")}}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

@yield('header_scripts')
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
</head>
<body class="">
<div class="wrapper">

    <!-- Header -->


<!-- Sidebar -->


<!-- Content Wrapper. Contains page content -->
    <div >
        <!-- Content Header (Page header) -->


        <!-- Main content -->
        <section class="content">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">{!! $page_title ?? "" !!}<small>{{ $page_description ?? null }}</small> </h3>
                </div>
                <div class="box-body">
            <!-- Your Page Content Here -->
                @include('shared.flash_message')
                @yield('content')
                </div>
            </div>
        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->

    <!-- Footer -->

</div><!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 2.1.3 -->
{{--<script src="{{ asset ("assets/jquery/dist/jquery.min.js") }}"></script>--}}
<!-- Bootstrap 3.3.2 JS -->
{{--<script src="{{ asset ("assets/admin-lte/bootstrap/js/bootstrap.min.js") }}" type="text/javascript"></script>--}}
<!-- AdminLTE App -->
{{--<script src="{{ asset ("assets/admin-lte/dist/js/app.min.js") }}" type="text/javascript"></script>--}}

<!-- Optionally, you can add Slimscroll and FastClick plugins.
      Both of these plugins are recommended to enhance the
      user experience -->

@yield('footer_scripts')
<script src="{{ asset('assets/fancybox/dist/jquery.fancybox.js') }}"></script>
</body>
</html>
