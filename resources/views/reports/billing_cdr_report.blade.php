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
    <form class="form-horizontal" method="post" onsubmit="return validation();" action="{{url('billing_cdr_report')}}">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Client</label>

                    <div class="col-md-8">
                        <select name="client_name" id="clients" class="select2 form-control" required>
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
        </div>
        <div class="row">
        <div class="col-md-4">
            <div class="form-group {{ $errors->has('start_date') ? ' has-error' : '' }} required-field">
                <label for="start_date" class="col-md-4 control-label">Start Date</label>

                <div class="col-sm-7" style="margin-left: 15px">
                    <div class="form-group">
                        <div class='input-group date' id='datetimepicker2'>
                            <input id="date_start" type="text" class="form-control" name="start_date"  value="<?=(isset($_REQUEST['start_date']) ? $_REQUEST['start_date'] : date("y-m-d 00:00:00") ) ?>" required/>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                        </div>
                    </div>

                    @if ($errors->has('start_date'))
                        <span class="help-block">
                                    <strong>{{ $errors->first('start_date') }}</strong>
						</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group {{ $errors->has('end_date') ? ' has-error' : '' }} required-field">
                <label for="start_date" class="col-md-4 control-label">End Date</label>

                <div class="col-sm-7">

                    <div class="form-group">
                        <div class='input-group date' id='datetimepicker1'>

                            <input id="date_end" type="text" class="form-control" name="end_date" value="<?=(isset($_REQUEST['date_end']) ? $_REQUEST['date_end'] : date("y-m-d 23:59:59") ) ?>" required/>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                        </div>
                    </div>

                    @if ($errors->has('end_date'))
                        <span class="help-block">
                                    <strong>{{ $errors->first('end_date') }}</strong>
						</span>
                    @endif
                </div>
            </div>
        </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('call_type') ? ' has-error' : '' }} required-field">
                    <label for="call_type" class="col-md-4 control-label">Call Type</label>

                    <div class="col-md-8">
                        <select name="call_type" id="call_type" class="select2 form-control">
                            <option value="" <?=(isset($call_type) && $call_type == "INBOUND" ? "selected" : "" ) ?>>All</option>
                            <option value="INBOUND" <?=(isset($call_type) && $call_type == "INBOUND" ? "selected" : "" ) ?>>INBOUND</option>
                            <option value="OUTBOUND" <?=(isset($call_type) && $call_type == "OUTBOUND" ? "selected" : "" ) ?>>OUTBOUND</option>

                        </select>

                        @if ($errors->has('call_type'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('call_type') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group {{ $errors->has('prino') ? ' has-error' : '' }} required-field">
                    <label for="prino" class="col-md-4 control-label">PRI No</label>

                    <div class="col-md-8" style="margin-left: -15px">

                        <input id="prino" type="text" name="prino" value="<?= (isset($_REQUEST['pri']) ? $_REQUEST['pri'] : "" ); ?>" class="form-control"  />

                        @if ($errors->has('prino'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('prino') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>

        </div>


        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('group_by') ? ' has-error' : '' }} required-field">
                    <label for="group_by" class="col-md-4 control-label">Report Type</label>

                    <div class="col-md-8">
                        <select name="group_by" id="group_by" class="select2 form-control">
                            <option value="client_name,pri,did"  <?=(isset($_REQUEST['group_by']) && $_REQUEST['group_by'] == "client_name,pri,did" ? "selected" : "" ) ?>>Group By Client , PRI , DID</option>
                            <option value="did"  <?=(isset($_REQUEST['group_by']) && $_REQUEST['group_by'] == "did" ? "selected" : "" ) ?>>Group By DID</option>
                            <option value="" <?=(isset($_REQUEST['group_by']) && $_REQUEST['group_by'] == "" ? "selected" : "" ) ?>>Detail Report</option>

                        </select>

                        @if ($errors->has('group_by'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('group_by') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group {{ $errors->has('didno') ? ' has-error' : '' }} required-field">
                    <label for="did" class="col-md-4 control-label">DID No</label>

                    <div class="col-md-8" style="margin-left: -15px">

                        <input id="did" type="text" name="didno" value="<?= (isset($_REQUEST['did']) ? $_REQUEST['did'] : "" ); ?>" class="form-control"  />

                        @if ($errors->has('didno'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('didno') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <?php
            $dispositions = array(
                "ANSWER" => "ANSWER"
            ,  "ANSWERED" => "ANSWERED"
            ,  "BUSY" => "BUSY"
            ,  "CANCEL" => "CANCEL"
            ,  "CHANUNAVAIL" => "CHANUNAVAIL"
            ,  "CONGESTION" => "CONGESTION"
            ,  "FAILED" => "FAILED"
            ,  "INVALIDARGS" => "INVALIDARGS"
            ,  "NO ANSWER" => "NO ANSWER"
            ,  "NOANSWER" => "NOANSWER"
            );
            ?>
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Dispositions</label>

                    <div class="col-md-8">
                        <select name="dispositions[]" id="disposition" multiple="multiple" class="form-control">
                            <?php if(isset($dispositions) && count($dispositions) > 0 ) {
                            foreach( $dispositions as $dispositionKey => $dispositionValue ) {
                            ?>
                            <option value="<?php echo ($dispositionKey); ?>" <?= (isset($_REQUEST["dispositions"]) && in_array($dispositionValue,$_REQUEST["dispositions"]) ? " selected='selected' " : "" ); ?>><?php echo ($dispositionValue); ?></option>
                            <?php } } ?>

                        </select>

                        @if ($errors->has('client_id'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('client_name') }}</strong>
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
                <table id="billing_cdr_table" class="table table-bordered dataTable">
                    <thead>
                    @if(isset($data_without_grouby))
                    <tr bgcolor="#222d32" style="color: white;font-size: 9px;">

                        @if(isset($columns) && count($columns)>0)

                        @foreach($columns[0] as $key=>$column)
                            <td align="center"><strong>{{$column}}</strong></td>

                            @endforeach
                        @endif
                    </tr>
                        @else
                        <tr bgcolor="#222d32" style="color: white">

                            @if(isset($columns) && count($columns)>0)

                                @foreach($columns[0] as $key=>$column)
                                    <td align="center"><strong>{{$column}}</strong></td>

                                @endforeach
                            @endif
                        </tr>

                        @endif

                    </thead>
                    <tbody>
                @if(isset($data_without_grouby))
                    <?PHP $count=1 ?>
                    @foreach($data_without_grouby as $key=>$result)
                    <tr @if(($count%2)==0)   bgcolor="#d8e9f3"   @endif>
                        <td>{{$key+1}}</td>
                        <td>{{$result["calltime"]}}</td>
                        <td>{{$result["client_name"]}}</td>
                        <td>{{$result["campaign_name"]}}</td>
                        <td>{{$result["skill"]}}</td>
                        <td>{{$result["src"]}}</td>
                        <td>{{$result["dst"]}}</td>
                        <td>{{$result["pri"]}}</td>
                        <td>{{$result["did"]}}</td>
                        <td>{{$result["callid"]}}</td>
                        <td>{{$result["direction"]}}</td>
                        <td>{{$result["disposition"]}}</td>
                        <td>{{$result["vendor_name"]}}</td>
                        <td>{{$result["pulses"]}}</td>
                        <td>{{$result["cost"]}}</td>

                    </tr>
                        <?PHP $count++; ?>
                    @endforeach
                    <tr style="font-weight: bold;background: #eee">
                        <td colspan="13" align="center"><b>TOTAL</b>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td style="display: none;"></td>
                        <td >{{$grand_total_data[0]["g_pulses"]}}</td>
                        <td >{{$grand_total_data[0]["g_cost"]}}</td>

                    </tr>
                    @else
                    @if(isset($cdr_report_data))
                        <?PHP $count=1 ?>
                    @foreach($cdr_report_data as $cdr)
                        <tr @if(($count%2)==0)   bgcolor="#d8e9f3"   @endif>
                            @if(isset($cdr['client_name'])&&isset($cdr['groupwisekey']))
                            <td >{{$cdr['client_name']}}</td>
                            <td >{{$cdr['groupwisekey']}}</td>
                            @endif
                            <td >{{$cdr['did']}}</td>
                            <td >{{$cdr['pulses']}}</td>
                            <td >{{$cdr['cost']}}</td>
                            <td >{{$cdr['calls']}}</td>

                        </tr>

                        <?PHP $count++; ?>
                        @endforeach
                    @endif

                    @if(isset($grand_total_data))
                    @foreach($grand_total_data as $row)
                        <tr style="font-weight: bold;background: #eee">
                            @if(isset($row['row']))
                            <td  style="color: red"><b>{{$row['row']}}</b></td>
                                <td></td>
                            @endif
                            <td>{{$row['did']}}</td>
                            <td>{{$row['pulses']}}</td>
                            <td>{{$row['cost']}}</td>
                            <td>{{$row['calls']}}</td>

                        </tr>

                        @endforeach
                        @endif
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

        $('#billing_cdr_table').DataTable( {
            dom: 'Bfrtip',
            "ordering": false,
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'BillingCdrReport'+getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'BillingCdrReport'+getDateTime()
                },
                {
                    extend: 'pdfHtml5',
                    text:      '<i class="fa fa-file-pdf-o"></i>&nbsp; PDF',
                    title: 'BillingCdrReport'+getDateTime(),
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
            var slctClient = document.getElementById("clients").value;
            var dateStart = document.getElementById("date_start").value;
            var dateEnd = document.getElementById("date_end").value;
            var did = document.getElementById("did").value;
            var group_by = document.getElementById("group_by").value;

            //if date start is not entered
            if(dateStart == '')
            {
                alert("Please enter start date");
                return false;
            }

            //if date end is not entered
            if(dateEnd == '')
            {
                alert("Please enter end date");
                return false;
            }

            // if( group_by == "" && did == '' )
            // {
            //     alert("Please enter the did no");
            //     return false;
            // }

            startDate = parseNGetDate($("#date_start").val());
            endDate = parseNGetDate($("#date_end").val());

            if(endDate.getTime() <= startDate.getTime())
            {
                alert("Start date should be less than End date");
                return false;
            }

            return true;
        }

    </script>
    <script>
        var table=null;
        function ajax() {

            var start_date=$("#date_start").val();
            var end_date=$("#date_end").val();
            var client_name=$("#clients").val();
            var call_type=$("#call_type").val();
            var prino=$("#prino").val();
            var didno=$("#did").val();
            var groupby=$("#group_by").val();
            var disposition=$("#disposition").val();

            if(prino==''){
                prino=0;
            }
            if(didno==''){
                didno=0;
            }
            var queue="";
            // alert("start_date:"+start_date+"end_date:"+end_date+"client_name:"+client_name+"call_type:"+call_type
            //         +"prino:"+prino+"didno:"+didno+"groupby:"+groupby+"disposition:"+disposition);

            var url='http://127.0.0.1:8000/billing_cdr_report/ajax/' + start_date + '/' + end_date + '/' + client_name+
                    '/'+prino+'/'+didno+'/'+call_type+'/'+disposition+'/'+groupby;
        };
    </script>
@endsection