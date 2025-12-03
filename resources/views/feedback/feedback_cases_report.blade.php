@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}" />
@endsection
@section('content')
    <style>
        .even {
            background-color: #d8e9f3 !important;
        }

        .select2 {
            width: 100%;
        }

        .text-wrap {
            white-space: normal;
        }

        .width-105 {
            width: 105px;
        }

        .width-145 {
            width: 105px;
        }

        #feedback_case_report_table_data {
            font-size: 12px !important;
        }

        #reportForm .form-group {
            margin-bottom: 7px !important;
        }

        .btn-toolbar {
            margin-left: 1px;
        }

        .btn-toolbar > .btn, .btn-toolbar form .btn {
            margin: 1px 3px !important;
        }

        .btn-group-sm > .btn, .btn-sm {
            padding: 0px 5px !important;
        }

        #feedback_case_report_table_data tbody tr:hover {
            background-color: cadetblue !important;
            color: white;
        }
    </style>
    <form class="form-horizontal" method="post" id="reportForm" action="">
        <div id="div_report_filter">
            <div class="col-sm-4">
                <div class="form-group ">
                    <label for="client_id" class="col-md-4 control-label">Start Date</label>
                    <div class="col-md-8">
                        <div class='input-group date' id='datetimepicker1'>
                            <input id="date_start" type="text" autocomplete="off" class="form-control" name="date_start" value="<?php echo date("Y-m-d 00:00:00"); ?>" />
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} ">
                    <label for="queue" class="col-md-4 control-label">Select District</label>
                    <div class="col-md-8">
                        <select id="district_id" name="district_id[]" multiple class="form-control" placeholder='Select District'>
                            @if(isset($user_districts))
                                @foreach($user_districts as $district)
                                    <option value="{{ $district->id }}" @if( $district->id == '') selected @endif>{{ $district->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} ">
                    <label for="queue" class="col-md-4 control-label">Feedback Category</label>
                    <div class="col-md-8">
                        <select id="feedback_category" name="feedback_category" class="form-control">
                            <option value="">All</option>
                            <option value="pending" selected>Pending</option>
                            <option value="processed">Processed</option>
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
                                <input id="date_end" type="text" autocomplete="off" class="form-control" name="date_end" value="<?php echo date("Y-m-d 23:59:00"); ?>" required />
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
                                        <option value="{{ $level1_case_nature->id }}">{{ $level1_case_nature->level1_case_nature }}</option>
                                    @endforeach
                                @endif
                            </select>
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
                <button type="submit" class="btn btn-success pull-right" onsubmit="get_report">
                    <i class="fa fa-search"></i> Search
                </button>
                <button type="button" onclick="reset_form('reportForm');" style="margin-right: 5px;" class="btn btn-primary pull-right" onsubmit="get_report">
                    <i class="fa fa-refresh"></i> Reset
                </button>
                <button type="button" onclick="export_report();" style="margin-right: 5px;"  class="btn btn-primary pull-right" ><i class="fa fa-download"></i> Export All</button>
            </div>
        </div>

    </form>
    <div class="row" style="margin-top:50px; ">
    <div class="col-md-6" style='float: left;clear: both;'>
        <div id="button"></div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered" id="feedback_case_report_table_data">
                    <thead>
                        <th>Case No.</th>
                        <th>Reporting Time</th>
                        <th>Feedback Status</th>
                        <th>Feedback Time</th>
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
                        <th>Re-Open Count</th>
                        <th>First Dispatch Time</th>
                        <th>First Arrival Time</th>
                        <th>Last Feedback Time</th>
                        <th>Response Time</th>
                        <th>Response Level</th>
                        <th>Breach</th>
                        <th>Actions</th>
                        <th class="hidden-sm"></th>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <div id="custom_paginate" class="pull-right"></div>
@endsection

@section('footer_scripts')
    <script type="text/javascript">

        $("#show_hide_search_button").click(function () {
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
                });

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });


        var table = $('#feedback_case_report_table_data').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            stateSave: false,
            autoWidth: false,
            pagingType: "full_numbers",
            order: [[ "2" , "DESC" ]],
            ajax: {
                url: '{!! route('show.feedback.cases.report.ajax') !!}',
                data: function (d) {
                    d.date_start	            =	$('#date_start').val();
                    d.date_end		            =	$('#date_end').val();
                    d.case_number	            =	$('#case_number').val();
                    d.level1_case_nature_id	    =	$('#level1_case_nature_id').val();
                    d.cli			            =	$('#cli').val();
                    d.district_id	            =	$('#district_id').val();
                    d.feedback_category         =	$('#feedback_category').val();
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
                $("#feedback_case_report_table_data_paginate").detach().appendTo('#custom_paginate');

            },
            columns: [
                // { data: 'call_type', name: 'call_type', searchable:false,orderable:false},
                { data: 'case_number', name: 'case_number', width:'12%',orderable:false },
                { data: 'time_id', name: 'time_id', width:'10%' },
                { data: 'caller_feedback', name: 'caller_feedback'},
                { data: 'caller_feedback_modify_at', name: 'caller_feedback_modify_at'},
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
                { data: 'reopen_count', name: 'reopen_count' , visible:false},
                { data: 'first_dispatch_time', name: 'first_dispatch_time' , visible:false},
                { data: 'first_arrival_time', name: 'first_arrival_time', visible:false },
                { data: 'feedback_time', name: 'feedback_time', visible:false },
                { data: 'response_time', name: 'response_time', visible:false },
                { data: 'response_level', name: 'response_level',orderable:false },
                { data: 'breach', name: 'breach',orderable:false },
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

            if(validateForm())
            {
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
            }
            else
            {
                alert(errors);
            }

            e.preventDefault();
        });


        $.ajaxSetup({headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}});

        function getDateTime()
        {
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
        });

        function reset_form(form_id)
        {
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

        function validateForm()
        {
            errors          = '';
            var date_start  = $('#date_start').val();
            var date_end    = $('#date_end').val();


            if(date_start == '' && date_end == '')
            {
                errors += "Please Provide Start date & End Date \n";
            }

            if(date_start == '' && date_end != '')
            {
                errors += "Please Provide Start date \n";
            }

            if(date_start != '' && date_end == '')
            {
                errors += "Please Provide End date \n";
            }

            if(date_start != '' && date_end != '')
            {
                date_start      = Date.parse(date_start) / 1000;
                date_end        = Date.parse(date_end) / 1000;

                if( (date_end - date_start) > (86400*15) )
                {
                    errors += "Date Range should be within 15 Days \n";
                }
            }

            if(errors.length > 0)
            {
                return false;
            }

            return true;
        }
         function export_report()
        {
            var date_start      =   $('#date_start').val();
            var date_end        =   $('#date_end').val();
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
            
            location.href = "{{url('/')}}/case_report/feedback_cases/export?" + $("#reportForm").serialize() + "&cols_vis=" + encodeURIComponent(JSON.stringify(visCols)) + "&sort_col=" + sortColumn + "&sort_dir=" + sortDir;
            
        }
    </script>
@endsection