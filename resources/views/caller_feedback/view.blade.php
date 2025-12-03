
@extends('layouts.admin_template')

@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/css/c3.css"/>
<link rel="stylesheet" type="text/css" href="{{url('/')}}/css/daterangepicker.css"/>
<script src="{{url('/')}}/js/d3.js"></script>
<script src="{{url('/')}}/js/c3.js"></script>
<script src="{{url('/')}}/js/daterangepicker.js"></script>
<script src="{{url('/')}}/js/moment.min.js"></script>
@endsection

@section('content_section')
<style>
    .control-label{
        margin-top: 6px !important;
    }
</style>
<div class="row" style="padding: 10px">
    <form id="dashboard_form" name="dashboard_form">

    <div class="col-md-3">
        <div class="form-group">
            <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; ">
                <i class="fa fa-calendar"></i>&nbsp;
                <span></span> <i class="fa fa-caret-down"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label for="campaign" class="col-md-2 control-label">Districts</label>
            <div class="col-md-10">
                <select name="district_id[]" id="district_id" multiple class="form-control select2">
                    @foreach($districts as $district)
                        <option value="{{$district->id}}">{{$district->name}}</option>
                    @endforeach

                </select>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="campaign" class="col-md-5 control-label">Case Nature</label>
            <div class="col-md-7">
                <select name="case_nature" id="case_nature" class="form-control">
		    <option value="">Select One</option>
                    @foreach($levelOneCaseNature as $nature)
                        <option value="{{$nature->id}}">{{$nature->level1_case_nature}}</option>
                    @endforeach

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

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #b34857">
                <h3 id="accepted_cnt"> - </h3>
                <p>Accepted</p>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #151f89">
                <h3 id="dispatched_cnt"> - </h3>
                <p>Dispatched</p>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #333333e3">
                <h3 id="feedback_cnt"> - </h3>
                <p>Feedback</p>
            </div>
        </div>
    </div>

   <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #3c8dbc">
                <h3 id="reopen_cnt"> - </h3>
                <p>ReOpen</p>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #0d6631">
                <h3 id="closed_cnt"> - </h3>
                <p>Closed</p>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-xs-6">
        <div class="small-box bg-aqua">
            <div class="inner" style="text-align: center; background-color: #0d6631">
                <h3 id="caller_feedback_cnt"> - </h3>
                <p>Caller Feedback</p>
            </div>
        </div>
    </div>
</div>

<div class='row'>
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">District wise Feedback</h3>
            </div>
            <div class="box-body" style="min-height: 350px;">
                <div id="dist_status_graph" ></div>
            </div>
        </div>
    </div>
</div>
<div class='row'>
    <div class="col-md-4">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Over All Feedback</h3>
            </div>
            <div class="box-body" style="min-height: 350px;">
                <div id="dist_closed_graph"></div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Category wise Feedback</h3>
            </div>
            <div class="box-body" style="min-height: 350px;">
                <div id="category_status_graph" ></div>
            </div>
        </div>
    </div>
</div>




