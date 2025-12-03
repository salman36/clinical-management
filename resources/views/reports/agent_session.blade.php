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
    <form class="form-horizontal" method="post" onsubmit="return validation();" action="{{url('agent_session')}}">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Client</label>

                    <div class="col-md-8">
                        <select name="clients" id="clients" class="select2 form-control" onchange="get_available_queue_session(this.value)" required>
                            <option value="">Select</option>

                            @foreach($clients as $client)
                                <option value="{{ $client->client_name }}" @if( $client->client_name == $clientID ) selected @endif>{{ $client->client_name }}</option>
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
                <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} required-field">
                    <label for="queue" class="col-md-4 control-label">Campaign</label>

                    <div class="col-md-8">
                        <select id="queues" name="queue"  onchange="get_campaign_members_wo_all(this.value);" class="select2 form-control" required>
                            <option value="">Select</option>



                        </select>

                        @if ($errors->has('queue'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('queue') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="form-group {{ $errors->has('member') ? ' has-error' : '' }} required-field">
                    <label for="member" class="col-md-4 control-label">Agents</label>

                    <div class="col-md-8">
                        <select id="member" name="member[]" multiple="multiple" class="form-control">


                        </select>
                        <br />
                        [<a href="javascript:selectAll()">Select All</a>]
                        [<a href="javascript:selectNone()">Select None</a>]
                        @if ($errors->has('member'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('member') }}</strong>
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

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table id="agent_session" class="table table-bordered dataTable">
                    @if(isset($table_data))
                    <thead>
                    <tr  bgcolor="#d8e9f3"><td colspan="7" style="text-align: center;font-weight: bold">Session Report</td></tr>
                        <tr bgcolor="#222d32"  style="color: white;font-size: 9px">



                            <th style="padding-bottom: 15px">Agent</th>
                            <th style="padding-bottom: 15px">Extension</th>
                            <th style="padding-bottom: 15px">Server IP</th>
                            <th style="padding-bottom: 15px">Login</th>
                            <th>
                                <table class="table table-bordered" style="margin-bottom: 0px">
                                    <thead>
                                    <tr bgcolor="#222d32"  style="color: white;font-size: 9px">
                                        <th style="width: 25%">Break Action</th>
                                        <th style="width: 25%">Break Start Time</th>
                                        <th style="width: 25%">Break End Time</th>
                                        <th style="width: 25%">Break Duration</th>
                                    <tr>
                                    <thead>
                                </table>
                            </th>
                            <th style="padding-bottom: 15px">Logout</th>
                            <th style="padding-bottom: 15px">Duration</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                    @if(isset($table_data))
                        <?PHP $count=1; ?>
                        @foreach($table_data as $row)
                            <tr @if(($count%2==0)) bgcolor="#d8e9f3"  @endif>
                            <td >{{$row["name"]}}</td>
                            <td >{{$row["extension"]}}</td>
                            <td >{{$row["ip"]}}</td>
                            <td >{{$row["login"]}}</td>
                            <td>
                                <table  class="table table-bordered">

                                    <tbody>

                                    @foreach($row["data"] as $result)
                                        <tr @if(($count%2==0)) bgcolor="#d8e9f3"  @endif>
                                            <td style="width: 25%">{{$result["action"]}}</td>
                                            <td style="width: 25%">{{$result["start"]}}</td>
                                            <td style="width: 25%">{{$result["end"]}}</td>
                                            <td style="width: 25%">{{$result["bDur"]}}</td>
                                        </tr>

                                    @endforeach

                                    </tbody>
                                </table>
                            </td>
                            <td>{{$row["logout"]}}</td>
                            <td >{{$row["duration"]}}</td>

                            </tr>
                            <?PHP $count++; ?>
                        @endforeach

                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('footer_scripts')

    <script type="text/javascript">
        $(function () {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });

        $('#agent_session').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'AgentSessionReport'+getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'AgentSessionReport'+getDateTime(),
                    exportOptions: {
                        stripHtml: true
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text:      '<i class="fa fa-file-pdf-o"></i>&nbsp; PDF',
                    title: 'AgentSessionReport'+getDateTime(),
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
            else if(document.getElementById("member").value == '' )
            {
                alert('Please select agent');
                return false;
            }
            else if(document.getElementById("queue").value == '' )
            {
                alert('Please Select Campaign');
                return false;
            }
            else if(document.getElementById("member").value == '' )
            {
                alert('Please Select Agent');
                return false;
            }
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

            startDate = parseNGetDate(document.getElementById("date_start").value);
            endDate = parseNGetDate(document.getElementById("date_end").value);

            if(endDate.getTime() <= startDate.getTime())
            {
                alert("Start date should be less than End date");
                return false;
            }
            return true;
        }
    </script>

    <script type="text/javascript">
        function selectAll()
        {
            slctMemeber = document.getElementById("member");

            for(i = 0; i < slctMemeber.options.length; i++)
            {
                slctMemeber.options[i].selected = true;
            }


        }
        function selectNone()
        {
            slctMemeber = document.getElementById("member");

            for(i = 0; i < slctMemeber.options.length; i++)
            {
                slctMemeber.options[i].selected = false;
            }


        }
        function membersData(id) {
            var memberID={!! json_encode($memberID,true) !!}
            $.ajax({
                type: "GET",
                url: '{{url('agent_session/fetchAgents/')}}/'+id,
                success: function (data) {
                    $('#member').empty();

                    for(var i = 0; i < data.length; i++) {
                        if (data[i].extension == memberID[i]) {
                            $('#member').append('<option value=' + data[i].extension + ' selected>' + data[i].full_name + '(' + data[i].extension + ')' + '</option>');

                        }else{
                            $('#member').append('<option value=' + data[i].extension + ' >' + data[i].full_name + '(' + data[i].extension + ')' + '</option>');
                        }
                    }
                },
                dataType: "json"
            });
        }


        function get_campaign_members_wo_all(id)
        {
           // $('member').update("<option value=''>Loading...</option>");
            $.ajax({
                type: "GET",
                url: '{{url('agent_session/fetchAgents/')}}/'+id,
                success: function (data) {
                    $('#member').empty();

                    for (var i = 0; i < data.length; i++) {

                        $('#member').append('<option value=' + data[i].extension + ' >' + data[i].full_name + '(' + data[i].extension + ')' + '</option>');

                    }

                },
                dataType: "json"
            });

        }

        var client_id=document.getElementById("clients").value;
        if(client_id != null || client_id != ''){
            var campaignID={!! json_encode($campaignID,true) !!}
            $.ajax({
                type: "GET",
                url: '{{url('agent_session/fetchCompaigns/')}}/'+client_id,
                success: function (data) {
                    $('#queues').empty();
                    for(var i = 0; i < data.length; i++) {
                        if(data[i].virtual_queue ==campaignID) {
                            $('#queues').append('<option value=' + data[i].virtual_queue + ' selected>' + data[i].virtual_queue + '</option>');
                            membersData(data[i].virtual_queue);
                        }else{
                            $('#queues').append('<option value=' + data[i].virtual_queue + ' >' + data[i].virtual_queue + '</option>');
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
                    $('#queues').empty();
                    $('#queues').append('<option value="" >Select</option>');
                    for(var i = 0; i < data.length; i++) {

                        $('#queues').append('<option value='+data[i].virtual_queue+' >'+data[i].virtual_queue+'</option>');
                    }
                },
                dataType: "json"
            });


        }
    </script>
@endsection