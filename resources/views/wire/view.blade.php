
@extends('layouts.admin_template')

@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/css/c3.css"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/css/daterangepicker.css"/>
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
<style>
    .control-label{
        margin-top: 6px !important;
    }

    .fixtable tbody>tr>td{
        border: 1px solid #d0d0d0;
    }
    .fixtable.table>thead:first-child>tr:first-child>th {
        border: 1px solid #d0d0d0;
        font-size: 13px;
        padding: 10px 3px;
    }
    .fixtable tbody tr td {

    }
    .fixtable tbody tr td a{
        color: #444444 !important;
        font-size:12px;
    }
    .tablescrol{
        max-height: 400px;
        overflow-y: auto;
    }
    .fixtable.table-hover>tbody>tr:hover {
        background-color: #d2d9ff;
    }
</style>
<div class="row" style="padding: 10px">
    <form id="dashboard_form" name="dashboard_form">

        <div class="col-md-3">
            <div class="form-group">
                <div class="input-group">
                    <input type="text" class="form-control" id="reportrange" name='reportrange' placeholder="Date range">
                    <div class="input-group-addon" onclick='javascript:$("#reportrange").trigger("click")' style="cursor:pointer"><i class="fa fa-caret-down"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="campaign" class="col-md-3 control-label">Province</label>
                <div class="col-md-9">
                    <select name="province_id" id="province_id" class="form-control select2">
                        @if (isSuperAdmin()  || $checkRole =='auditor'){
                         <option value=''>All</option>
                        @endif
                        @if(count($province)>0)
                            @foreach($province  as $pro)
                                <option value='{{$pro->id}}'>{{$pro->name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="form-group">
                <label for="campaign" class="col-md-3 control-label">Call Type</label>
                <div class="col-md-9">
                    <select name="queue_type" id="queue_type" class="form-control select2">
                        <option value='' selected>All</option>
                        <option value='1'>Complaint</option>
                        <option value='2'>Inquiry</option>
{{--                        <option value='1'>WhatsApp</option>--}}
{{--                        <option value='2'>1166 Help Line</option>--}}
                    </select>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="form-group">
                <button type="button" class="btn btn-success pull-right" value="Update Graph" onclick="updateDashBoarad()"><i class="fa fa-search"></i> Search</button>
                <button type="button" onclick="reset_form('dashboard_form');" style="margin-right: 5px;"  class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset</button>
            </div>
        </div>
    </form>
</div>

<div class="row">
{{--    <div class="col-lg-2 col-xs-4" style="display: none">--}}
{{--        <div class="small-box bg-aqua">--}}
{{--            <div class="inner" style="text-align: center; background-color: #151f89">--}}
{{--                <h3 id="total_complaints" class='dashboard_boxes'> - </h3>--}}
{{--                <p>Total Complaints</p>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="col-lg-2 col-xs-4">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #b34857">
                <h3 id="today_complaints" class='dashboard_boxes'> - </h3>
                <p>Today Complaint</p>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #151f89">
                <h3 id="total_complaints" class='dashboard_boxes'> - </h3>
                <p>Total Complaints</p>
            </div>
        </div>
    </div>
    {{--mtd_counts--}}

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #58467e">
                <h3 id="pending" class='dashboard_boxes'> - </h3>
                <p>Pending</p>
            </div>
        </div>
    </div>

   <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #3c8dbc">
                <h3 id="in_progress" class='dashboard_boxes'> - </h3>
                <p>In Progress</p>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #0d6631">
                <h3 id="closed" class='dashboard_boxes'> - </h3>
                <p>Completed</p>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-xs-6">
            <div class="small-box bg-aqua">
                <div class="inner" style="text-align: center; background-color: #cfa40c">
                    <h3 id="cancelled" class='dashboard_boxes'> - </h3>
                    <p style="font-size: 11px">Cancelled</p>
                </div>
            </div>
        </div>
    {{-- <div class="col-lg-1 col-xs-6"></div> --}}
</div>

<div class="row">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Agent Wise Complaints/Inquiry</h3>
        </div>
        <div class="box-body">
            <div  id="chart_div" style="height: 480px;"></div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-md-6 col-xs-12 col-sm-12">
        <div id="count_by_province" style="height: 480px;"></div>
    </div>
    <div class="col-md-6 col-xs-12 col-sm-12">
        {{----}}
        <div id="complaint_type_graph"  style="min-height: 480px;"></div>
    </div>
</div>

<div id='png'></div>


<div class='row'>
    <br>
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Rating Wise (%)</h3>
            </div>
            <div class="box-body" style="min-height: 400px;">
                <div id="status_report_graph"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Queue Wise (Count By Province)</h3>
            </div>
            <div class="box-body" style="min-height: 400px;">
                <div id="top_complaints"></div>
            </div>
        </div>

    </div>
</div>

{{--    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">District Wise Cases</h3>
            </div>
            <div class="box-body" style="min-height: 320px;">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>District</th>
                            <th>Total</th>
                            <th>Accepted</th>
                            <th>Dispatched</th>
                            <th>Feedback</th>
                            <th>ReOpen</th>
                            <th>Closed</th>
                        </tr>
                    </thead>
                    <tbody id='top_5_dist'>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> --}}




{{-- <div class='row'>
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">District wise Cases Nature</h3>
            </div>
            <div class="box-body" style="min-height: 320px;">
                <div id="dist_category_graph"></div>
            </div>
        </div>
    </div>

</div> --}}

@endsection

@section('footer_scripts')
<script>
    $(document).ready(function () {
       // get_dashnotifications_by_ajax();

        /*highcharts-a11y-proxy-button*/

/*highcharts-data-table*/
        /*highcharts-data-table*/
    });
    // window.setInterval(function(){
    //      //$(".highcharts-data-table").html("");
    // }, 5000);

    pie = null;
    pie1 = null;
    var distStatusConf = {
        bindto: "#dist_status_graph",
        data: {
            json: null,
            keys: {
                x: 'District',
                //value: data.groups
                value: null
            },
            type: 'bar',
            colors: {
                Accepted: '#b34857',
                Dispatched: '#151f89',
                Feedback: '#58467e',
                Reopen: '#3c8dbc',
                Closed: '#0d6631',
            }
        },
        axis: {
            rotated: false, // horizontal bar chart
            x: {
                type: 'category'
            },
            y: {
                tick: {
                    format: function (d)
                    {
                        return (parseInt(d) == d) ? d : null;
                    }
                }
            }
        },
        tooltip: {
            contents: toolTipTotal
        },
        legend: {
            show: false
        },
        grid: {
            focus: {
                show: false
            }
        }

    };

    var distCatConf = {
        bindto: "#dist_category_graph",
        data: {
            json: null,
            keys: {
                x: 'District',
                value: null
            },
            type: 'bar'
        },
        axis: {
            rotated: false, // horizontal bar chart
            x: {
                type: 'category'   // this needed to load string x value
            },
            y: {
                tick: {
                    format: function (d)
                    {
                        return (parseInt(d) == d) ? d : null;
                    }
                }
            }
        },
        tooltip: {
            contents: toolTipTotal
        },
        legend: {
            show: false
        },
        grid: {
            focus: {
                show: false
            }
        }

    };

    function toolTipTotal(d, defaultTitleFormat, defaultValueFormat, color)
    {
        var out, row, total, x, _i, _len;
        total = 0;
        x = d[0].x;
        out = '<table class="c3-tooltip"><tbody><tr><th colspan="2">' + defaultTitleFormat(x) + '</th></tr>';

        for (_i = 0, _len = d.length; _i < _len; _i++)
        {
            row = d[_i];

            if (!row.value)
            {
                continue;
            }
            total += row.value;
            out += '<tr class="c3-tooltip-name-' + row.id + '"><td class="name">';
            out += '<span style="background-color:' + color(row.id) + '"></span>' + row.name + '</td>';
            out += '<td class="value">' + defaultValueFormat(row.value) + '</td></tr>';
        }

        out += '<tr class="c3-tooltip-name-total"><td class="name"><strong>Total</strong></td>';
        out += '<td class="value"><strong>' + defaultValueFormat(total) + '</strong></td></tr>';
        out += '</tbody></table>';

        return out;
    }

    function cb(start, end)
    {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }



    function appendDateParmas(url, date_range)
    {
        if (startDate)
        {
            url += "?date_range=" + encodeURIComponent(date_range);
        }

        return url;
    }

    function loadTopDist(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/dashboard/get_top_dist';

        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);

        $.get(url,
                function (data)
                {
                    var html = "";

                    for (var district in data)
                    {
                        var row = data[district];

                        html += "<tr>";
                        html += "<td>" + district + "</td>";
                        html += "<td>" + row.total + "</td>";
                        html += "<td>" + row.accepted + "</td>";
                        html += "<td>" + row.dispatched + "</td>";
                        html += "<td>" + row.feedback + "</td>";
                        html += "<td>" + row.reopen + "</td>";
                        html += "<td>" + row.closed + "</td>";
                        html += "</tr>";
                    }


                    $("#top_5_dist").html(html);
                });
    }

    function loadStatusCount(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/get_status_count';
        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);

        $.get(url,
                function (data)
                {
                    $("#accepted_cnt").html(data.accepted);
                    $("#dispatched_cnt").html(data.dispatched);
                    $("#feedback_cnt").html(data.feedback);
                    $("#closed_cnt").html(data.closed);
		            $("#reopen_cnt").html(data.reopen);
		            $("#total_complaints").html(data.total_complaints);
                });
    }

    function loadDistStatusCount(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/dashboard/get_dist_status_count';
        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);
        $.get(url,
                function (data)
                {
                    distStatusConf.data.json = data.data;
                    distStatusConf.data.keys.value = data.groups;
                    distStatusConf.data.groups = [data.groups];
                    chartDept = c3.generate(distStatusConf);
                });
    }

    function loadDistCatCount(date_range)
    {
        var url = '{{url("/")}}/dashboard/get_dist_cat_count';
        url = appendDateParmas(url, date_range);
        $.get(url,
                function (data)
                {
                    distCatConf.data.json = data.data;
                    distCatConf.data.keys.value = data.groups;
                    distCatConf.data.groups = [data.groups];
                    c3.generate(distCatConf);
                });
    }

    function loadCounts()
    {
        $form = $("#dashboard_form").serialize();
        $.ajax({
            url: "{{ route('dashboard.getCounts') }}",
            data: $form,
            dataType: 'json',
            success: function(result){
                $(".dashboard_boxes").text("-");
                $("#today_complaints").text(result.today_complaints);
                $("#mtd_counts").text(result.mtd_complaints);
                $("#total_complaints").html(result.total_complaints);

                $.each(result.status_counts, function(index,item){
                    $("#"+item.complaint_status).text(item.counts);
                    if(item.complaint_status == 'In Progress' || item.complaint_status == 'in_progress'){
                        $("#in_progress").text(item.counts);
                    }
                })
            },
            error: function(e)
            {
                
            }
        });
        var url = '{{url("/")}}/dashboard/get_complaint_type_count?' + $form;
        $.get(url,
            function (data)
            {
                data = JSON.parse(data);
                Highcharts.chart('complaint_type_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: 'Campaign Wise Chart'
                    },
                    credits: {
                        enabled: false
                    },
                    tooltip: {
                        pointFormat: '{series.name}: <b> {point.y}  ( {point.percentage:.2f}%)</b>'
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
                                '#DDDF00',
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
                                format: '<b>{point.name}</b>: {point.y}  ({point.percentage:.2f} % )'
                            }
                        }
                    },
                    series: [{
                        name: 'Complaints By Type',
                        colorByPoint: true,
                        data: data
                    }]
                });


            }
        );
        
        var url = '{{url("/")}}/dashboard/get_status_graph_count?' + $form;
        $.get(url,
            function (data)
            {
                data = JSON.parse(data);
                Highcharts.chart('status_report_graph', {
                    chart: {
                        plotBackgroundColor: null,
                        plotBorderWidth: null,
                        plotShadow: false,
                        type: 'pie'
                    },
                    title: {
                        text: ''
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
            /*end chart */


            /*start  chart*/
        var url = '{{url("/")}}/dashboard/get_complaint_province_count?' + $form;
        $.get(url,
            function (data)
            {
                height = $("#status_report_graph").offsetHeight;
                width = $("#status_report_graph").offsetWidth;
                data = JSON.parse(data);
                /*count_by_province*/
                Highcharts.chart('count_by_province', {
                    chart: {
                        type: 'column'
                    },
                    credits: {
                        enabled: false
                    },
                    title: {
                        text: 'Campaigns Wise'
                    },
                    accessibility: {
                        announceNewData: {
                            enabled: true
                        }
                    },
                    xAxis: {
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
                    series: [
                        {
                            name: "Count By Province",
                            colorByPoint: true,
                            data: data
                        }
                    ],
                });
            }
        );
            /*end chart */


        /*start  chart*/
        var url = '{{url("/")}}/dashboard/get_complaint_status_count_by_province?' + $form;
        $.get(url,
            function (data)
            {
                var response = JSON.parse(data);
                Highcharts.chart('top_complaints', {
                    chart: {
                        type: 'bar'
                    },
                    title: {
                        text: ''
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
                        data:  response.in_progress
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
            function ()
            {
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
                // $('#call_type').select2({
                //     theme: "bootstrap",
                //     width: "100%",
                //     templateSelection: iformat,
                //     templateResult: iformat,
                //     allowHtml: true
                //     ,placeholder: {
                //         id: '-1', // the value of the option
                //         text: 'Select Call Type'
                //     }
                // });

            }
    );


    function updateDashBoarad()
    {
        $(".highcharts-data-table").html("");
        var check_date	    =	$('#reportrange').val().split('-');
        var date_start = check_date[0];
        var date_end = check_date[1];
        var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
        var firstDate = new Date(date_start);
        var secondDate = new Date(date_end);
        var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay));

        var exct_diff = Math.ceil(diffDays );
        if (exct_diff  > 30) {
            alert('You cannot Fetch more then a 1 month data.');
            return false;
        }
        loadCounts();
        google_chart();
    }

    function reset_form(form_id) {

        $('#'+form_id)[0].reset();
        $('#'+form_id).find("select").val('').trigger('change');

        var start = moment();
        var end = moment();

        cb(start, end);

    }

</script>

<script type="text/javascript">
    google_chart();
   function google_chart() {
       google.charts.load('current', {'packages':['corechart']});
       google.charts.setOnLoadCallback(drawVisualization);
   }
    function drawVisualization() {

       var title = 'Day Wise Complaints';
        $form = $("#dashboard_form").serialize();
        var url = '{{url("/")}}/dashboard/get_complaint_date_count?' + $form;
        var ajaxData = $.ajax({
            url: url,
            dataType: "json",
            async: false
        }).responseText;
        var result = JSON.parse(ajaxData);
        var dates = result.dates;
        var complaints = result.complaints;
        var data_result = result.result;

        var flat = [];
        if(complaints.length>0){
            for (i = 0; i < complaints.length; ++i) {
                var get_count_complaint = getCountAgainstIDs( dates , data_result ,complaints[i]['id'] );
                flat.push(
                    {  name: complaints[i]['name'] , data: get_count_complaint }
                );
            }
        }
        Highcharts.chart('chart_div', {
            chart: {
                type: 'column'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: dates
            },
            credits: {
                enabled: false
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Total Count'
                },
                stackLabels: {
                    enabled: true,
                    style: {
                        fontWeight: 'bold',
                        color: ( // theme
                            Highcharts.defaultOptions.title.style &&
                            Highcharts.defaultOptions.title.style.color
                        ) || 'gray'
                    }
                }
            },
            tooltip: {
                headerFormat: '<b>{point.x}</b><br/>',
                pointFormat: '{series.name}: {point.y}<br/>Total: {point.stackTotal}'
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: true
                    }
                }
            },
            series:flat
        });
    }

    function getCountAgainstIDs( dates , complaint_data , complaint_id ) {
        var flate = [];
        if(dates.length>0){
            for (j = 0; j < dates.length; ++j) {
                var datee = dates[j];
                flate.push(complaint_data[datee][complaint_id]);
            }
        }
        return flate;
    }

    function drawVisualizationBKP() {
        $form = $("#dashboard_form").serialize();
        var url = '{{url("/")}}/dashboard/get_complaint_date_count?' + $form;
        var ajaxData = $.ajax({
            url: url,
            dataType: "json",
            async: false
        }).responseText;
        var result = JSON.parse(ajaxData);
        var dates = result.dates;
        var data_result = result.result;
        var i;
        var flat = [];
        if(dates.length>0){
            for (i = 0; i < dates.length; ++i) {
                flat.push(
                    [ dates[i] ,
                        data_result[dates[i]][1] ,
                        data_result[dates[i]][2],
                        data_result[dates[i]][3],
                        data_result[dates[i]][4],
                        data_result[dates[i]][5],
                        data_result[dates[i]][6],
                        data_result[dates[i]][7]
                    ]
                );
            }
        }else{
            flat.push(
                [ 'No Data Found' ,
                0 ,
                0,
                0,
                0,
                0,
                0,
                0
                ]
            );
        }
        var options = {
            chartArea: {
                height: '60%',
                width: '85%',
            },
            title : 'Day Wise Complaints',
            vAxis: {title: 'Count'},
            seriesType: 'bars',
            legend: { position: 'bottom', alignment: 'start' },
            width: 620,
            //series: {5: {type: 'line'}}
        };
        flat.unshift(
            ['Day', 'Shortage of PPEs', 'Shortage of N95 Masks', 'Shortage of Ventilators', 'Shortage of Beds', 'Too many patients', 'Security / safety of a doctor','Other'],
        );
        var data = google.visualization.arrayToDataTable(flat);
        var chart = new google.visualization.ComboChart(document.getElementById('chart_div'));
        google.visualization.events.addListener(chart, 'ready', function () {
            document.getElementById('png').innerHTML = '<img src="' + chart.getImageURI() + '">';
            document.getElementById('png').outerHTML = '<a href="' + chart.getImageURI() + '">Printable version</a>';
        });

        chart.draw(data, options);
    }

</script>

@endsection
