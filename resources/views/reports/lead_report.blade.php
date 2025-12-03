@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/colorbox.css') }}"/>
@endsection
@section('content')
    {{--<div class="row">--}}
    {{--<div class="col-md-12">--}}
    {{--<div class="alert alert-danger" style="display: none">--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    <form class="form-horizontal" method="post" id="reportForm" action="">
        <div id="div_report_filter">
            <div class="row">

                <div class="col-md-3">
                    <div class="form-group ">
                        <label class="col-md-4 control-label">Start Date</label>
                        <div class="col-md-8">
                            <input type="test" id='date_start' name='date_start' placeholder="" class='form-control'
                                   value="{{  date("Y-m-d 00:00") }}">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group ">
                        <label for="duration" class="col-md-4 control-label">End Date</label>
                        <div class="col-md-8">
                            <input type="text" id='date_end' name='date_end' placeholder='' class='form-control'
                                   value="{{  date("Y-m-d 23:59") }}">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group ">
                        <label for="queue" class="col-md-4 control-label">Queue</label>

                        <div class="col-md-8">
                            <select class='form-control select2' name='queue' id="queue" >
                                <option value=''>All</option>
                                @if(!empty($queue ))
                                @foreach($queue as $k => $v)
                                <option value="{{ $v }}">{{ $v }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group ">
                        <label for="disposition" class="col-md-4 control-label">Lead ID</label>

                        <div class="col-md-8">
                            <input type="text" id='lead_id' placeholder="Lead ID" name='lead_id' class='form-control'>
                        </div>
                    </div>
                </div>
                
            </div>


            <div class="row">
                <div class="col-md-12 pull-right">
                    <button type="button" class="btn btn-success pull-right" id="get_report"><i
                                class="fa fa-search"></i> Search
                    </button>
                    <button type="button" id="reset_form" class=" btn btn-primary pull-right mrgn-right"
                            class="btn btn-primary pull-right"><i class="fa fa-refresh"></i> Reset
                    </button>

                    <button type="button" id="export_report"
                        class="btn btn-primary pull-right mrgn-right"><i class="fa fa-download"></i> Export All
                    </button>

                </div>
            </div>

        </div>
        </div>
    </form>


    <div class="row lead-report-h-min">

        <div class="col-md-12 lead_report_min">
            <div class="lead_report_css">
                <table class="table table-bordered full-height" id="tableData">
                    <thead>
                    <th>Lead ID</th>
                    <th>Date & Time</th>
                    <th>Modify Time</th>
                    <th>Extension</th>
                    <th>Agent</th>
                    <th>Queue</th>
                    <th>Channel</th>
                    <th>Status</th>
                    <th>CLI</th>
                    <th>Call Type</th>
                    <th>City</th>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>CNIC</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Emp. ID</th>
                    <th>Contact Number</th>
                    <th>Other</th>
                    <th>Parent Name</th>
                    <th>Parent Type</th>
                    <th>Teacher Name</th>
                    <th>Class</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Region</th>
                    <th>Campus Name</th>
                    <th>Priority</th>
                    <th>CRO Comments</th>
                    
                    </thead>
                </table>
            </div>
            {{-- <div id="custom_paginate" class="pull-right"></div> --}}
        </div>
    </div>



@endsection

@section('footer_scripts')
    <script type="text/javascript" src="{{ asset("js/jquery.colorbox-min.js") }}"></script>

    <script type="text/javascript" nonce="2726c7f26c">


        $(function () {
            $.fn.dataTable.ext.errMode = 'none';
            $('#date_start').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
            $('#date_end').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
        });

         $(function(){
            $("#export_report").on('click', function(){
                export_report();
            })
        });
        $(function(){
            $("#reset_form").on('click', function(){
                reset_form('reportForm');
            })
        });
        $(function(){
                $("#get_report").on('click', function(){
                    get_report();
                })
            });
            function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }

        function reset_form(form_id) {

            $('#'+form_id)[0].reset();
            $('#'+form_id).find("select").val('').trigger('change');
        }
        function appendDateParmas(url, date_range) {
            if (startDate) {
                url += "?date_range=" + encodeURIComponent(date_range);
            }
            return url;
        }


        var table = $('#tableData').DataTable({
            responsive: false,
            processing: false,
            serverSide: true,
            searching: false,
            stateSave: false,
            autoWidth: false,
            pagingType: "full_numbers",
            pageLength: 30,
            //order: [[ "2" , "DESC" ]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text: '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'LeadReport-' + getDateTime(),
                    action: newexportaction
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'LeadReport-' + getDateTime(),
                    action: newexportaction,
                    exportOptions: {
                        modifier: {
                            // DataTables core
                            order: 'index',  // 'current', 'applied', 'index',  'original'
                            page: 'all',      // 'all',     'current'
                            search: 'applied'     // 'none',    'applied', 'removed'
                        }
                    }
                },
                // {
                //     extend: 'excelHtml5',
                //     text: '<i class="fa fa-file-excel-o"></i>&nbsp; Export All In Excel',
                //     title: 'LeadReport-' + getDateTime(),
                //     action: newexportaction
                // },
                {
                    extend: 'colvis'
                }
            ],
            ajax: {
                url: '{!! route('lead_report.fetch_lead') !!}',
                data: function (d) {
                    d.date_start = $('#date_start').val();
                    d.date_end = $('#date_end').val();
                    d.lead_id = $('#lead_id').val();
                    d.queue = $("select[name='queue']").val();
                    // d.lead_status   =	$('#lead_status').val();
                    // d.caller_name   =	$('#caller_name').val();
                    // d.cli			=	$('#cli').val();
                    // d.agent			=	$('#agent').val();
                }
            },
            "drawCallback": function (settings) {
                // ringBell();
                $(".lightbox").colorbox({
                    onClosed: function () {
                        window.location.reload();
                    }
                });

            },
            initComplete: function () {
                // $("#tableData_paginate").detach().appendTo('#custom_paginate');

            },
            columns: [
                {data: 'lead_id', name: 'lead_id', searchable: false, orderable: false},
                {data: 'time_id', name: 'time_id', width: '12%', orderable: false},
                {data: 'modify_time', name: 'modify_time', width: '12%', orderable: false},
                {data: 'extension', name: 'extension', width: '10%'},
                {data: 'agent', name: 'agent', width: '10%', orderable: true},
                {data: 'queue', name: 'queue', visible: true, width: '8%', orderable: false},
                {data: 'channel', name: 'channel', visible: true, width: '8%', orderable: false},
                {data: 'status', name: 'status', width: '8%', orderable: false},
                {data: 'cli', name: 'cli'},
                {data: 'call_type', name: 'call_type', visible: true, width: '8%', orderable: false},
                {data: 'city', name: 'city', width: '7%', orderable: false},

                {data: 'first_name', name: 'first_name', width: '7%', orderable: false},
                {data: 'field2', name: 'field2', width: '7%', orderable: false},
                {data: 'field3', name: 'field3', width: '7%', orderable: false},
                {data: 'email', name: 'email', width: '7%', orderable: false},
                {data: 'age', name: 'field3', width: '7%', orderable: false},
                {data: 'emp_id', name: 'emp_id', width: '7%', orderable: false},
                {data: 'contact_number', name: 'contact_number', width: '7%', orderable: false},
                {data: 'other', name: 'other', width: '7%', orderable: false},
                {data: 'field5', name: 'field5', width: '7%', orderable: false},
                {data: 'parent_type', name: 'parent_type', width: '7%', orderable: false},
                {data: 'field4', name: 'field4', width: '7%', orderable: false},
                {data: 'field1', name: 'field1', width: '7%', orderable: false},
                {data: 'type', name: 'type', width: '7%', orderable: false},
                {data: 'call_cate', name: 'call_cate', width: '7%', orderable: false},
                {data: 'region', name: 'region', width: '7%', orderable: false},
                {data: 'campus', name: 'campus', width: '7%', orderable: false},
                {data: 'priority_name', name: 'priority_name', width: '7%', orderable: false},


                {data: 'cro_comments', name: 'cro_comments', width: '15%', orderable: false},
                
                // { data: 'actions', name: 'actions', searchable: false, width:'8%'}
            ],
            // columnDefs: [
            //     {
            //         render: function (data, type, full, meta) {
            //             return "<div class='text-wrap'>" + data + "</div>";
            //         },
            //         targets: 12
            //     }
            //     ,
            //     {
            //         render: function (data, type, full, meta) {
            //             return "<div class='text-wrap'>" + data + "</div>";
            //         },
            //         targets: 0
            //     },
            //     {
            //         "targets": '_all',
            //         "createdCell": function (td, cellData, rowData, row, col) {
            //             $(td).css('padding', '2px');
            //             $(td).css('vertical-align','middle');
            //         }
            //     }
            // ]
        });


        function newexportaction(e, dt, button, config) {
            var self = this;
            var oldStart = dt.settings()[0]._iDisplayStart;
            dt.one('preXhr', function (e, s, data) {
                // Just this once, load all data from the server...
                data.start = 0;
                data.length = 2147483647;
                dt.one('preDraw', function (e, settings) {
                    // Call the original action function
                    if (button[0].className.indexOf('buttons-copy') >= 0) {
                        $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                        $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                        $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                        $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-print') >= 0) {
                        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                    }
                    dt.one('preXhr', function (e, s, data) {
                        // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                        // Set the property to what it was before exporting.
                        settings._iDisplayStart = oldStart;
                        data.start = oldStart;
                    });
                    // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                    setTimeout(dt.ajax.reload, 0);
                    // Prevent rendering of the full data to the DOM
                    return false;
                });
            });
            // Requery the server with the new one-time export settings
            dt.ajax.reload();
        };

        function get_report() {
            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);
            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));
            var exct_diff = Math.ceil(diffDays);
            if (exct_diff > 93) {
                alert('You cannot Fetch more then a 3 months data.');
                return false;
            }
            table.ajax.reload(null, false);
        }


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function getDateTime() {
            var now = new Date();
            var year = now.getFullYear();
            var month = now.getMonth() + 1;
            var day = now.getDate();
            var hour = now.getHours();
            var minute = now.getMinutes();
            var second = now.getSeconds();
            if (month.toString().length == 1) {
                month = '0' + month;
            }
            if (day.toString().length == 1) {
                day = '0' + day;
            }
            if (hour.toString().length == 1) {
                hour = '0' + hour;
            }
            if (minute.toString().length == 1) {
                minute = '0' + minute;
            }
            if (second.toString().length == 1) {
                second = '0' + second;
            }
            var dateTime = year + '-' + month + '-' + day + ' ' + hour + ':' + minute + ':' + second;
            return dateTime;
        }


        $('.buttons-excel, .buttons-csv,.buttons-pdf, .buttons-colvis').each(function () {
            $(this).removeClass('btn-default').addClass('btn btn-primary')
        });


        $(document).ready(function () {

            // $('#case_status').select2({
            //     theme: "bootstrap",
            //     width: "100%",
            //     templateSelection: iformat,
            //     templateResult: iformat,
            //     allowHtml: true
            //     ,placeholder: {
            //         id: '-1', // the value of the option
            //         text: 'Select Case Status'
            //     }
            // });
        });
        function export_report() {
            var date_start = $('#date_start').val();
            var date_end   = $('#date_end').val();
            
            var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);

            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));
            var exct_diff = Math.ceil(diffDays);
            if (exct_diff > 93) {
                alert('You cannot Export more then 3 months data.');
                return false;
            }

           location.href = "{{url('/')}}/lead_report/export?export=1&" + $("#reportForm").serialize() ;
        }

    </script>
@endsection
