@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{url('/')}}/css/c3.css"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/css/daterangepicker.css"/>
<link rel="stylesheet" type="text/css" href="{{ asset('css/dashboard_custom.css') }}"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/js/highcharts/highcharts.css"/>
    <script src="{{url('/')}}/js/d3.js"></script>
    <script src="{{url('/')}}/js/c3.js"></script>
    <script src="{{url('/')}}/assets/d3pie/d3pie.min.js"></script>
<script src="{{url('/')}}/js/daterangepicker.js"></script>
<script src="{{url('/')}}/js/moment.min.js"></script>

<script src="{{url('/')}}/js/highcharts/loader.js"></script>
<script src="{{url('/')}}/js/highcharts/highcharts.js"></script>
<script src="{{url('/')}}/js/highcharts/exporting.js"></script>
<script src="{{url('/')}}/js/highcharts/export-data.js"></script>
<script src="{{url('/')}}/js/highcharts/accessibility.js"></script>
@endsection

@section('content_section')

<div class="row pading-d">
    <form id="dashboard_form" name="dashboard_form">
        <div class="row">
        <div class="col-md-2">
            <div class="form-group">
                <div class="input-group">
                    <input type="text" class="form-control" id="reportrange" name='reportrange'
                    placeholder="Date range">
                    <div class="input-group-addon curtor-point"
                    ><i class="fa fa-caret-down"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class='form-control' name='region' id="region">
                    <option value=''>Select Region</option>
                    {{-- @foreach(getUserAssignedRegion(Auth::user()->id) as $t_key => $reg)
                    <option value="{{$reg->id}}">{{$reg->name}}</option>
                    @endforeach --}}
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class='form-control campus-select' placeholder="Select campus" name='campus[]' id="campus" multiple>
                    <option value=''>Select Campus</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class='form-control' name='complaint_type' id="complaint_type" >
                    <option value=''>Select Type</option>
                        @if(!empty($ticket_type ))
                        @foreach($ticket_type as $t_key => $type)
                        <option value="{{$type->id}}">{{$type->name}}</option>
                        @endforeach
                        @endif
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class='form-control select2' name='complaint_status'>
                    <option value=''>Select Ticket Status</option>
                    {{-- @foreach(getActiveStatus() as $t_key => $ticket_type)
                    <option value="{{$t_key}}">{{$ticket_type}}</option>
                    @endforeach --}}
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class='form-control select2' name='category'>
                    <option value=''>Select Ticket Category</option>
                    {{-- @foreach($categories as $c_key => $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach --}}
                </select>
            </div>
        </div>
        </div>
        <div class="row">
            <div class="col-md-2 col-lg-2">
                <div class="form-group">
                    {{-- <label>Ticket Flow</label> --}}
                    <select class='form-control' name='ticket_flow' id="ticket_flow">
                        <option value='all'>All</option>
                        <option value='external'>External</option>
                        <option value='internal'>Internal</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-lg-2">
                <div class="form-group">
                    <button type="button" id="updateDashBoard" class="btn btn-success pull-left" value="Update Graph"
                        ><i class="fa fa-search"></i> Search
                    </button>
                    {{--                    <button type="button" onclick="reset_form('dashboard_form');" style="margin-right: 5px;"--}}
                    {{--                            class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset--}}
                    {{--                    </button>--}}
                </div>
            </div>
        </div>
    </form>
</div>

<div class="row">

    <div id="status_counts">
    </div>
    <div class="col-lg-2 col-xs-6 col-md-2 d-t-tickets-w">
        <div class="small-box bg-aqua">
            <div class="inner d-t-tickets">
                <h3 id="mtd_tickets" class='dashboard_boxes'> - </h3>
                <p >Total Tickets</p>
            </div>
        </div>
    </div>

    {{--        <div class="col-lg-2 col-xs-6 col-md-2">--}}
        {{--            <div class="small-box bg-aqua">--}}
            {{--                <div class="inner" style="text-align: center; background-color: #b34857">--}}
                {{--                    <h3 id="today_tickets" class='dashboard_boxes'> - </h3>--}}
                {{--                    <p>Today Tickets</p>--}}
            {{--                </div>--}}
        {{--            </div>--}}
    {{--        </div>--}}

</div>

<div class="row">
    <div class="box box-primary">
        <div class="bo x-body">
            <div id="chart_div" class="d-f-height"></div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="box box-primary">
        <div class="bo x-body">
            <div id="chart_div2" class="d-f-height"></div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="box box-primary">
        <div class="bo x-body">
            <div id="chart_div3" class="d-f-height"></div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-md-12 col-xs-12 col-sm-12">
        <div id="count_by_region" class="d-f-height"></div>
        <div id="customLegend"></div>
    </div>

</div>
{{-- <div class="row">
    <div class="col-md-12 col-xs-12 col-sm-12">
        <div id="count_by_branch" class="d-f-height"></div>
        <div id="customLegend"></div>
    </div>

</div> --}}
<div id='png'></div>


<div class='row'>
    <br>
    <div class="col-md-6">
        <div class="box box-primary">
            {{--            <div class="box-header with-border">--}}
                {{--                <h3 class="box-title">Order Status Report (%)</h3>--}}
            {{--            </div>--}}
            <div class="box- body d-m-height">
                <div id="status_report_graph"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="box box-primary">

            {{--                <div class="box-body" style="min-height: 400px;">--}}
                {{--                    <div id="top_complaints"></div>--}}
            {{--                </div>--}}
            {{--                <div class="box-header with-border">--}}
                {{--                    <h3 class="box-title">Category Wise Report</h3>--}}
            {{--                </div>--}}
            <div class="box- body d-m-height">
                <div id="complaint_type_graph"></div>
            </div>
        </div>

    </div>
</div>


@endsection

@section('footer_scripts')
<script nonce="2726c7f26c">

        $(function(){
            $("#updateDashBoard").on('click', function(){
                updateDashBoard(this);
            })
        });
        $(function(){
            $(".curtor-point").on('click', function(){
                $("#reportrange").trigger("click");
            })
        });
        $(function(){
            $("#region").on('change', function(){
            ajaxGetOption(this , '{{route('escalation_matrix.ajax_get_campus_tickets')}}' ,'campus' );
            })
        });
    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }

    function appendDateParmas(url, date_range) {
        if (startDate) {
            url += "?date_range=" + encodeURIComponent(date_range);
        }
        return url;
    }

    function loadCounts() {
        $form = $("#dashboard_form").serialize();
        $("#status_counts").html("");
        $("#mtd_tickets").html("");
        $("#today_tickets").html("");
        $.ajax({
            url: "{{ route('dashboard.getCounts') }}",
            data: $form,
            dataType: 'json',
            success: function (result) {
                $("#status_counts").append(result.status_counts);
                $("#mtd_tickets").append(result.mtd_tickets);
                $("#today_tickets").append(result.today_tickets);
                    // $.each(result.status_counts, function (index, item) {
                    //     $("#" + item.complaint_status).text(item.counts);
                    //     if (item.complaint_status == 'In Progress' || item.complaint_status == 'in_progress') {
                    //         $("#in_progress").text(item.counts);
                    //     }
                    // })
                },
                error: function (e) {
                }
            });

           var url = '{{url("/")}}/dashboard/get_ticket_type_count?' + $form;
            $.get(url,
                function (data) {
                    data = JSON.parse(data);
                    Highcharts.chart('complaint_type_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie',
                        styledMode: true
                    },
                    title: {
                        text: 'Type Wise Tickets'
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.y}  ( {point.percentage:.2f}% )</b>'
                    },
                    accessibility: {
                        point: {
                            valueSuffix: '%'
                        }
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            colors: [
                                '#50B432',
                                '#ED561B',
                                '#24CBE5',
                                '#64E572',
                                '#FF9655',
                                '#FFF263',
                                '#6AF9C4',
                                '#50B432',
                                '#ED561B',
                                '#75df60',
                                '#b24ee5',
                            ],
                            cursor: 'pointer',
                            dataLabels: {
                                enabled: true,
                                format: '<b>{point.name}</b>:{point.y}  (  {point.percentage:.2f} %)'
                            }
                        }
                    },
                    series: [{
                        name: 'Complaint Status',
                        colorByPoint: true,
                        data: data
                    }]
                });


                }
                );

            var url = '{{url("/")}}/dashboard/get_order_status_graph_count?' + $form;
            $.get(url,
                function (data) {
                    data = JSON.parse(data);
                    Highcharts.chart('status_report_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie',
                        styledMode: true
                    },
                    title: {
                        text: 'Status wise Tickets'
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b>{point.y}  ( {point.percentage:.2f}% )</b>'
                    },
                    accessibility: {
                        point: {
                            valueSuffix: '%'
                        }
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            colors: [
                                '#58467e',
                                '#3c8dbc',
                                '#0d6631',
                                '#cfa40c',
                                '#696471',
                                '#24CBE5',
                                '#64E572',
                                '#FF9655',
                                '#6AF9C4',
                                '#50B432',
                                '#ED561B',
                                '#75df60',
                                '#b24ee5',
                            ],
                            cursor: 'pointer',
                            dataLabels: {
                                enabled: true,
                                format: '<b>{point.name}</b>:{point.y}  (  {point.percentage:.2f} %)'
                            }
                        }
                    },
                    series: [{
                        name: 'Complaint Status',
                        colorByPoint: true,
                        data: data
                    }]
                });
                }
                );
            /*end chart */
            var legendsStatus = {};
            /*start  chart*/
            var url = '{{url("/")}}/dashboard/get_ticket_status_region_count?' + $form;
            $.get(url,
                function (result) {
                    var data = JSON.parse(result);
                    var complaint_data = data.data;
                    var complaint_name = data.name;
                    var title = 'Status / Region wise Tickets';
                    var sub_title = "";

                    Highcharts.chart('count_by_region', {
                        chart: {
                            type: 'column',
                            styledMode: true,
                        },
                        credits: {
                            enabled: false
                        },
                        title: {
                            text: title
                        },
                        accessibility: {
                            announceNewData: {
                                enabled: true
                            }
                        },
                        xAxis: {
                            categories: complaint_name,
                            type: 'category'
                        },
                        yAxis: {
                            title: {
                                text: 'Total Count'
                            }
                        },
                        legend: {
                            enabled: false
                        },
                        plotOptions: {
                            series: {
                                borderWidth: 0,
                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y}'
                                }
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b>'
                        },
                        series:
                        [
                        {
                            name: sub_title,
                            colorByPoint: true,
                            data: complaint_data,
                        },
                        ],
                    });


                });
            /*end chart */
            /*start  chart*/
            var url = '{{url("/")}}/dashboard/get_ticket_date_count?' + $form;
            $.get(url,
                function (result) {
                    var data = JSON.parse(result);
                    var complaint_data = data.data;
                    var complaint_name = data.name;
                    var title = 'Day wise complaints';
                    var sub_title = "";

                    Highcharts.chart('chart_div', {
                        chart: {
                            type: 'column',
                            styledMode: true,
                        },
                        credits: {
                            enabled: false
                        },
                        title: {
                            text: title
                        },
                        accessibility: {
                            announceNewData: {
                                enabled: true
                            }
                        },
                        xAxis: {
                            categories: complaint_name,
                            type: 'category'
                        },
                        yAxis: {
                            title: {
                                text: 'Total Count'
                            }
                        },
                        legend: {
                            enabled: false
                        },
                        plotOptions: {
                            series: {
                                borderWidth: 0,
                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y}'
                                }
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b>'
                        },
                        series:
                        [
                        {
                            name: sub_title,
                            colorByPoint: true,
                            data: complaint_data,
                        },
                        ],
                    });


                });
            /*end chart */
            /*start  chart*/
            var url = '{{url("/")}}/dashboard/get_ticket_category_count?' + $form;
            $.get(url,
                function (result) {
                    var data = JSON.parse(result);
                    var complaint_data = data.data;
                    var complaint_name = data.name;
                    var title = 'Category wise complaints';
                    var sub_title = "";

                    Highcharts.chart('chart_div2', {
                        chart: {
                            type: 'column',
                            styledMode: true,
                        },
                        credits: {
                            enabled: false
                        },
                        title: {
                            text: title
                        },
                        accessibility: {
                            announceNewData: {
                                enabled: true
                            }
                        },
                        xAxis: {
                            categories: complaint_name,
                            type: 'category'
                        },
                        yAxis: {
                            title: {
                                text: 'Total Count'
                            }
                        },
                        legend: {
                            enabled: false
                        },
                        plotOptions: {
                            series: {
                                borderWidth: 0,
                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y}'
                                }
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b>'
                        },
                        series:
                        [
                        {
                            name: sub_title,
                            colorByPoint: true,
                            data: complaint_data,
                        },
                        ],
                    });


                });
            /*end chart */
             /*start  chart*/
            var url = '{{url("/")}}/dashboard/get_ticket_branch_count?' + $form;
            $.get(url,
                function (result) {
                    var data = JSON.parse(result);
                    var complaint_data = data.data;
                    var complaint_name = data.name;
                    var title = 'Branch wise complaints';
                    var sub_title = "";

                    Highcharts.chart('chart_div3', {
                        chart: {
                            type: 'bar',
                            styledMode: true,
                        },
                        credits: {
                            enabled: false
                        },
                        title: {
                            text: title
                        },
                        accessibility: {
                            announceNewData: {
                                enabled: true
                            }
                        },
                        xAxis: {
                            categories: complaint_name,
                            type: 'category'
                        },
                        yAxis: {
                            title: {
                                text: 'Total Count'
                            }
                        },
                        legend: {
                            enabled: false
                        },
                        plotOptions: {
                            series: {
                                borderWidth: 0,
                                dataLabels: {
                                    enabled: true,
                                    format: '{point.y}'
                                }
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b>'
                        },
                        series:
                        [
                        {
                            name: sub_title,
                            colorByPoint: true,
                            data: complaint_data,
                        },
                        ],
                    });


                });
            /*end chart */
             /*start  chart*/
            // var url = '{{url("/")}}/dashboard/get_ticket_status_count?' + $form;
            // $.get(url,
            //     function (result) {
            //         var data = JSON.parse(result);
            //         var complaint_data = data.data;
            //         var complaint_name = data.name;
            //         var title = 'Status / Branch wise Tickets';
            //         var sub_title = "Status";

            //         Highcharts.chart('count_by_branch', {
            //             chart: {
            //                 type: 'column'
            //             },
            //             credits: {
            //                 enabled: false
            //             },
            //             title: {
            //                 text: title
            //             },
            //             accessibility: {
            //                 announceNewData: {
            //                     enabled: true
            //                 }
            //             },
            //             xAxis: {
            //                 categories: complaint_name,
            //                 type: 'category'
            //             },
            //             yAxis: {
            //                 title: {
            //                     text: 'Total Count'
            //                 }
            //             },
            //             legend: {
            //                 enabled: false
            //             },
            //             plotOptions: {
            //                 series: {
            //                     borderWidth: 0,
            //                     dataLabels: {
            //                         enabled: true,
            //                         format: '{point.y}'
            //                     }
            //                 }
            //             },
            //             tooltip: {
            //                 headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
            //                 pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b>'
            //             },
            //             series:
            //             [
            //             {
            //                 name: sub_title,
            //                 colorByPoint: true,
            //                 data: complaint_data,
            //             },
            //             ],
            //         });


            //     });
            /*end chart */
            /*start  chart*/
            //var url = '{{url("/")}}/dashboard/get_reasons_wise_count?' + $form;
            var url = "";
            $.get(url,
                function (data) {
                    return false;
                    var response = JSON.parse(data);
                    Highcharts.chart('top_complaints', {
                        chart: {
                            type: 'bar'
                        },
                        title: {
                            text: 'Reasons WIse Count'
                        },
                        xAxis: {
                            categories: response.categories
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Count'
                            }
                        },
                        legend: {
                            reversed: true
                        },
                        plotOptions: {
                            series: {
                                stacking: 'normal'
                            }
                        },
                        // exporting: {
                        //     menuItemDefinitions: {
                        //         label: {
                        //             onclick: function () {
                        //
                        //             },
                        //             text: 'Show label'
                        //         }
                        //     },
                        //     buttons: {
                        //         contextButton: {
                        //             menuItems: ['downloadPNG', 'downloadSVG', 'separator', 'label','printChart']
                        //         }
                        //     }
                        // },

                        series: [
                        {
                            name: 'Pending',
                            color: '#f16f75',
                            data: response.pending
                        },
                        {
                            name: 'In-Progress',
                            color: '#f3a817',
                            data: response.in_progress
                        },
                        {
                            name: 'Cancelled',
                            color: '#ED561B',
                            data: response.cancelled
                        },
                        {
                            name: 'Completed',
                            color: '#3d862d',
                            data: response.closed
                        },
                        ]
                    });
                }
                );
            /*end chart */


        }

        $(document).ready(
            function () {
                var start = moment("{{ date("Y-m-1",time()) }}");
                var end = moment();
                $('#reportrange').daterangepicker({
                    startDate: start,
                    endDate: end,
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    }
                }, cb);
                cb(start, end);
                loadCounts();
                $('#campus').select2({
                    theme: "bootstrap",
                    placeholder: "Select campus",
                    width: "100%",
                    templateSelection: iformat,
                    templateResult: iformat,
                    allowHtml: true
                });
            }
            );

        function updateDashBoard(obj) {
            
            $(".highcharts-data-table").html("");
            var check_date = $('#reportrange').val().split('-');
            var date_start = check_date[0];
            var date_end = check_date[1];
            var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);
            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));

            var exct_diff = Math.ceil(diffDays);
            if (exct_diff > 93) {
                alert('You cannot Fetch more then a 3 months data.');
                return false;
            }
            $(obj).prop('disabled', true);
            $(obj).html('Please Wait...');
            loadCounts();
            setTimeout(function() {
                $(obj).prop('disabled', false);
                $(obj).html('<i class="fa fa-search"></i> Search');
            }, 2000);
        }

        function reset_form(form_id) {

            $('#' + form_id)[0].reset();
            $('#' + form_id).find("select").val('').trigger('change');

            var start = moment();
            var end = moment();

            cb(start, end);

        }

    </script>

    <script type="text/javascript" nonce="2726c7f26c">

      

        function getCountAgainstIDs(dates, complaint_data, complaint_id) {
            var flate = [];
            if (dates.length > 0) {
                for (j = 0; j < dates.length; ++j) {
                    var datee = dates[j];
                    flate.push(complaint_data[datee][complaint_id]);
                }
            }
            return flate;
        }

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
    </script>

    @endsection