{{--<div class='row'>--}}
    {{--<div class="col-md-12">--}}
        {{--<div class="box box-primary">--}}
            {{--<div class="box-header with-border">--}}
                {{--<h3 class="box-title">District wise Cases Nature</h3>--}}
            {{--</div>--}}
            {{--<div class="box-body" style="min-height: 320px;">--}}
                {{--<div id="dist_category_graph"></div>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}

{{--</div>--}}

@endsection

@section('footer_scripts')
<script>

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
                 Positive: '#b34857',
                 Negative: '#3c8dbc',
                 'Not-Responding': '#0d6631',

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

    var categoryStatusConf = {
        bindto: "#category_status_graph",

        data: {
            json: null,
            keys: {
                x: 'level1_case_nature',
                //value: data.groups
                value: null
            },
            type: 'bar',
            colors: {
                Positive: '#b34857',
                Negative: '#3c8dbc',
                'Not-Responding': '#0d6631',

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
     //category wise feedback end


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

    // $('#reportrange').on('apply.daterangepicker', function (ev, picker)
    // {
    //     var startDate = picker.startDate.format('YYYY-MM-DD');
    //     var endDate = picker.endDate.format('YYYY-MM-DD');
    //
    //     loadTopDist(startDate, endDate);
    //     loadStatusCount(startDate, endDate);
    //     loadDistStatusCount(startDate, endDate);
    //     loadDistCatCount(startDate, endDate);
    //     loadDistCount(startDate, endDate);
    // });

    function appendDateParmas(url, startDate, endDate, districtIds,caseNature)
    {
        if (startDate)
        {
            url += "?start_date=" + encodeURIComponent(startDate);
        }

        if (endDate)
        {
            url += "&end_date=" + encodeURIComponent(endDate);
        }
        if(districtIds)
        {
            url += "&district_id=" + encodeURIComponent(districtIds);
        }
        if(caseNature)
        {
            url += "&case_nature=" + encodeURIComponent(caseNature);
        }



        return url;
    }

    function loadTopDist(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/caller/feedback/get_top_dist';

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
        var url = '{{url("/")}}/caller/feedback/get_status_count';
        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);

        $.get(url,
                function (data)
                {
                    $("#accepted_cnt").html(data.accepted);
                    $("#dispatched_cnt").html(data.dispatched);
                    $("#feedback_cnt").html(data.feedback);
                    $("#closed_cnt").html(data.closed);
                    $("#caller_feedback_cnt").html(data.caller_feedback);
                    $("#reopen_cnt").html(data.reopen);
                });
    }

    function loadDistStatusCount(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/caller/feedback/get_dist_status_count';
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
    //category wise feedback
    function loadCategoryStatusCount(startDate, endDate, districtIds,caseNature)
    {
        var url = '{{url("/")}}/caller/feedback/get_category_status_count';
        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);
        $.get(url,
            function (data)
            {
                categoryStatusConf.data.json = data.data;
                categoryStatusConf.data.keys.value = data.groups;
                categoryStatusConf.data.groups = [data.groups];
                chartDept = c3.generate(categoryStatusConf);
            });
    }
    //category wise feedback end


    function loadDistCount(startDate, endDate, districtIds,caseNature)
    {

        var url = '{{url("/")}}/caller/feedback/get_dist_count';
        url = appendDateParmas(url, startDate, endDate, districtIds,caseNature);
        $.get(url,
                function (data)
                {
                    var chartConfig = {
                        bindto: '#dist_closed_graph',
                        data: {
                            json: data,
                            type: 'pie',
                            mimeType: 'json'
                        },
                        legend: {
                            show: false
                        },
                        tooltip: {
                            format: {
                                value: function (value, ratio, id, index)
                                {
                                    return value;
                                }
                            }
                        },
                        pie: {
                            label: {
                                format: function (value, ratio, id)
                                {
                                    return value;
                                }
                            }
                        }

                    };
                    chartExtNotUsed = c3.generate(chartConfig);
                });
    }

    $(document).ready(
            function ()
            {
                var start = moment();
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

                loadTopDist();
                loadCategoryStatusCount();
                loadStatusCount();
                loadDistStatusCount();
                loadDistCount();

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

            }
    );


    function updateDashBoarad()
    {
        var drp = $('#reportrange span').html();
        var parts = drp.split("-");
        var startDate = parts[0];
        var endDate = parts[1];
        var districtIds = $("#district_id").val();
        var caseNature = $("#case_nature").val();




        loadDistCount(startDate, endDate, districtIds,caseNature);
        loadTopDist(startDate, endDate, districtIds,caseNature);
        loadCategoryStatusCount(startDate, endDate, districtIds,caseNature);
        loadStatusCount(startDate, endDate, districtIds,caseNature);
        loadDistStatusCount(startDate, endDate, districtIds,caseNature);
    }

    function reset_form(form_id) {

        $('#'+form_id)[0].reset();
        $('#'+form_id).find("select").val('').trigger('change');

        var start = moment();
        var end = moment();

        cb(start, end);

    }
</script>
@endsection
