@extends('layouts.admin_popup')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
@endsection
@section('content')
<style>
    .even{background-color: #d8e9f3  !important;}
    .select2{ width: 100% };
    .text-wrap{
        white-space:normal;
    }
    .width-200{
        width:123px;
    }
    #tableData, #tbl_childern, #tab_1
    {
        font-size: 12px !important;
    }

    #reportForm .form-group {
        margin-bottom: 7px !important;
    }
</style>
    {{--<div class="row">--}}
        {{--<div class="col-md-12">--}}
                {{--<div class="alert alert-danger" style="display: none">--}}
                {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}




<div style="clear: both"></div>

<div class="nav-tabs-custom">

    <input type="hidden" id="parent_case_lead_id" value="{{ $lead->lead_id }}">

    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true">Case Details</a></li>
        <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="false">Associated Cases</a></li>
    </ul>
    <!-- /.box-header -->
    <div class="tab-content">
        <div class="tab-pane active" id="tab_1">
            <div class="box-body">
        <!-- See dist/js/pages/dashboard.js to activate the todoList plugin -->
{{--    {{$lead_children}}--}}

        {{--@php print_r($lead_children); @endphp--}}

        <form class="form-horizontal" action="#" >

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="case_status" class="col-md-4 control-label">Case Number</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{ $lead->case_number }}"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="case_number" class="col-md-4 control-label">Reporting Time</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{date("Y-m-d H:i:s",$lead->time_id)}}"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="case_number" class="col-md-4 control-label">Case Status</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{$lead->case_status}}"/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="case_status" class="col-md-4 control-label">Caller Name</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{ $lead->caller_name }}"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="case_number" class="col-md-4 control-label">District</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{ $lead->district_name }}"/>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="case_number" class="col-md-4 control-label">Case Nature</label>
                        <div class="col-md-8">
                            <input type="text" disabled="disabled" class="form-control" value="{{ $lead->level1_case_nature }}"/>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
        </div>
        <div class="tab-pane " id="tab_2">

            @if(isset($lead_children) && count($lead_children) > 0)

                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tbl_childern">
                                <thead>
                                <th>Case No.</th>
                                <th>Reporting Time</th>
                                <th>Status</th>
                                <th>Police Station</th>
                                <th>Caller No.</th>
                                <th>District</th>
                                <th>Case Nature</th>
                                <th>Level 1</th>
                                <th>Level 2</th>
                                <th>Location</th>
                                </thead>
                                <tbody>


                    @foreach($lead_children as $child_lead)
                        <tr>
                            <td>{{$child_lead->case_number}}</td>
                            <td>{{ date('Y-m-d H:i:s', $child_lead->time_id) }}</td>
                            <td>{{ucfirst($child_lead->case_status)}}</td>
                            <td>{{$child_lead->police_station}}</td>
                            <td>{{$child_lead->cli}}</td>
                            <td>{{$child_lead->district}}</td>
                            <td>{{$child_lead->level1_case_nature}}</td>
                            <td>{{$child_lead->level2_case_nature}}</td>
                            <td>{{$child_lead->level3_case_nature}}</td>
                            <td>{{$child_lead->caller_location}}</td>
                        </tr>
                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
            @else
                No case available
            @endif

        </div>
    <!-- /.box-body -->
</div>
</div>

<div class="panel panel-info">

    <div class="panel-heading">
        Associate Cases
    </div>
    <form>
        <div class="row">

            <div class="col-md-12">
                <section>
                    <ul class="todo-list ui-sortable" id="ul_cases" style="min-height: 30px;">
                        {{--<li class="col-md-4">--}}
                            {{--<!-- todo text -->--}}
                            {{--<span class="text">13-20190319-1851 - Criminal Offence d</span>--}}
                            {{--<!-- Emphasis label -->--}}
                            {{--<small class="label label-danger"><i class="fa fa-clock-o"></i> 2 mins</small>--}}
                            {{--<!-- General tools such as edit or delete-->--}}
                            {{--<div class="tools">--}}
                                {{--<i class="fa fa-trash-o" onclick="$(this).parent().parent().remove()"></i>--}}
                            {{--</div>--}}
                        {{--</li>--}}

                    </ul>
                </section>
            </div>

            <div class="col-md-12" style="margin: 5px 15px; display: none" id="div-merge-cases">
                <button type="button" id="btn_save_merge" class="btn btn-success" onsubmit="get_report"><i class="fa fa-save"></i> Merge Cases</button>
            </div>

        </div>
    </form>
