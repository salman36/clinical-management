<!-- Scripts -->


<script type="text/javascript" src="{{ asset("assets/chosen/chosen.jquery.js") }}"></script>
<script type="text/javascript" src="{{ asset("assets/select2/dist/js/select2.full.js") }}"></script>
<script type="text/javascript" src="{{ asset("assets/datatables.net/js/jquery.dataTables.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("assets/datatables.net-bs/js/dataTables.bootstrap.min.js") }}"></script>
<script type="text/javascript" src="{{asset('js/datatbl_js_files/dataTables.buttons.min.js')}}"></script>
<script type="text/javascript" src="{{ asset("assets/datatables.net/js/buttons.colVis.min.js") }}"></script>
<script type="text/javascript" src="{{ asset("assets/datatables.net/js/buttons.bootstrap.min.js") }}"></script>
<script src="{{ asset('assets/admin-lte/dist/js/adminlte.js') }}"></script>
{{-- <script src="{{ asset('assets/admin-lte/dist/js/demo.js') }}"></script> --}}

<script type="text/javascript" src="{{asset('js/datatbl_js_files/buttons.flash.min.js')}}"></script>
<script type="text/javascript" src="{{asset('js/datatbl_js_files/jszip.min.js')}}"></script>
{{-- <script type="text/javascript" src="{{asset('js/datatbl_js_files/pdfmake.min.js')}}"></script> --}}
<script type="text/javascript" src="{{asset('js/datatbl_js_files/vfs_fonts.js')}}"></script>
<script type="text/javascript" src="{{asset('js/datatbl_js_files/buttons.html5.min.js')}}"></script>
<script type="text/javascript" src="{{asset('js/datatbl_js_files/buttons.print.min.js')}}"></script>
<script src="{{url('/')}}/js/custom_js_file/custom.js"></script>
<script nonce="2726c7f26c">
    $(document).ready(function () {
        dismiss_alerts();
//
        $(document).scroll(function () {
            if ($(document).scrollTop() > 200) {
                $('a.back-to-top').fadeIn('slow');
            } else {
                $('a.back-to-top').fadeOut('slow');
            }
        });
//
        $('a.back-to-top').on('click', function () {
            $('body,html').animate({
                scrollTop: 0                       // Scroll to top of body
            }, 500);
        });

        $('.notif-row a.notif-text').click(function (e) {
            e.stopPropagation();
        });

        // get_notifications_by_ajax();

        // setInterval(function(){

        //     get_notifications_by_ajax();

        // }, 30 * 1000);

    });

    function get_notifications_by_ajax() {
        $.ajax({
            url: "{{url('notifications/get_notifications/ajax')}}",
            type: 'GET',
            dataType: 'json',
            success: function (result) {
                $('#notifications_section').html(result.html);
                $('#sos_notifications_section').html(result.html_sos);

                $('#notif-count-recent').html(result.recent_notifs_count);
                $('#notif-count-total').html(result.total_notifs_count);

                $('#sos-notif-count-recent').html(result.recent_notifs_count_sos);
                $('#sos-notif-count-total').html(result.total_notifs_count_sos);

                if (result.is_add_info_case) {
                    $("#play_notif_add_info_sound").trigger("play");
                }
            },
            error: function (error) {
                console.log(error);
            }
        });

    }

    function iformat(icon) {
        var originalOption = icon.element;
        return $('<span><i class="fa ' + $(originalOption).data('icon') + '"></i> ' + icon.text + '</span>');
    }

    function dismiss_alerts() {
        window.setTimeout(function () {
            $(".alert").fadeTo(1500, 0).slideUp(500, function () {
                $(this).remove();
            });
        }, 10000);
    }

    function addLoadSpiner(el) {
        // debugger;
        if (el.length > 0) {
            if ($("#img_" + el[0].id).length > 0) {
                $("#img_" + el[0].id).css('display', 'block');
            } else {
                var img = $('<img class="ddloading">');
                img.attr('id', "img_" + el[0].id);
                img.attr('src', '{{url('images/loading_ajax.gif')}}');
                img.css({'display': 'block', 'width': '25px', 'height': '25px', 'z-index': '100', 'float': 'right'});
                img.prependTo(el[0].nextElementSibling);
            }
            el.prop("disabled", true);
        }
    }

    function hideLoadSpinner(el) {
        if (el.length > 0) {
            if ($("#img_" + el[0].id).length > 0) {
                setTimeout(function () {
                    $("#img_" + el[0].id).css('display', 'none');
                    el.prop("disabled", false);
                }, 500);
            }
        }
    }
</script>

{{-- CHAT JS --}}

<script nonce="2726c7f26c">
        <?php
        $user = auth::user();
        ?>
    var loggedInUser = {
            id: '{{$user->id}}',
            level: '{{$user->level}}',
            name: '{{$user->first_name . " " . $user->last_name}}',
            designation_id: '{{$user->designation_id}}',
            department_id: '{{$user->department_id}}' 
        };

    var baseURL = "{{url('/')}}";
</script>


{{-- <link href="{{url('/')}}/css/simplebar.css" rel="stylesheet"> --}}
{{-- <script type="text/javascript" src="{{url("/")}}/js/simplebar.js" ></script>  --}}

{{-- <link href="{{url('/')}}/css/chat/chat.css" rel="stylesheet"> --}}
{{-- <script type="text/javascript" src="{{url("/")}}/js/socket.io.js" ></script> --}}
{{-- <script type="text/javascript" src="{{url("/")}}/js/chat/chat.js" ></script> --}}
{{-- END CHAT JS --}}

<a href="javascript:void(0);" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

<footer class="main-footer">
    <!-- To the right -->
    <div class="pull-right hidden-xs">
        {{env('APP_NAME')}}
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; {{ date('Y') }} - <span class="text-danger">ibex.</span></strong> All rights reserved.
</footer>


@include('layouts.chat')