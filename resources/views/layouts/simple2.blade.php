<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @if( isset($meta_title))
            {!! $meta_title !!} ::
        @endif
            {{env('APP_NAME')}}
    </title>

    <!-- Styles -->
    <link rel="shortcut icon" href="https://thecityschool.edu.pk/wp-content/uploads/2019/01/favicon-1.ico">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/font-awesome/css/font-awesome.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/datatables.net-bs/css/dataTables.bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/chosen/chosen.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/select2/dist/css/select2.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/select2-bootstrap-theme/dist/select2-bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}"/>
    <link href="{{ asset('assets/fancybox/dist/jquery.fancybox.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/colorbox/colorbox.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap-datetimepicker.min.css')}}"/>

{{--    <link rel="shortcut icon" sizes="114x114" href="{{ asset('favicon.ico') }}">--}}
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
    <script type="text/javascript" src="{{ asset("assets/jquery/dist/jquery.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("assets/bootstrap/dist/js/bootstrap.js") }}"></script>
    <script type="text/javascript" src="{{asset("js/moment.js")}}" ></script>
    <script type="text/javascript" src="{{asset("js/bootstrap-datetimepicker.min.js")}}" ></script>
    <script type="text/javascript" src="{{ asset("assets/chosen/chosen.jquery.js") }}"></script>
    <script type="text/javascript" src="{{ asset("assets/colorbox/jquery.colorbox-min.js") }}"></script>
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

    @yield('content')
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
<script type="text/javascript" src="{{ asset("assets/select2/dist/js/select2.full.js") }}"></script>

<script src="{{ asset('assets/fancybox/dist/jquery.fancybox.js') }}"></script>
<script type="text/javascript">
    function play_recording(skill, agent, call_id, caller_id, type)
    {
        //url = '/public/rec_wav/play_recording.php?skill='+skill+'&agent='+agent+'&call_id='+call_id+'&caller_id='+caller_id+'&type='+type;
        var url = '{{url("/")}}/case_recording/play?skill='+skill+'&agent='+agent+'&call_id='+call_id+'&caller_id='+caller_id+'&type='+type;
        global_openPopPup('Recording', url, '500', '210')
    }
    function play_recording_selected()
    {
        var playPath = $("#case_recording_play").val();
        if(playPath!=""){
            var url = playPath;
            global_openPopPup('Recording', url, '500', '210')
        }
    }

    function global_openPopPup(title, url, w, h){
            // Fixes dual-screen position Most browsers Firefox
            var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : window.screenX;
            var dualScreenTop = window.screenTop != undefined ? window.screenTop : window.screenY;

            var width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
            var height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;
            var systemZoom = width / window.screen.availWidth;
            var left = (width - w) / 2 / systemZoom + dualScreenLeft;
            var top = (height - h) / 2 / systemZoom + dualScreenTop;
            var newWindow = window.open(url, title, 'toolbar=no,scrollbars=yes, resizable=yes,, width=' + w / systemZoom + ', height=' + h / systemZoom + ', top=' + top + ', left=' + left);

            // Puts focus on the newWindow
            if (window.focus) newWindow.focus();
    }
</script>
</body>
</html>
