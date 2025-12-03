@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
@endsection
@section('top_form_buttons')
    <a class="btn btn-danger btn-sm pull-right" href="{{url('callcenter_reports')}}"><span><i class="fa fa-arrow-left"></i></span>&nbsp;Back</a>
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <form class="form-horizontal" method="post" onsubmit="return validation();" action="{{url('activity_report')}}">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Client</label>

                    <div class="col-md-8">
                        <select name="clients" id="clients" class="select2 form-control"    onchange="get_available_queue_session(this.value)" required>
                            <option value="">Select</option>

                            @foreach($clients as $client)
                                <option value="{{ $client->client_name }}" @if( $client->client_name == $clientID ) selected   @endif>{{ $client->client_name }}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('client_id'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('client_name') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('date_start') ? ' has-error' : '' }} required-field">
                    <label for="date_start" class="col-md-4 control-label">Start Date</label>

                    <div class="col-sm-7" style="margin-left: 15px">
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker2'>
                                <input id="date_start" type="text" class="form-control" name="date_start"  value="<?=(isset($_REQUEST['start_date']) ? $_REQUEST['start_date'] : date("y-m-d 00:00:00") ) ?>" required/>
                                <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>

                        @if ($errors->has('date_start'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('date_start') }}</strong>
						</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} required-field">
                    <label for="queue" class="col-md-4 control-label">Campaign</label>

                    <div class="col-md-8">
                        <select id="queue" name="queue"  class="select2 form-control">


                        </select>


                        @if ($errors->has('queue'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('queue') }}</strong>
                                </span>
                        @endif
                    </div>


                </div>

                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} required-field">
                    <label for="queue" class="col-md-4 control-label">SLA</label>

                    <div class="col-md-8">
                        <select id="sla" name="sla"  class="select2 form-control">
                            <option value="">---</option>

                            @for($i=5;$i<=60;$i=$i+5)
                                <option value="{{$i}}" @if( $slaID== $i ) selected   @endif>{{$i}} sec</option>

                                @endfor
                        </select>


                        @if ($errors->has('queue'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('queue') }}</strong>
                                </span>
                        @endif
                    </div>


                </div>

            </div>
            <div class="col-md-4">

                <div class="form-group {{ $errors->has('date_end') ? ' has-error' : '' }} required-field" style="margin-top: -10px">
                    <label for="date_end" class="col-md-4 control-label">End Date</label>

                    <div class="col-sm-7" style="margin-left: 15px;">

                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker1'>

                                <input id="date_end" type="text" class="form-control" name="date_end" value="<?=(isset($_REQUEST['date_end']) ? $_REQUEST['date_end'] : date("y-m-d 23:59:59") ) ?>" required/>
                                <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>

                        @if ($errors->has('date_end'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('date_end') }}</strong>
						</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>





        <div class="btn-toolbar">

            <button type="submit"   class="btn btn-success pull-right"><i class="fa fa-search"></i> Search</button>
        </div>

    </form>

    <br>

    @if(isset($reportsdata))

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="activity_table" class="table  table-bordered ">
                        <thead>
                        <tr bgcolor="#d8e9f3"><th colspan="14" style="font-weight: bold;text-align: center;font-size: 18px" >Activity Report</th></tr>
                        <tr bgcolor="#222d32"  style="color: white;font-size: 9px">
                            @foreach($columns as $column)
                                <th>{{$column}}</th>
                                @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($reportsdata as $rows)
                            <?PHP $count=1; ?>
                            @foreach($rows as $key=>$row)

                                @if($key=="Total")
                                <tfoot>
                                    <tr style="font-weight: bold;background-color: #eee">
                                       <td>{{$key}}</td>
                                        <td>{{$row['ansCalls']}}</td>
                                        <td>{{$row['abnCalls']}}</td>
                                        <td>{{$row['totalCalls']}}</td>
                                        <td>{{$row['avgWaitTime']}}</td>
                                        <td>{{$row['avgHandleTime']}}</td>
                                        <td>{{$row['ansGtEq20']}}</td>
                                        <td>{{$row['ansLtEq20']}}</td>
                                        <td>{{$row['sla']}}</td>
                                        <td>{{$row['abnGtEq20']}}</td>
                                        <td>{{$row['abnLtEq20']}}</td>
                                        <td>{{$row['abnPercentage']."%"}}</td>
                                        <td>{{$row['avgWrapUpTime']}}</td>
                                        <td>{{$row['avgTalkTime']}}</td>
                                    </tr>
                                </tfoot>
                                @else
                                    <tr @if(($count%2)==0)   bgcolor="#d8e9f3"   @endif>
                                        <td>{{$key}}</td>
                                        <td>{{$row['ansCalls']}}</td>
                                        <td>{{$row['abnCalls']}}</td>
                                        <td>{{$row['totalCalls']}}</td>
                                        <td>{{$row['avgWaitTime']}}</td>
                                        <td>{{$row['avgHandleTime']}}</td>
                                        <td>{{$row['ansGtEq20']}}</td>
                                        <td>{{$row['ansLtEq20']}}</td>
                                        <td>{{$row['sla']}}</td>
                                        <td>{{$row['abnGtEq20']}}</td>
                                        <td>{{$row['abnLtEq20']}}</td>
                                        <td>{{$row['abnPercentage']."%"}}</td>
                                        <td>{{$row['avgWrapUpTime']}}</td>
                                        <td>{{$row['avgTalkTime']}}</td>
                                    </tr>
                                @endif
                                <?PHP $count++ ?>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    @endif