</div>


    {{--<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>--}}
    {{--<div class="" style="clear: both"></div>--}}



    <form class="form-horizontal" method="post" id="reportForm" action="">
        <div class="div_report_filter" style="">
        <div class="col-sm-4">
            <div class="form-group ">
                <label for="client_id" class="col-md-4 control-label">Start Date</label>

                <div class="col-md-8">
                    <div class='input-group date' id='datetimepicker1'>
                        <input id="date_start" type="text" class="form-control" name="date_start"  value="<?php echo date("Y-m-01 00:00:00"); ?>"  />
                        <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                    </div>
                </div>
            </div>

            <div class="form-group ">
                <label for="campaign" class="col-md-4 control-label">Case Status</label>

                <div class="col-md-8">
                    <select id="case_status" name="case_status" multiple class="select2 form-control" >
                        @if(isset($case_statuses))
                            @foreach($case_statuses as $case_status)
                                <option value="{{ $case_status->name }}" @if( $case_status->name == 'accepted')    @endif >{{ ucwords($case_status->name) }}</option>
                            @endforeach
                        @endif

                    </select>
                </div>
            </div>
            <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} ">
                <label for="queue" class="col-md-4 control-label">Select District</label>

                <div class="col-md-8">
                    <select id="district_id" name="district_id" multiple class="select2 form-control">
                        @if(isset($user_districts))
                            @foreach($user_districts as $district)
                                <option value="{{ $district->id }}" @if( $district->id == '') selected   @endif>{{ $district->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group {{ $errors->has('date_start') ? ' has-error' : '' }}">
                <label for="date_start" class="col-md-4 control-label">End Date</label>

                <div class="col-sm-8">
                    <div class="form-group mb-new">
                        <div class='input-group date' id='datetimepicker2'>
                            <input id="date_end" type="text" class="form-control" name="date_end"  value="<?php echo date("Y-m-d 23:59:00"); ?>" required/>
                            <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: -10px">
                <label class="col-md-4 control-label">Case Nature</label>
                <div class="col-sm-8">
                    <div class="form-group mb-new">
                            <select id="level1_case_nature_id" name="level1_case_nature_id" class="select2 form-control">
                                <option value="">Select Case Nature</option>
                                @if(isset($level1_case_natures))
                                    @foreach($level1_case_natures as $level1_case_nature)
                                        <option value="{{ $level1_case_nature->id }}" >{{ $level1_case_nature->level1_case_nature }}</option>
                                    @endforeach
                                @endif
                            </select>
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-top: -10px">
                <label for="type" class="col-md-4 control-label">By Agent</label>

                <div class="col-md-8">
                     <div class="form-group mb-new">
                        <input type="test" id='agent' name='agent' placeholder='Agent/Call Taker' class='form-control'>
                     </div>
                </div>
            </div>

        </div>
        <div class="col-md-4">
            <div class="form-group  ">
                <label for="disposition" class="col-md-4 control-label">Case Number</label>

                <div class="col-md-8">
                    <input type="test" id='case_number' placeholder="Case Number" name='case_number' class='form-control'>
                </div>
            </div>
            <div class="form-group ">
                <label class="col-md-4 control-label">Phone No.</label>

                <div class="col-md-8">
                    <input type="test" id='cli' name='cli' placeholder="Phone Number" class='form-control'>
                </div>
            </div>
            <div class="form-group ">
                <label for="duration" class="col-md-4 control-label">By Location</label>

                <div class="col-md-8">
                    <input type="text" id='caller_location' name='caller_location' placeholder='Location' class='form-control'>
                </div>
            </div>

        </div>


        </div>

        <button id="show_hide_search_button" style="margin-left: 10px; margin-right: 10px" type="button"   class="btn btn-success pull-right"  ><i class="fa fa-minus"></i> </button>
        <button  type="submit" class="btn btn-success pull-right div_report_filter" ><i class="fa fa-search"></i> Search</button>
        <button type="button" onclick="reset_form('reportForm');" style="margin-right: 5px;"  class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset</button>
    </form>


    <div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered" id="tableData">
                <thead>
                    <th>Case No.</th>
                    <th>Reporting Time</th>
                    <th>Status</th>
                    <th>Police Station</th>
                    <th>Caller No.</th>
                    <th>District</th>
                    <th>Case Nature</th>
                    <th>Level 1</th>
                    <th>Level 2</th>
                    <th>Dispatch Owner</th>
                    <th>Location</th>
                    <th>Agent</th>
                    <th>Actions</th>
                    <th class="hidden-sm"></th>
                </thead>
            </table>
        </div>
    </div>
</div>



@endsection

@section('footer_scripts')

    <script type="text/javascript" nonce="2726c7f26c">

        $("#show_hide_search_button").click(function (){
            if($(".div_report_filter").is(":visible") )
            {
                $(".div_report_filter").slideUp();
                $(this).find('i').removeClass('fa-minus').addClass('fa-plus');
            }
            else
            {
                $(".div_report_filter").slideDown();
                $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
            }

        });

        $(function () {
        $.fn.dataTable.ext.errMode = 'none';
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
            //$('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm',ignoreReadonly: true, minDate: '<?php echo date("Y-m-d",strtotime('-15 days'))?>',maxDate:'<?php echo date("Y-m-d 23:59")?>'});
            //$('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm',ignoreReadonly: true, minDate: '<?php echo date("Y-m-d",strtotime('-15 days'))?>',maxDate:'<?php echo date("Y-m-d 23:59")?>'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });

        var table = $('#tableData').DataTable({
            processing: true,
            serverSide: true,
            stateSave: true,
            searching: false,
            autoWidth: false,
            pagingType: "full_numbers",
            order: [[ "1" , "DESC" ]],
            ajax: {
                url: '{!! route('lead_report.search_merge_data') !!}',
                data: function (d) {
                    d.date_start	=	$('#date_start').val();
                    d.date_end		=	$('#date_end').val();
                    d.case_number	=	$('#case_number').val();
                    d.case_status			=	$('#case_status').val();
                    d.level1_case_nature_id			=	$('#level1_case_nature_id').val();
                    d.cli			=	$('#cli').val();
                    d.district_id			=	$('#district_id').val();
                    d.agent			=	$('#agent').val();
                    d.caller_location			=	$('#caller_location').val();
                    d.parent_case_lead_id		=	$('#parent_case_lead_id').val();
                    d.merge_cases_ids		    =	get_merge_cases_ids();
                }
            },
            columns: [
                { data: 'case_number', name: 'case_number' },
                { data: 'time_id', name: 'time_id' },
                { data: 'case_status', name: 'case_status' },
                { data: 'police_station', name: 'police_station' },
                { data: 'cli', name: 'cli' },
                { data: 'district', name: 'district' },
                { data: 'level1_case_nature', name: 'level1_case_nature'},
                { data: 'level2_case_nature', name: 'level2_case_nature'},
                { data: 'level3_case_nature', name: 'level3_case_nature'},
                { data: 'dispatch_by', name: 'dispatch_by'},
                { data: 'caller_location', name: 'caller_location' },
                { data: 'agent', name: 'agent' },
                { data: 'actions', name: 'actions', searchable: false, sortable : false }
            ],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap width-200'>" + data + "</div>";
                    },
                    targets: 0
                }
            ]
        });

        $('#reportForm').on('submit', function(e) {
            table.draw();
            e.preventDefault();
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        function getDateTime() {
            var now     = new Date();
            var year    = now.getFullYear();
            var month   = now.getMonth()+1;
            var day     = now.getDate();
            var hour    = now.getHours();
            var minute  = now.getMinutes();
            var second  = now.getSeconds();
            if(month.toString().length == 1) {
                month = '0'+month;
            }
            if(day.toString().length == 1) {
                day = '0'+day;
            }
            if(hour.toString().length == 1) {
                hour = '0'+hour;
            }
            if(minute.toString().length == 1) {
                minute = '0'+minute;
            }
            if(second.toString().length == 1) {
                second = '0'+second;
            }
            var dateTime = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;
            return dateTime;
        }


        $('.buttons-excel, .buttons-csv,.buttons-pdf, .buttons-colvis').each(function() {
            $(this).removeClass('btn-default').addClass('btn btn-primary')
        });



        $(document).ready(function () {

            $('#district_id').select2({
                theme: "bootstrap",
                width: "100%",
                templateSelection: iformat,
                templateResult: iformat,
                allowHtml: true
                ,placeholder: {
                    id: '-1', // the value of the option
                    text: 'Select district'
                }
            });

            $('#case_status').select2({
                theme: "bootstrap",
                width: "100%",
                templateSelection: iformat,
                templateResult: iformat,
                allowHtml: true
                ,placeholder: {
                    id: '-1', // the value of the option
                    text: 'Select Case Status'
                }
            });
        });

        function view_gis(lead_id)
        {
            url = '{{ url('case_report/gis') }}/'+lead_id;
            window.open(url,'_blank', 'toolbar=no, scrollbars=yes, resizable=yes, top=500, left=500, width=1200, height=700');
        }

        function open_merge(lead_id)
        {
            url = '{{ url('lead_report/merge') }}/'+lead_id;
            window.open(url,'_blank', 'toolbar=no, scrollbars=yes, resizable=yes, top=500, left=500, width=1200, height=700');
        }

        function get_merge_cases_ids()
        {
            var merge_cases = [];
            $("input[name='merge_cases[]']").each(function(){
                merge_cases.push( $(this).val() );
            });

            if(merge_cases.length > 0) {
                return merge_cases.join(",");
            } else {
                return '';
            }
        }

        function add_to_merge_list(lead_id, case_number, level1_case_nature)
        {
            var merge_cases = [];

            $("input[name='merge_cases[]']").each(function(){
                merge_cases.push( $(this).val() );
            });

            if(jQuery.inArray(lead_id, merge_cases) != -1 )
            {
                alert('Case already added in merge list'); return ;
            }

            html =  '<li class="col-md-4">'+
                    '<input type="hidden"  name="merge_cases[]" value="'+lead_id+'" class="tools">' +
                    '<span class="text">'+case_number+' - '+level1_case_nature+'</span>' +
                    //'<small class="label label-danger"><i class="fa fa-clock-o"></i> 2 mins</small>' +
                    '<div class="tools">' +
                    '<i class="fa fa-trash-o" onclick="del_case(this)"></i>' +
                    '</div>' +
                    '</li>';

            $('#ul_cases').append(html);
            table.draw();

            $("#div-merge-cases").show();
        }

        function del_case(obj)
        {
            $(obj).parent().parent().remove();
            if( get_merge_cases_ids() == '')
            {
                $("#div-merge-cases").hide();
            }
        }



        function btn_save_merge()
        {
            if( $('#parent_case_lead_id').val() == '')
            {
                alert('Please select parent case');
                return false;
            }

            if( get_merge_cases_ids() == '')
            {
                alert('Please select atlease one case to merge');
                return false;
            }



        }

        $("#btn_save_merge").click(function (){


            if( $('#parent_case_lead_id').val() == '')
            {
                alert('Please select parent case');
                return false;
            }

            if( get_merge_cases_ids() == '')
            {
                alert('Please select atlease one case to merge');
                return false;
            }

            $(this).hide();

            $.ajax({
                url:"{!! route('lead_report.save_merge') !!}",
                dataType: 'json',
                type: 'GET',
                data :  {parent_case_lead_id: $('#parent_case_lead_id').val(), child_cases_ids : get_merge_cases_ids },
                success: function(result){
                    if(result.error == 0) {
                        alert(result.msg);
                        location.href = '{{ url('lead_report/merge') }}/'+$('#parent_case_lead_id').val();
                    } else {
                        alert(result.msg);
                        $(this).show();
                    }
                },
                error:function(error){

                }
            });




        });

        function reset_form(form_id) {

            $('#'+form_id)[0].reset();
            $('#'+form_id).find("select").val('').trigger('change');
        }


    </script>
@endsection