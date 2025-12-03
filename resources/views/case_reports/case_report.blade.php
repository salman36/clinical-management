
@extends('layouts.admin_template')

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
    .width-105{
        width:105px;
    }
    .width-145{
        width:105px;
    }

    #case_report_table_data
    {
        font-size: 12px !important;
    }
    #reportForm .form-group {
        margin-bottom: 7px !important;
    }

    .btn-toolbar{
        margin-left: 1px;
    }
    .btn-toolbar>.btn, .btn-toolbar form .btn {
        margin: 1px 3px !important;
    }
    .btn-group-sm>.btn, .btn-sm{
        padding:0px 5px !important;
    }
    #case_report_table_data tbody tr:hover{
        background-color: cadetblue !important;
        color: white;
    }
</style>
    {{--<div class="row">--}}
        {{--<div class="col-md-12">--}}
                {{--<div class="alert alert-danger" style="display: none">--}}
                {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}

    <form class="form-horizontal" method="post" id="reportForm" action="">

        <div id="div_report_filter" >
            <div class="col-sm-4">
                <div class="form-group ">
                    <label for="client_id" class="col-md-4 control-label">Start Date</label>

                    <div class="col-md-8">
                        <div class='input-group date' id='datetimepicker1'>
                            <input id="date_start" type="text"  autocomplete="off"  class="form-control" name="date_start"  value="<?php echo date("Y-m-d 00:00:00"); ?>" />
                            <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                        </div>
                    </div>
                </div>

                <div class="form-group ">
                    <label for="campaign" class="col-md-4 control-label">Case Status</label>

                    <div class="col-md-8">
                        <select id="case_status" name="case_status[]" multiple class="form-control" >
                            @if(isset($case_statuses))
                                @foreach($case_statuses as $case_status)
                                    <option value="{{ $case_status->name }}" @if( $case_status->name == '' ) selected   @endif >{{ ucwords($case_status->name) }}</option>
                                @endforeach
                            @endif

                        </select>
                    </div>
                </div>
                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} ">
                    <label for="queue" class="col-md-4 control-label">Select District</label>

                    <div class="col-md-8">
                        <select id="district_id" name="district_id[]" multiple class="form-control" placeholder='Select District'>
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
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker2'>
                                <input id="date_end" type="text" autocomplete="off" class="form-control" name="date_end"  value="<?php echo date("Y-m-d 23:59:00"); ?>" required/>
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
                        <div class="form-group">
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

                <div class="form-group" style="margin-top: -30px">
                    <label for="type" class="col-md-4 control-label">By Agent</label>

                    <div class="col-md-8">
                         <div class="form-group">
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
            <button type="submit"   class="btn btn-success pull-right" onsubmit="get_report"><i class="fa fa-search"></i> Search</button>
                <button type="button" onclick="reset_form('reportForm');" style="margin-right: 5px;"  class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset</button>
                <button type="button" onclick="export_report();" style="margin-right: 5px;"  class="btn btn-primary pull-right" ><i class="fa fa-download"></i> Export All</button>
        </div>
        </div>

    </form>
     <div class="row" style="margin-top:50px; ">
            <div class="col-md-6">
                <div id="button"></div>
            </div>
        </div>
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered" id="case_report_table_data">
                <thead>
                    <th>Case No.</th>
                    <th>Reporting Time</th>
                    <th>Status</th>
                    <th>Caller Name</th>
                    <th>Police Circle</th>
                    <th>Police Station</th>
                    <th>Caller No.</th>
                    <th>District</th>
                    <th>Case Nature</th>
                    <th>Level1</th>
                    <th>Level2</th>
                    <th>Dispatch Owner</th>
                    <th>Location</th>
                    <th>Agent</th>
                    <th>Re-Open Count</th>
                    <th>First Dispatch Time</th>
                    <th>First Arrival Time</th>
                    <th>Last Feedback Time</th>
                    <th>Response Time</th>
                    <th>Response Level</th>
                    <th>Breach</th>
                    <th>Caller Feedback</th>
                    <th>Caller Feedback Comments</th>
                    <th>Caller Feedback Attempts</th>
                    <th>Caller Feedback Time</th>
                    <th>Actions</th>
                    <th class="hidden-sm"></th>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- set up the modal to start hidden and fade in and out -->