@endsection

@section('footer_scripts')

    <script type="text/javascript">

        $(function () {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });
        $('#activity_table').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'ActivityReport'+getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'ActivityReport'+getDateTime()
                },
                {
                    extend: 'pdfHtml5',
                    text:      '<i class="fa fa-file-pdf-o"></i>&nbsp; PDF',
                    title: 'ActivityReport'+getDateTime(),
                    orientation:'landscape'
                }
            ]
        } );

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


        $('.buttons-excel, .buttons-csv,.buttons-pdf').each(function() {
            $(this).removeClass('btn-default').addClass('btn btn-primary')
        })
        function validation()
        {
            if(document.getElementById("clients").value == '' )
            {
                alert('Please Select Client');
                return false;
            }
            // else if(document.getElementById("queue").value == '' )
            // {
            //     alert('Please Select Campaign');
            //     return false;
            // }
            else if(document.getElementById("date_start").value == '' )
            {
                alert('Please enter Start Date');
                return false;
            }
            else if(document.getElementById("date_end").value == '' )
            {
                alert('Please enter End Date');
                return false;
            }

            var startDate = parseNGetDate(document.getElementById("date_start").value);
            var endDate = parseNGetDate(document.getElementById("date_end").value);

            if(endDate.getTime() <= startDate.getTime())
            {
                alert("Start date should be less than End date");
                return false;
            }
            return true;
        }
    </script>

    <script type="text/javascript">

        var client_id=document.getElementById("clients").value;
        if(client_id != null || client_id != ''){
            var campaignID={!! json_encode($campaignID,true) !!}
            $.ajax({
                type: "GET",
                url: '{{url('agent_session/fetchCompaigns/')}}/'+client_id,
                success: function (data) {
                    $('#queue').empty();
                    $('#queue').append('<option value="">All</option>');
                    for(var i = 0; i < data.length; i++) {
                        if(data[i].virtual_queue ==campaignID) {
                            $('#queue').append('<option value=' + data[i].virtual_queue + ' selected>' + data[i].virtual_queue + '</option>');
                        }else{
                            $('#queue').append('<option value=' + data[i].virtual_queue + ' >' + data[i].virtual_queue + '</option>');
                        }

                    }
                },
                dataType: "json"
            });
        }

        function get_available_queue_session(id) {


            $.ajax({
                type: "GET",
                url: '{{url('agent_session/fetchCompaigns/')}}/'+id,
                success: function (data) {
                    $('#queue').empty();
                    $('#queue').append('<option value="">All</option>');
                    for(var i = 0; i < data.length; i++) {

                        $('#queue').append('<option value='+data[i].virtual_queue+'   >'+data[i].virtual_queue+'</option>');
                    }
                },
                dataType: "json"
            });


        }

    </script>
@endsection