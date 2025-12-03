@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
    <script src="{{ asset('js/jquery-repeater.min.js') }}" type="text/javascript"></script>
    {{--    <script src="{{ asset('js/bootstrap-multiselect.js') }}" type="text/javascript"></script>--}}

@endsection
@section('top_form_buttons')
    <a href="{{ url("escalation_matrix_internal") }}" class="btn btn-primary btn-sm pull-right right-margin"><i
                class="fa fa-list"></i> Escalation Matrix</a>
@endsection
@section('content')
    {{--    <form class="form-horizontal" method="post" action="{{route('escalation_matrix_internal.store')}}">--}}
    <div class="col-12 col-lg-12">
        <div class="tab tab-primary">

            {{-- start loop through all escalation types and genrate tabs --}}
            <ul class="nav nav-tabs" role="tablist">
                @if ($ticket_types->count()>0)
                    @foreach($ticket_types as $ticket_type)
                        {{-- <li class="nav-item"><a class="nav-link active" --}}
                                                {{-- onclick="ajaxPrepareHtml('{{$ticket_type->short_name}}' ,'{{$ticket_type->type}}')" --}}
                                                <li class="nav-item"><a class="nav-link active tabs_menu" data-short_name="{{$ticket_type->short_name}}"  data-type="{{$ticket_type->type}}" id="tabs_menu"
                                                href="#{{$ticket_type->short_name}}" data-toggle="tab" role="tab"
                                                aria-selected="true">{{$ticket_type->name}}</a></li>
                    @endforeach
                @endif
            </ul>
            {{-- end loop through all escalation types and genrate tabs --}}

            <div class="show_loader" id="loader_show">
                <img src="{{url('images/805.gif')}}"  class="w3-round" alt="Loading" height="42"
                width="42" class="show_loader_css">
            </div>

            {{-- send ajax call and generate html into cc_escalation matrix and append generated html into data id --}}
            <div id="data">
            </div>

        </div>
    </div>

    {{--        <div class="row">--}}
    {{--            <div class="btn-toolbar">--}}
    {{--                <a href="{{ URL::previous() }}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i>--}}
    {{--                    Cancel</a>--}}
    {{--                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>--}}
    {{--            </div>--}}
    {{--        </div>--}}

    {{--    </form>--}}
@endsection
@section('footer_scripts')
    <script type="application/javascript" nonce="2726c7f26c">
        $(document).ready(function () {
            
              $(".multiselect-bs3").multiselect({
                            enableFiltering: true,
                            includeSelectAllOption: true,
                            maxHeight: 400,
                             maxWidth :100,
                             dropUp: false,
                             // nonSelectedText: 'Select Category'
                         });
            /* by-default complaint matrix will shown  */
            ajaxPrepareHtml('comp', 'complaint');
        });

        /* append sub-reasons dropdown options into select */
        function ajaxgetCampus(obj, append_id) {

            var region = $(obj).val();
            $("#loader_show").show();
            $(obj).closest('.sub-form-group').find('.campus_append').html([]);
            $(obj).closest('.sub-form-group').find('.campus_append').trigger('change');
            // $('#' + append_id).append([]);
            // $('#' + append_id).trigger('change');
            $.ajax({
                type: "POST",
                dataType: "html",
                url: '{{route('escalation_matrix_internal.ajax_get_campus')}}',
                data: {region: region, "_token": "{{ csrf_token() }}"},
                success: function (result) {
                    
                    $('.multiselect-bs3').multiselect({
                        enableFiltering: true,
                        includeSelectAllOption: true,
                        maxHeight: 400,
                        maxWidth :500,
                        dropUp: false,
                        // nonSelectedText: 'Select Category'
                    });
                    $(obj).closest('.sub-form-group').find('.campus_append').html(result);
                    $(obj).closest('.sub-form-group').find('.campus_append').multiselect('rebuild');
                    // $('#' + append_id).html(result);
                    // $('#' + append_id).trigger('change');
                    $("#loader_show").hide();

                }
            });
        }
        $(function(){
                $(".tabs_menu").on('click', function(){
                    var short_name =$(this).attr("data-short_name");
                    var type =$(this).attr("data-type");
                    ajaxPrepareHtml(short_name, type);
                });
            });

        /* send ajax request and prepare escalation against type */
        function ajaxPrepareHtml(short_name, type) {
            $("#data").html("");
            $("#loader_show").show();
            var i;
            $.ajax({
                type: "POST",
                dataType: "html",
                url: '{{route('escalation_matrix_internal.prepare_type_html')}}',
                data: {short_name: short_name, type: type, "_token": "{{ csrf_token() }}"},
                success: function (data) {

                    $("#loader_show").hide();
                    $("#data").html(data);

                    $('#' + short_name).find(".form-repeat").repeater({
                        show: function () {
                            $(this).slideDown();

                       

                            $(this).find('.multiselect-bs3').multiselect({
                                    enableFiltering: true,
                                    includeSelectAllOption: true,
                                    maxHeight: 400,
                                    maxWidth :100,
                                    dropUp: false,
                                    // nonSelectedText: 'Select Category'
                                });

                            if (i >= 4) {
                                $('button[data-repeater-create]')
                            }
                        },
                        hide: function (deleteElement) {
                            if (confirm('Are you sure you want to delete this element?')) {
                                $(this).slideUp(deleteElement);
                            }
                        },
                        isFirstItemUndeletable: true
                    });

                    change_fields(short_name);

                    /* call select2 */
                     $('.multiselect-bs3').multiselect({
                        enableFiltering: true,
                        includeSelectAllOption: true,
                        maxHeight: 400,
                        maxWidth :500,
                        dropUp: false,
                        // nonSelectedText: 'Select Category'
                    });

                }
            });
        }

        $(function(){
                $(document).on('click','body .saveEscalation',function(){
                    var formid =$(this).attr("data-saveEscalation");
                    saveEscalation(formid);
                });
            });
        $(function(){
                $(document).on('change','body .region_onChange',function(){
                    var campus =$(this).attr("data-campus");
                    var region =$(this).val();
                    ajaxgetCampus(this, campus);
                });
            });

        function change_fields(form_name) {
            $('#' + form_name).find('.select2').select2({
                theme: "bootstrap",
                width: "100%",
                templateSelection: iformat,
                templateResult: iformat,
                allowHtml: true
            });
        }

        /* save by form name */
        function saveEscalation(formid) {
            if (confirm('Are you sure you want to save escalation?')) {
                $("#loader_show").show();
                var param = $("#" + formid + "").serialize();
                //param.push({formid: formid});
                $.ajax({
                    type: "POST",
                    url: "{{route('escalation_matrix_internal.store')}}",
                    data: param,
                    beforeSend: function (xhr, settings) {
                        settings.data += '&formid=' + formid;
                    },
                    success: function (data) {
                        $("#" + formid + "_messages").html(data);
                        //alert(data);
                        $("#loader_show").hide();
                    }
                });

            }
        }


    </script>
@endsection
