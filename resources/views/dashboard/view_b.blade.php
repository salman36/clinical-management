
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

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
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
                {{--        <div class="col-md-3">--}}
                {{--            <div class="form-group">--}}
                {{--                <div class="input-group">--}}
                {{--                    <label>Queue</label>--}}

                {{--                    <select class='form-control' name='queue_type'>--}}
                {{--                        <option value=''>All</option>--}}
                {{--                        <option value='1'>WhatsApp</option>--}}
                {{--                        <option value='2'>1166 Help Line</option>--}}
                {{--                    </select>--}}
                {{--                </div>--}}

                {{--            </div>--}}
                {{--        </div>--}}

                {{-- <div class="form-group">
                    <div class="input-group">
                      <input id="reportrange" type="text" name="date_range" id="" class="form-control" placeholder="" aria-describedby="helpId">
                      <span><i class="fa fa-caret-down"></i></span>
                    </div>   --}}
                {{-- <small id="helpId" class="text-muted">Help text</small> --}}
                {{-- </div> --}}
                {{-- <div class="form-group">
                    <div  style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; ">
                        <input name="" id="reportrange" class="form-control" type="button" value="">
                        <i class="fa fa-calendar"></i>&nbsp;
                        <span></span> <i class="fa fa-caret-down"></i>

                    </div>
                </div> --}}
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="campaign" class="col-md-3 control-label">Call Type</label>
                    <div class="col-md-9">
                        <select name="call_type" id="call_type" class="form-control select2">
                            <option value='' selected>All</option>
                            <option value='1'>WhatsApp</option>--}}
                            <option value='2'>1166 Help Line</option>

                        </select>

                    </div>
                </div>
            </div>

            {{-- <div class="col-md-4">
                <div class="form-group">
                    <label for="campaign" class="col-md-3 control-label">Call Type</label>
                    <div class="col-md-9">
                        <select name="call_type" id="call_type" class="form-control select2">
                            <option value='' selected>All</option>
                            <option value='complaint'>Complaint</option>
                            <option value='inquiry'>Inquiry</option>
                        </select>
                    </div>
                </div>
            </div> --}}

            <div class="col-md-2">
                <div class="form-group">
                    <button type="button" class="btn btn-success pull-right" value="Update Graph" onclick="updateDashBoarad()"><i class="fa fa-search"></i> Search</button>
                    <button type="button" onclick="reset_form('dashboard_form');" style="margin-right: 5px;"  class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset</button>
                </div>
            </div>

        </form>

    </div>

    <div class="row">
        <div class="col-lg-2 col-xs-6">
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
                    <h3 id="mtd_counts" class='dashboard_boxes'> - </h3>
                    <p>MTD Count</p>
                </div>
            </div>
        </div>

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
                    <p>Cancelled</p>
                </div>
            </div>
        </div>
        {{-- <div class="col-lg-1 col-xs-6"></div> --}}
    </div>

    {{-- <div class='row'>
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">District wise Case Status</h3>
                </div>
                <div class="box-body" style="min-height: 350px;">
                    <div id="dist_status_graph" ></div>
                </div>
            </div>
        </div>
    </div> --}}


    <div class='row'>
        <div class="col-md-12">
            <div id="chart_div" style="height: 580px;"></div>
        </div>

        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Complaint Type Report</h3>
                </div>
                <div class="box-body" style="min-height: 400px;">
                    <div id="complaint_type_graph"></div>
                </div>
            </div>
        </div>
        <br>

        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Status Report</h3>
                </div>
                <div class="box-body" style="min-height: 400px;">
                    <div id="status_report_graph"></div>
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
        })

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
            })


            var url = '{{url("/")}}/dashboard/get_complaint_type_count?' + $form;
            // url = appendDateParmas(url, $form);

            $.get(url,
                function (data)
                {
                    height = $("#complaint_type_graph").offsetHeight;
                    width = $("#complaint_type_graph").offsetWidth;
                    data = JSON.parse(data)
                    if (window.pie != null) {
                        window.pie.destroy();
                        window.pie = null;
                    }
                    window.pie = new d3pie("complaint_type_graph", {
                        size: {
                            canvasHeight: height,
                            canvasWidth: width,
                            pieInnerRadius: 0,
                            pieOuterRadius: null
                        },
                        legend: {
                            show: true
                        },
                        labels: {
                            inner: {
                                format: "value",
                                hideWhenLessThanPercentage: null
                            },
                            value: {
                                color: "#000000",
                                font: "arial",
                                fontSize: 12
                            }
                        },
                        data: {
                            sortOrder: "value-asc",
                            smallSegmentGrouping: {
                                enabled: true,
                                value: 2,
                                valueType: "percentage",
                                label: "Other"
                            },
                            "content": data
                        },
                        misc: {
                            canvasPadding: {
                                top: 5,
                                right: 5,
                                bottom: 5,
                                left: 50
                            },
                            pieCenterOffset: {
                                x: width,
                                y: height
                            },
                        }
                    });
                    // var chartConfig = {
                    // bindto: '#complaint_type_graph',
                    // data: {
                    //     json: data,
                    //     type: 'pie',
                    //     mimeType: 'json'
                    // },
                    // legend: {
                    //     show: true
                    // },
                    // tooltip: {
                    //     format: {
                    //         value: function (value, ratio, id, index)
                    //         {
                    //             return value;
                    //         }
                    //     }
                    // },
                    // pie: {
                    //     label: {
                    //         format: function (value, ratio, id)
                    //         {
                    //             return   value + " - " + Math.round(ratio*100)  + "%";
                    //         }
                    //     }
                    // }

                    // };
                    // chartExtNotUsed = c3.generate(chartConfig);
                }
            );

            var url = '{{url("/")}}/dashboard/get_status_graph_count?' + $form;
            $.get(url,
                function (data)
                {
                    height = $("#status_report_graph").offsetHeight;
                    width = $("#status_report_graph").offsetWidth;
                    data = JSON.parse(data)
                    if (window.pie1 != null) {
                        window.pie1.destroy();
                        window.pie1 = null;
                    }
                    window.pie1 = new d3pie("status_report_graph", {
                        legend: {
                            show: true
                        },
                        size: {
                            canvasHeight: height,
                            canvasWidth: width,
                            pieInnerRadius: 0,
                            pieOuterRadius: width
                        },
                        labels: {
                            outer: {
                                format: "label",
                                hideWhenLessThanPercentage: null,
                                pieDistance: 30
                            },
                            inner: {
                                format: "value",
                                hideWhenLessThanPercentage: null
                            },
                            value: {
                                color: "#000000",
                                font: "arial",
                                fontSize: 12
                            }
                        },
                        data: {
                            sortOrder: "value-asc",
                            smallSegmentGrouping: {
                                enabled: true,
                                value: 2,
                                valueType: "percentage",
                                label: "Other"
                            },
                            "content": data
                        },
                        misc: {
                            canvasPadding: {
                                top: 5,
                                right: 5,
                                bottom: 5,
                                left: 40
                            },
                            pieCenterOffset: {
                                x: width,
                                y: height
                            },
                        }
                    });



                    // var chartConfig = {
                    // bindto: '#status_report_graph',
                    // data: {
                    //     json: data,
                    //     type: 'pie',
                    //     mimeType: 'json',
                    //     labels: true,
                    // },
                    // legend: {
                    //     show: true
                    // },
                    // tooltip: {
                    //     format: {
                    //         value: function (value, ratio, id, index)
                    //         {
                    //             return value;
                    //         }
                    //     }
                    // },
                    // pie: {
                    //     label: {
                    //         show: true,
                    //         threshold: 1,
                    //         format: function (value, ratio, id)
                    //         {
                    //             return value + " - " + Math.round(ratio*100)  + "%";
                    //         }
                    //     }
                    // },
                    // onrendered: function() {
                    //     d3.selectAll(".c3-chart-arc text").each(function(v) {
                    //         var label = d3.select(this);
                    //         var pos = label.attr("transform").match(/-?\d+(\.\d+)?/g);

                    //         // pos[0] is x, pos[1] is y. Do some position changes and update value
                    //         label.attr("transform", "translate("+ pos[0] +","+ pos[1] +")");
                    //     });
                    // }

                    // };
                    // chartExtNotUsed = c3.generate(chartConfig);
                }
            );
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
            for (i = 0; i < dates.length; ++i) {
                console.log();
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
            var options = {
                title : 'Day wise Complaints',
                vAxis: {title: 'Count'},
                hAxis: {title: 'Dates'},
                seriesType: 'bars',
                //series: {5: {type: 'line'}}
            };
            flat.unshift(
                ['Day', 'Shortage of PPEs', 'Shortage of N95 Masks', 'Shortage of Ventilators', 'Shortage of Beds', 'Too many patients', 'Security / safety of a doctor','Other'],
            );
            var data = google.visualization.arrayToDataTable(flat);
            var chart = new google.visualization.ComboChart(document.getElementById('chart_div'));
            chart.draw(data, options);
        }

    </script>

