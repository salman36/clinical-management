@extends('layouts.admin_template')

@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
{{-- <link rel="stylesheet" type="text/css" href="{{url('/')}}/js/highcharts/highcharts.css"/> --}}
<style>
    .count-widget{
        cursor: pointer;
    }
</style>
<script src="{{url('/')}}/js/highcharts/highcharts.js"></script>
<script src="{{url('/')}}/js/highcharts/exporting.js"></script>
<script src="{{url('/')}}/js/highcharts/export-data.js"></script>
<script src="{{url('/')}}/js/highcharts/accessibility.js"></script>
@endsection
@section('top_form_buttons')
@endsection
@section('content')

<form id="reportForm">
    <input type="hidden" id="level_type" name="level_type" value="">
    <div class="row">
        <div class="col-md-12">

        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Date From</label>
                    <div class='input-group date' id='datetimepicker1'>
                        <input id="date_from" type="text" class="form-control" name="date_from"
                        value="<?php echo date("Y-m-d 00:00"); ?>" required/>
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 ">
                <div class="form-group">
                    <label>Date to</label>
                    <div class='input-group date' id='datetimepicker2'>
                        <input id="date_to" type="text" class="form-control" name="date_to"
                        value="<?php echo date("Y-m-d 23:59");?>" required/>
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label for="">Ticket ID</label>
                    <input type="text" name="id" id="id" class="form-control" placeholder=""
                    aria-describedby="helpId">
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label for="">Phone Number</label>
                    <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder=""
                    aria-describedby="helpId">
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Ticket Status</label>
                    <select class='form-control' name='complaint_status' id="complaint_status">
                        <option value=''>All</option>
                        @foreach(getActiveStatus() as $t_key => $status)
                        <option value="{{$t_key}}">{{$status}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
                <div class="col-md-3 col-lg-3">
                    <div class="form-group">
                        <label>Ticket Type</label>
                        <select class='form-control' name='complaint_type' id="complaint_type" >
                            <option value=''>Select</option>
                            @if(!empty($ticket_types))
                            @foreach($ticket_types as $t_key => $type)
                            <option value="{{$type->id}}">{{$type->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-lg-3">
                    <div class="form-group">
                        <label>Region</label>
                        <select class='form-control' name='region' id="region">
                            <option value=''>Select</option>
                            @foreach(getUserAssignedRegion(Auth::user()->id) as $t_key => $reg)
                            <option value="{{$reg->id}}">{{$reg->name}}</option>
                            @endforeach
                        </select>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 ">
                <div class="form-group">
                    <label>Campus Name</label>
                    <select class='form-control' name='campus[]' id="campus" multiple>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Ticket Flow</label>
                    <select class='form-control' name='ticket_flow' id="ticket_flow">
                        <option value='all'>All</option>
                        <option value='external'>External</option>
                        <option value='internal'>Internal</option>
                    </select>
                </div>
            </div>
            <div class="col-md-9 col-lg-9">
                <div class="btn-toolbar padding-float-right">
                    <button type="button" class="btn btn-success pull-right" id="submit"><i class="fa fa-search"></i> Apply
                        Filters
                    </button>
                    <button type="button" id="export_report"
                    class="btn btn-primary pull-right mrgn-right"><i class="fa fa-download"></i> Export All
                </button>
                </div>
            </div>
        </div>
    </div>
</form>
<div class="row"></div>
<div class="row">

    <div id="escalation_counts">
    </div>

</div>
<div class='row'>
    <br>
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box- body d-m-height">
                <div id="escalation_counts_graph"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box- body d-m-height">
                <div id="breach_unbreach_counts_graph"></div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="box box-primary">
        <div class="bo x-body">
            <div id="chart_div" class="d-f-height"></div>
        </div>
    </div>
</div>
<div class="pipeline_loader" id="loader_show">
    <img src="{{url('images/805.gif')}}" height="100px" width="100px" alt="Loading" height="42"
    width="42">
</div>
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive full-width" width="100%">
                <thead>
                    <tr>
                        <th>Ticket ID#</th>
                        <th>Lead ID#</th>
                        <th>Entry Date</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                        <th>Created by</th>
                        <th>City</th>
                        <th>Campus</th>
                        <th>Status</th>
                        <th>Date of Status Changed From Open State</th>
                        <th>Total Time it Took to Change the Status (Hrs)</th>
                        <th>Date of Status Changed To Resolved Open State</th>
                        <th>Total Time it Took to Change the Status to Resolve Statis (Hrs)</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection
@section('footer_scripts')
<script nonce="2726c7f26c">
    
    $(document).ready(function () {
        $('select').select2({
            theme: "bootstrap",
            width: "100%",
            templateSelection: iformat,
            templateResult: iformat,
            allowHtml: true
        });
        loadCounts();
        $('table').hide();
        get_esclation_wise_counts();
        get_breach_unbreach_counts();
        get_poc_region_counts();
    });

    function open_window($url) {
        $spec = 'titlebar=no,menubar=no,location=no,width=' + (screen.width - 20) + 'px,height=' + (screen.height - 20) + 'px,top=10,left=0';
        window.open($url, 'complaint_box', $spec);
    }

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

    // $(function() {
    $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
    $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
    // form = $('form');
    function _getData(){
        $('table').DataTable().destroy();
        $('table').DataTable({
            processing: false,
            serverSide: true,
            searching: false,
            stateSave: false,
            pagingType: "full_numbers",
            pageLength: 30,
        //order: [[ "2" , "DESC" ]],
        dom: 'Bfrtip',
        buttons: [
        {
            extend: 'csvHtml5',
            text: '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
            title: 'TicketResolutionReport-' + getDateTime(),
            action: newexportaction
        },
        {
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
            title: 'TicketResolutionReport-' + getDateTime(),
            action: newexportaction,
            exportOptions: {
                modifier: {
                        // DataTables core
                        order: 'index',  // 'current', 'applied', 'index',  'original'
                        page: 'all',      // 'all',    'current'
                        search: 'applied'     // 'none',    'applied', 'removed'
                    }
                }
            },
            // {
            //     extend: 'excelHtml5',
            //     text:      '<i class="fa fa-file-excel-o"></i>&nbsp;Export All In Excel',
            //     title: 'ComplaintReport-'+getDateTime(),
            //     action: newexportaction
            // },
            {
                extend: 'colvis'
            }
            ],
            ajax: {
                'url': '{!! route('ticket_resolution.ajax_data') !!}',
                'data': function (d) {
                    d.date_from = $("input[name='date_from']").val();
                    d.date_to = $("input[name='date_to']").val();
                    d.phone_number = $("input[name='phone_number']").val();
                    d.id = $("input[name='id']").val();
                    d.complaint_status = $("select[name='complaint_status']").val();
                    d.complaint_type = $("select[name='complaint_type']").val();
                    d.region = $("select[name='region']").val();
                    d.campus = $("select[name='campus[]']").val();
                    d.ticket_flow = $("select[name='ticket_flow']").val();
                    d.levelType = $("#level_type").val();
                    return d;
                }
            },
            columns: [
            {data: 'id', name: 'id'},
            {data: 'lead_id', name: 'lead_id'},
            {data: 'time_id', name: 'time_id'},
            {data: 'updated_at', name: 'updated_at'},
            {data: 'updated_by_name', name: 'updated_by_name'},
            {data: 'created_by_name', name: 'created_by_name'},
            {data: 'city', name: 'city'},
            {data: 'campus', name: 'campus'},
            {data: 'status', name: 'status'},
            {data: 'openstatus_modified_at', name: 'openstatus_modified_at'},
            {data: 'action_time_difference', name: 'action_time_difference'},
            {data: 'resolved_status_modified_at', name: 'resolved_status_modified_at'},
            {data: 'open_resolved_time_difference', name: 'open_resolved_time_difference'},
            ]
        });
    }

    $(document).on("click", ".count-widget", function(e){

        $('table').show();
        var levelType = $(this).attr('data-leveType');
        $("#level_type").val(levelType);
        _getData();
    });

    $("#submit").click(function (e) {
        
        $("#loader_show").show();
        var date_start = $('#date_from').val();
        var date_end = $('#date_to').val();
        var start_date_only =date_start.split(' ')[0];
        var end_date_only =date_end.split(' ')[0];
        if (start_date_only < '2022-10-17' || end_date_only < '2022-10-17') {
            alert('You cannot search before 17-Oct-2022 because this report was implemented from this date.');
            $("#loader_show").hide();
            return false;
        }
        var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        var firstDate = new Date(date_start);
        var secondDate = new Date(date_end);
        var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));

        var exct_diff = Math.ceil(diffDays);
        if (exct_diff > 93) {
            alert('You cannot Fetch more then a 3 months data.');
            $("#loader_show").hide();
            return false;
        }
        loadCounts();
        $('table').DataTable().destroy();
        $('table').hide();
        get_esclation_wise_counts();
        get_breach_unbreach_counts();
        get_poc_region_counts();
        // table.ajax.reload();
        $("#loader_show").hide();
        return false;
    });

    $(function(){
        $("#region").on('change', function(){
        ajaxGetOption(this , '{{route('escalation_matrix.ajax_get_campus_tickets')}}' ,'campus' );
        })
    });

    $(function(){
        $("#export_report").on('click', function(){
            export_report();
        })
        $(document).on('click','body .open_btn_class',function(){
            var short_name =$(this).attr("data-short_name");
                    var url =$(this).attr("data-url");
                    open_window(url);
        });

    });
            
    function ajaxGetOption(obj, url, append_id) {
        var selected_item = $(obj).val();
        console.log(selected_item);
        $("#loader_show").show();
        $('#' + append_id).append([]);
        $('#' + append_id).trigger('change');
        $.ajax({
            type: "POST",
            dataType: "html",
            url: url,
            data: {region: selected_item, "_token": "{{ csrf_token() }}"},
            success: function (result) {
                $('#' + append_id).html(result);
                $('#' + append_id).trigger('change');
                $("#loader_show").hide();
            }
        });
    }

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
    }

    function export_report() {

        var date_start = $('#date_from').val();
        var date_end = $('#date_to').val();

        var start_date_only =date_start.split(' ')[0];
        var end_date_only =date_end.split(' ')[0];
        if (start_date_only < '2022-10-17' || end_date_only < '2022-10-17') {
            alert('You cannot search before 17-Oct-2022 because this report was implemented from this date.');
            $("#loader_show").hide();
            return false;
        }
        var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        var firstDate = new Date(date_start);
        var secondDate = new Date(date_end);

        var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));
        var exct_diff = Math.ceil(diffDays);
        if (exct_diff > 93) {
            alert('You cannot Export more then 3 months data.');
            return false;
        }

        location.href = "{{url('/')}}/ticket_resolution/export?export=1&" + $("#reportForm").serialize();
    }

    function loadCounts() {
        
        $form = $("#reportForm").serialize();
        $("#escalation_counts").html("");
        $.ajax({
            url: "{{ route('ticket_resolution.getCounts') }}",
            data: $form,
            dataType: 'json',
            success: function (result) {
                $("#escalation_counts").append(result.escalation_wise_count);
            },
            error: function (e) {
            }
        });
    }

    function get_esclation_wise_counts(){

        $form = $("#reportForm").serialize();
        var url = '{{url("/")}}/ticket_resolution/escalation_level_counts?' + $form;
        $.get(url,
            function (data) {
                data = JSON.parse(data);
                Highcharts.chart('escalation_counts_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: 'Escalation Level Stats'
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                    },
                    accessibility: {
                        point: {
                        valueSuffix: '%'
                        }
                    },
                    plotOptions: {
                        pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                        }
                        }
                    },
                    series: [{
                        name: 'Brands',
                        colorByPoint: true,
                        data: data
                    }]
                });
            }
        );
    }

    function get_breach_unbreach_counts(){

        $form = $("#reportForm").serialize();
        var url = '{{url("/")}}/ticket_resolution/breach_unbreach_counts?' + $form;
        $.get(url,
            function (data) {
                data = JSON.parse(data);
                Highcharts.chart('breach_unbreach_counts_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: 'Resolved Breach Un-Breach Stats'
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                    },
                    accessibility: {
                        point: {
                        valueSuffix: '%'
                        }
                    },
                    plotOptions: {
                        pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                        }
                        }
                    },
                    series: [{
                        name: 'Brands',
                        colorByPoint: true,
                        data: data
                    }]
                });
            }
        );
    }
    function get_poc_region_counts(){

        $form = $("#reportForm").serialize();
        var url = '{{url("/")}}/ticket_resolution/get_poc_region_counts?' + $form;
        $.get(url,
            function (result) {
                var data = JSON.parse(result);
                var complaint_data = data.data;
                var complaint_name = data.regions;
                var title = 'Complaint Against POC vs Other Tickets';
                var sub_title = "";

                Highcharts.chart('chart_div', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: title
                    },
                    xAxis: {
                        categories: complaint_name
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: 'Total Count'
                        }
                    },
                    tooltip: {
                        pointFormat: '<span style="color:{series.color}">{series.name}</span>: <b>{point.y}</b> ({point.percentage:.0f}%)<br/>',
                        shared: true
                    },
                    plotOptions: {
                        column: {
                            stacking: 'percent'
                        }
                    },
                    series: complaint_data
                });
            }
        );
    }
</script>
@endsection