<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Change  Dispatcher Owner</h4>
            </div>
            <div class="modal-body">
                <form id="feedbackform" name="feedbackform" >
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-3">
                                <label for="arrival_time" class="col-md-3 control-label">Dispacher</label>
                            </div>
                            <div class="col-md-9">
                                <select name="dispatcher" id="dispatcher" class="select2  form-control">
                                </select>
                            </div>
                            <input type="hidden" id="lead_num" value="" name="lead_id">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-9 pull-right">
                            <button type="button" id="openFeedbackForm" class="btn btn-success "><i class="fa fa-save"></i> Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
{{--District change modal--}}
<div id="distModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Change District</h4>
            </div>
            <div class="modal-body">
                <table class="table table-condensed">
                    <tr>
                        <td><b>Case Number</b> </td>
                        <td><span id="casenumber"> </span> </td>
                        <td><b>District</b> </td>
                        <td><span id="dist"> </span> </td>
                    </tr>
                </table>

                <form id="mydistrictform" class="form-horizontal" name="mydistrictform" action="">
                    <input type="hidden" name="leadid"  id="leadid" value="" />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group required-field">
                                <label class="control-label col-sm-2" for="district">District</label>
                                <div class="col-sm-9">
                                    <select name="district" id="district" class="select2  form-control">
                                        @if (count($districts) > 0)
                                            <option value=''>Select Police District</option>
                                            @foreach($districts  as $district)
                                                <option value="{{ $district->id }}" >{{ $district->name  }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label class="control-label col-sm-2" for="police_circle_id">Police Circle</label>
                                <div class="col-sm-9">
                                    <select name="police_circle_id" id="police_circle_id" class="select2  form-control">
                                        <option value=''>Select Police Circle</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-sm-2" for="police_station_id">Police Station</label>
                                <div class="col-sm-9">
                                    <select name="police_station_id" id="police_station_id" class="select2  form-control">
                                        <option value=''>Select Police Station</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="button" id="districtFormbtn" class="btn btn-success "><i class="fa fa-save"></i> Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
 <div id="custom_paginate" class="pull-right"></div>
@endsection

@section('footer_scripts')

    <script type="text/javascript">

        $("#show_hide_search_button").click(function (){
           if($("#div_report_filter").is(":visible") )
           {
               $("#div_report_filter").slideUp();
               $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
           }
           else
           {
               $("#div_report_filter").slideDown();
               $(this).find('i').removeClass('fa-minus').addClass('fa-plus');
           }

        });




        $(document).on('click', '.dispatcher_id', function(e) {
            e.preventDefault();
           var lead_id =  $(this).data('lead_id');
            $.ajax({
                type: 'get',
                url: '{{url('case_report/change_dispatcher')}}/'+lead_id,
                success: function(data) {
                    $('#dispatcher').empty();
                    var option_html = '';
                    var selected = '';
                    for (var i= 0 ; i<data.length ; i++) {
                        if(data[i]['id'] == data[i]['old_dist'])
                        {
                            selected = 'selected';
                        }
                        option_html += "<option value='"+data[i]['id']+"'  '"+selected+"'> " + data[i]['name'] + " </option>";
                    }
                    $('#lead_num').val(lead_id);

                    $('#dispatcher').append(option_html )
                    $('#myModal').modal('show');

                }
            });

        });
        $("#openFeedbackForm").click(function(e){
            e.preventDefault();
            var  dispatcher = $('#dispatcher option:selected').text();
            var data = $("#feedbackform").serialize();
            var confirmValue = confirm("Are you sure to Change Dispatcher");
                if(confirmValue)
                {
                    $('#openFeedbackForm').attr("disabled", "disabled");
                    $.ajax({
                        url: '{{url('case_report/save_change_dispatcher')}}',
                        type: 'get',
                        data: data+"&dispatcher_name="+dispatcher,
                        success: function (result) {
                            location.reload();

                        }
                    });
                }

        });
        $(function () {

        $.fn.dataTable.ext.errMode = 'none';
            var serdate = '{{ date("Y-m-d 00:00:00") }}';
                $('#datetimepicker1').datetimepicker({
                  format: 'YYYY-MM-DD HH:mm:ss',
                  defaultDate: serdate,
                  allowInputToggle: true
                });
               var serdate2 = '{{ date("Y-m-d 23:59:59") }}';
                 $('#datetimepicker2').datetimepicker({
                  format: 'YYYY-MM-DD HH:mm:ss',
                  defaultDate: serdate2,
                  allowInputToggle: true,
                  minDate: '{{ date("Y-m-d") }}',
                  maxDate: '{{ date('Y-m-d', strtotime(' + 14 days')) }}'
                });
                $('#datetimepicker1').on('dp.change', function (e) {
                    var eventStartDate = moment(e.date, 'YYYY-MM-DD HH:mm');
                    var minEventEndDate = eventStartDate.clone().add(0, 'days').startOf('day');
                    var maxEventEndDate = eventStartDate.clone().add(14, 'days').endOf('day');
                    $('#datetimepicker2').data("DateTimePicker").clear();
                    $('#datetimepicker2').data("DateTimePicker").minDate(minEventEndDate);
                    $('#datetimepicker2').data("DateTimePicker").maxDate(maxEventEndDate);
                    $('#datetimepicker2').data("DateTimePicker").clear();
                });

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });

//        $('.buttons-excel, .buttons-csv,.buttons-pdf').each(function() {
//            $(this).removeClass('btn-default').addClass('btn btn-primary')
//        });


        {{--$("#reportForm").submit(function(e){--}}
            {{--e.preventDefault();--}}
            {{--form = $(this).serialize();--}}


            {{--$.ajax({--}}
                {{--url:"{!! route('lead_report.lead_report_data') !!}",--}}
{{--//                dataType: 'html',--}}
                {{--type: 'GET',--}}
{{--//                data: form,--}}
                {{--"_token": "{{ csrf_token() }}",--}}
                {{--success: function(result){--}}
                    {{--$("#report_data").html(result);--}}
                {{--},--}}
                {{--error:function(error){--}}
                    {{--$("#report_data").html("<p class='text-danger'>An error occurred while generating report.</p>");--}}
                {{--}--}}
{{--//            })--}}

        {{--});--}}




        var table = $('#case_report_table_data').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            stateSave: false,
            autoWidth: false,
            pagingType: "full_numbers",
            order: [[ "2" , "DESC" ]],
            ajax: {
                url: '{!! route('case_report.report_data') !!}',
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
                }
            },
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'CaseReport-'+getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    filename: 'CaseReport-'+getDateTime(),
                    exportOptions : {
                                    modifier : {
                                        // DataTables core
                                        order : 'index',  // 'current', 'applied', 'index',  'original'
                                        page : 'all',      // 'all',     'current'
                                        search : 'applied'     // 'none',    'applied', 'removed'
                                    }
                                }
                },
                {
                    extend : 'colvis'
                }
            ],
              initComplete : function() {
                $("#case_report_table_data_paginate").detach().appendTo('#custom_paginate');

            },
            columns: [
                // { data: 'call_type', name: 'call_type', searchable:false,orderable:false},
                { data: 'case_number', name: 'case_number', width:'12%',orderable:false },
                { data: 'time_id', name: 'time_id', width:'10%' },
                { data: 'case_status', name: 'case_status'},
                { data: 'caller_name', name: 'caller_name'},
                { data: 'police_circle', name: 'police_circle',visible:false,orderable:false},
                { data: 'police_station', name: 'police_station', width:'8%',orderable:false},
                { data: 'cli', name: 'cli',orderable:false},
                { data: 'district', name: 'district',orderable:false },
                { data: 'level1_case_nature', name: 'level1_case_nature', width:'8%',orderable:false},
                { data: 'level2_case_nature', name: 'level2_case_nature', width:'8%',orderable:false},
                { data: 'level3_case_nature', name: 'level3_case_nature', width:'8%',orderable:false},
                { data: 'dispatch_by', name: 'dispatch_by', width:'8%',orderable:false},
                { data: 'caller_location', name: 'caller_location', width:'8%',orderable:false},
                { data: 'agent', name: 'agent',orderable:false },
                { data: 'reopen_count', name: 'reopen_count' , visible:false},
                { data: 'first_dispatch_time', name: 'first_dispatch_time' , visible:false},
                { data: 'first_arrival_time', name: 'first_arrival_time', visible:false },
                { data: 'feedback_time', name: 'feedback_time', visible:false },
                { data: 'response_time', name: 'response_time', visible:false },
                { data: 'response_level', name: 'response_level',orderable:false },
                { data: 'breach', name: 'breach',orderable:false },
                { data: 'caller_feedback', name: 'caller_feedback', visible:false,orderable:false },
                { data: 'caller_feedback_comments', name: 'caller_feedback_comments', visible:false,orderable:false },
                { data: 'caller_feedback_attempts', name: 'caller_feedback_attempts', visible:false,orderable:false },
                { data: 'caller_feedback_modify_at', name: 'caller_feedback_modify_at', visible:false,orderable:false },
                { data: 'actions', name: 'actions', searchable: false, width:'8%'}
            ],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap'>" + data + "</div>";
                    },
                    targets: 12
                },
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap'>" + data + "</div>";
                    },
                    targets: 0
                },
                {
                    "targets": '_all',
                    "createdCell": function (td, cellData, rowData, row, col) {
                        $(td).css('padding', '2px');
                        $(td).css('vertical-align','middle');
                    }
                }
            ]
        });
    table.buttons().container().appendTo($('#button'));


        $('#reportForm').on('submit', function(e) {
            // table.draw();
            var info = table.page.info();

            if (info.page > 0) {
                // when we are in the second page or above
                if (info.recordsTotal-1 > info.page*info.length) {
                    // after removing 1 from the total, there are still more elements
                    // than the previous page capacity
                    table.draw( false )
                } else {
                    // there are less elements, so we navigate to the previous page
                    table.draw()
                }
            }
            else
            {
                table.draw();
            }
            e.preventDefault();
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function autoFormSubmit()
        {
            $('#reportForm').submit();
            setTimeout(autoFormSubmit,60000)
        }
        //autoFormSubmit();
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
            $(this).removeClass('btn-default').addClass('btn btn-primary');
        });
        // open view detail popup
        function view_lead(lead_id)
        {
            url = '{{ url('case_report/detail') }}/'+lead_id;
            window.open(url,'_blank', 'toolbar=no, scrollbars=yes, resizable=yes, top=500, left=500, width=1200, height=700');
        }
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

        $(document).ready(function () {
            autoFormSubmit();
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

        function reset_form(form_id) {

            $('#'+form_id)[0].reset();
            $('#'+form_id).find("select").val('').trigger('change');
        }

        function getNamesInOrder()
        {
            var columnNames = table.settings().init().columns;
            var orderCols = [];
            var colOrder = table.colReorder.order();

            for (var i = 0; i < colOrder.length; i++)
            {
                orderCols[i] = columnNames[colOrder[i]];
            }

            return orderCols;
        }

        function getVisibleColumnsNames()
        {
            var visColumns = [];
            //var columnNames = getNamesInOrder();
            var columnNames = table.settings().init().columns;

            table.columns().every(
                    function (index)
                    {
                        var col = this;

                        if (col.visible())
                        {
                            visColumns.push(columnNames[index].name);
                        }
                    });

            return visColumns;
        }
        
        function export_report()
        {
            var date_start	    =	$('#date_start').val();
            var date_end		=	$('#date_end').val();
            var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);

            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay));
            var exct_diff = Math.ceil(diffDays );
            if (exct_diff  > 3)
            {
                alert('You cannot Export more then 3 days data.');
                return false;
            }
            var columnNames = table.settings().init().columns;
            var filterDat = $("#reportForm").serialize();
            var visCols = getVisibleColumnsNames();
            var sortData = table.order()[0];
            var sortColumn = columnNames[sortData[0]].name;
            var sortDir = sortData[1];
            
            location.href = "{{url('/')}}/case_report/export?" + $("#reportForm").serialize() + "&cols_vis=" + encodeURIComponent(JSON.stringify(visCols)) + "&sort_col=" + sortColumn + "&sort_dir=" + sortDir;
            
        }
        $(document).on('click', '.districtid', function(event) {
            event.preventDefault();
            var case_number =   $(this).data('case_number');
            var district = $(this).data('district');
            $('#casenumber').text(case_number);
            $('#dist').text(district);
            var lead_id = $(this).data('lead_id');
            $('#leadid').val(lead_id);
            jQuery("#district option").filter(function(){
                return $.trim($(this).text()) ==  district
            }).remove();
            reset_form('mydistrictform');
        });
        $(document).on('change', '#district', function(event) {

            var district =   $(this).val();
            getPoliceCirclesAndPoliceStations(district);
        });
        function getPoliceCirclesAndPoliceStations(district_id) {
            if(district_id != "")
            {
                $('#police_circle_id').empty().append("<option value=''>Loading..</option>");
                $('#police_circle_id').trigger("chosen:updated");

                $('#police_station_id').empty().append("<option value=''>Loading..</option>");
                $('#police_station_id').trigger("chosen:updated");

                $.ajax({
                    url: '{{ url('get_police_circles_n_police_stations') }}',
                    type: 'get',
                    data: {
                        district_id: district_id,
                    },
                    success: function (result) {
                        $('#police_circle_id').empty().append(result.police_circles);
                        $('#police_circle_id').trigger("chosen:updated");

                        $('#police_station_id').empty().append(result.police_stations);
                        $('#police_station_id').trigger("chosen:updated");

                    }
                });
            }
            else
            {
                $('#police_circle_id').empty().append("<option value=''>Select Police Circle</option>");
                $('#police_circle_id').trigger("chosen:updated");

                $('#police_station_id').empty().append("<option value=''>Select Police Station</option>");
                $('#police_station_id').trigger("chosen:updated");
            }
        }
        $(document).on('change', '#police_circle_id', function(event) {
            // event.preventDefault();
            /* Act on the event */
            var police_circle_id =   $(this).val();
            getPoliceStation(police_circle_id);
        });
        function getPoliceStation(police_circle)
        {
            $('#police_station_id').empty().append("<option value=''>Loading..</option>");
            if(police_circle!="")
            {
                $.ajax({
                    url: '{{url('lead_report/get_police_station')}}',
                    type: 'get',
                    data: {
                        police_circle: police_circle
                    },
                    success: function (result) {
                        $('#police_station_id').empty().append(result);
                        //            $('#police_station_id').trigger("chosen:updated");
                    }
                });
            }
            else
            {
                $('#police_station_id').empty().append("<option value=''>Select Police Station</option>");
            }
        }
        $("#districtFormbtn").click(function(e){
            e.preventDefault();
            var  district = $('#district option:selected').text();
            var  police_circle = $('#police_circle_id option:selected').text();
            var  police_station = $('#police_station_id option:selected').text();

            var  district_id = $('#district option:selected').val();
            var  police_circle_id = $('#police_circle_id option:selected').val();
            var  police_station_id = $('#police_station_id option:selected').val();
            var lead_id = $('#leadid').val();
            if ($('#district').val() == '') {
                alert("Please Select District");
                return false;
            }else{
                var confirmValue = confirm("Are you sure to Change District");
                if(confirmValue)
                {
                    $.ajax({
                        url: '{{url('lead_report/save_change_district')}}',
                        type: 'get',
                        data: 'district_id='+district_id+"&district_name="+district+'&police_circle_id='+police_circle_id+'&police_circle_name='+police_circle+'&police_station_id='+police_station_id+'&lead_id='+lead_id,
                        success: function (result) {
                            autoFormSubmit();
                            $("#distModal").modal("hide");
                        }
                    });
                }
            }

        });
    </script>
@endsection