@endsection
{{--
                // window.pie = new d3pie("complaint_type_graph", {
                //     size: {
                //         canvasHeight: height,
                //         canvasWidth: width,
                //         pieInnerRadius: 0,
                //         pieOuterRadius: 180
                //     },
                //     legend: {
                //         show: true
                //     },
                //     labels: {
                //         inner: {
                //             format: "value",
                //             hideWhenLessThanPercentage: null
                //         },
                //         value: {
                //             color: "#000000",
                //             font: "arial",
                //             fontSize: 10
                //         }
                //     },
                //     data: {
                //         sortOrder: "value-asc",
                //         smallSegmentGrouping: {
                //             enabled: true,
                //             value: 2,
                //             valueType: "percentage",
                //             label: "Other"
                //         },
                //         "content": data
                //     },
                //     misc: {
                //         canvasPadding: {
                //             top: 5,
                //             right: 5,
                //             bottom: 5,
                //             left: 50
                //         },
                //         pieCenterOffset: {
                //             x: width,
                //             y: height
                //         },
                //     }
                // });
                // var chartConfig = {
                // bindto: '#complaint_type_graph',
                // data: {
                //     json: data,
                //     type: 'pie',
                //     mimeType: 'json'
                // },
                // legend: {
                //     show: true
                // },
                // tooltip: {
                //     format: {
                //         value: function (value, ratio, id, index)
                //         {
                //             return value;
                //         }
                //     }
                // },
                // pie: {
                //     label: {
                //         format: function (value, ratio, id)
                //         {
                //             return   value + " - " + Math.round(ratio*100)  + "%";
                //         }
                //     }
                // }

                // };
                // chartExtNotUsed = c3.generate(chartConfig);--}}

{{--// window.pie1 = new d3pie("status_report_graph", {
                //     legend: {
                //         show: true
                //     },
                //     size: {
                //         canvasHeight: height,
                //         canvasWidth: width,
                //         pieInnerRadius: 0,
                //         pieOuterRadius: width
                //     },
                //     labels: {
                //         outer: {
                //             format: "label",
                //             hideWhenLessThanPercentage: null,
                //             pieDistance: 30
                //         },
                //         inner: {
                //             format: "value",
                //             hideWhenLessThanPercentage: null
                //         },
                //         value: {
                //             color: "#000000",
                //             font: "arial",
                //             fontSize: 12
                //         }
                //     },
                //     data: {
                //         sortOrder: "value-asc",
                //         // smallSegmentGrouping: {
                //         //     enabled: true,
                //         //     value: 2,
                //         //     valueType: "percentage",
                //         //     label: "Other"
                //         // },
                //         "content": data
                //     },
                //     misc: {
                //         canvasPadding: {
                //             top: 5,
                //             right: 5,
                //             bottom: 5,
                //             left: 40
                //         },
                //         pieCenterOffset: {
                //             x: width,
                //             y: height
                //         },
                //     }
                // });


                // var chartConfig = {
                // bindto: '#status_report_graph',
                // data: {
                //     json: data,
                //     type: 'pie',
                //     mimeType: 'json',
                //     labels: true,
                // },
                // legend: {
                //     show: true
                // },
                // tooltip: {
                //     format: {
                //         value: function (value, ratio, id, index)
                //         {
                //             return value;
                //         }
                //     }
                // },
                // pie: {
                //     label: {
                //         show: true,
                //         threshold: 1,
                //         format: function (value, ratio, id)
                //         {
                //             return value + " - " + Math.round(ratio*100)  + "%";
                //         }
                //     }
                // },
                // onrendered: function() {
                //     d3.selectAll(".c3-chart-arc text").each(function(v) {
                //         var label = d3.select(this);
                //         var pos = label.attr("transform").match(/-?\d+(\.\d+)?/g);

                //         // pos[0] is x, pos[1] is y. Do some position changes and update value
                //         label.attr("transform", "translate("+ pos[0] +","+ pos[1] +")");
                //     });
                // }

                // };
                // chartExtNotUsed = c3.generate(chartConfig);--}}