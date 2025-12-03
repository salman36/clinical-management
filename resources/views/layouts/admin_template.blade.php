<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{env('APP_NAME')}}</title>
{{-- <link rel="shortcut icon" sizes="114x114" href="{{ asset('favicon.ico') }}"> --}}

<!-- Styles -->
<link rel="shortcut icon" href="https://thecityschool.edu.pk/wp-content/themes/the-city-school/images/favicon/favicon-16x16.png">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/font-awesome/css/font-awesome.min.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('assets/datatables.net-bs/css/dataTables.bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/chosen/chosen.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/select2/dist/css/select2.min.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('assets/select2-bootstrap-theme/dist/select2-bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}"/>
    <link href="{{ asset('assets/fancybox/dist/jquery.fancybox.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap-datetimepicker.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap-multiselect.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('css/custom.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/ticket_custom.css') }}"/>
    <!-- Main Header -->
    <!-- Ionicons -->
    {{--    <link rel="shortcut icon" sizes="114x114" href="{{ asset('images/sih_fav.png') }}">--}}
    <link href="https://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css"/>
    <link href="https://fonts.googleapis.com/css?family=Lobster" rel="stylesheet">
    <!-- Theme style -->
    <link href="{{ asset("assets/admin-lte/dist/css/AdminLTE.min.css")}}" rel="stylesheet" type="text/css"/>
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
          page. However, you can choose any other skin. Make sure you
          apply the skin class to the body tag so the changes take effect.
    -->
    <link href="{{ asset("assets/admin-lte/dist/css/skins/skin-blue.min.css")}}" rel="stylesheet" type="text/css"/>

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/bootstrap-slider/slider.css') }}"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script type="text/javascript" src="{{ asset("assets/jquery/dist/jquery.min.js") }}"></script>
    <script type="text/javascript" src="{{ asset("assets/bootstrap/dist/js/bootstrap.js") }}"></script>
    <script type="text/javascript" src="{{asset("js/moment.js")}}"></script>
    <script type="text/javascript" src="{{asset("js/bootstrap-datetimepicker.min.js")}}"></script>
    <script type="text/javascript" src="{{asset("js/bootstrap-multiselect.js")}}"></script>


    

@yield('header_scripts')
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>

    <![endif]-->
</head>
<body class="skin-blue sidebar-mini @if(isset($hideSidebar)) sidebar-collapse @endif">
<div class="wrapper">

    <!-- Header -->
@include('layouts.header')

<!-- Sidebar -->
@include('layouts.sidebar')

<!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="row">
                <div class="col-md-6">
                    {{--<h1>--}}
                    {{--                        {!! $page_title ?? "Page Title" !!}--}}
                    {{--                        <small>{{ $page_description ?? null }}</small>--}}
                    {{--</h1>--}}
                    @if(isset($breadcrumbs))
                        <ol class="breadcrumb">
                            @foreach($breadcrumbs as $crumb)
                                <li>{{ $crumb }}</li>
                                {{--<li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>--}}
                                {{--<li class="active">Here</li>--}}
                            @endforeach
                        </ol>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="btn-toolbar">
                        @php
                            $controller_and_action_array = get_current_controller_and_action();
                            $action = $controller_and_action_array['controller'] . "@index";
                            url()->setRootControllerNamespace($controller_and_action_array['namespace'])
                        @endphp
                        @if(isset($hide_back_route_name))
                        @else
                            @if((isset($back_route_name) || action($action) != URL::current()) && stripos(URL::current(),"callcenter_recordings") < 1 )
                                <a href="
                                @if(isset($back_route_name))
                                {{ Route($back_route_name) }}
                                @else
                                {{ action($action) }}
                                @endif"
                                   class="btn btn-danger btn-sm pull-right"><i
                                            class="fa fa-chevron-left"></i> {{ isset($back_button_text) ? $back_button_text : "Back" }}
                                </a>
                            @endif
                        @endif
                        @php
                            // echo stripos(URL::current(),"callcenter_recordings");
                        @endphp
                        @yield('top_form_buttons')
                    </div>
                </div>
                <!-- You can dynamically generate breadcrumbs here -->
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            @yield('content_section')

            @if(isset($hide_default_section))
            @else
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title pull-left">{!! $page_title ?? "Page Title" !!}
                            <small>{{ $page_description ?? null }}</small></h3>
                        @if( isset($global_heading_bar_right_button) )
                            <?php echo $global_heading_bar_right_button; ?>
                        @endif

                    </div>
                    <div class="box-body">
                        <!-- Your Page Content Here -->
                        {{-- @include('shared.flash_message') --}}
                        @yield('content')
                    </div>
                </div>
            @endif
        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->

    <!-- Footer -->
    @include('layouts.footer')
    {{--@include('layouts.controller_sidebar')--}}

</div><!-- ./wrapper -->
<script src="{{ asset('assets/fancybox/dist/jquery.fancybox.js') }}"></script>
<script type="text/javascript" src="{{ asset("assets/bootstrap-slider/bootstrap-slider.js") }}"></script>
<script type="text/javascript" nonce="2726c7f26c">
    $(function () {
        try {
            $.fn.dataTable.ext.errMode = 'none';
        } catch (err) {
        }
    });

    var url = window.location;

    // for sidebar menu entirely but not cover treeview
    $('ul.sidebar-menu a').filter(function () {
        return this.href == url;
    }).parent().addClass('active');

    // for treeview
    $('ul.treeview-menu a').filter(function () {
        return this.href == url;
    }).closest('.treeview').addClass('active');

</script>
@yield('footer_scripts')
</body>
</html>