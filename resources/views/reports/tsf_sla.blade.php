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
    <form class="form-horizontal" method="post"  action="{{url('tsf_sla')}}">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-4">
                <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Client</label>

                    <div class="col-md-8">
                        <select name="client_name" id="client_name" class="select2 form-control" required>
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
                <div class="form-group {{ $errors->has('start_date') ? ' has-error' : '' }} required-field">
                    <label for="start_date" class="col-md-4 control-label">Start Date</label>

                    <div class="col-md-7">
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker2'>
                                <input id="start_date" type="text" class="form-control" name="datestart" value="<?=(isset($_REQUEST['start_date']) ? $_REQUEST['start_date'] : date("y-m-d 00:00:00") ) ?>" required/>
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

                    <div class="col-md-7">

                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker1'>

                                <input id="end_date" type="text" class="form-control" name="dateend" value="<?=(isset($_REQUEST['end_date']) ? $_REQUEST['end_date'] : date("y-m-d H:i:s",time()) ) ?>" required/>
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


        <div class="btn-toolbar">

            <button type="submit"  class="btn btn-success pull-right"><i class="fa fa-save"></i> Submit</button>
        </div>

    </form>

    <br>
    @if(isset($isDone))
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
            <div class="box-header with-border"></div>

           <ul class="nav nav-tabs tabs">
               {!!$txtTabs!!}
               <li  style="border: 1px solid grey;"><a href="#all"><span>Summary</span></a></li>
           </ul>

        </div>
        </div>
    </div>
    @endif
    @if(isset($isDone))
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">


                        <h3 colspan="3" align="center" id="selectedQueue"  height="30" style="font-weight: bold;font-size: 20px">
                        </h3>



                            <?PHP $incQueue = 0; ?>

                            @foreach ($aryTabContentsIds as $txtIds)
                                <div  id="{{ $txtIds }}"  class="tab_content">
                            <table cellpadding="1" cellspacing="1"  align="center" class="table table-bordered tsf_sla">

                                {!! $head_row !!}


                               <?PHP $pos = strpos($txtIds, 'Abandoned'); ?>

                                @if ($pos === false)
                                    <?=  str_replace("Array", "", $aryDisplayAnswered[$incQueue]); ?>
                                @else

                                    <?=   str_replace("Array", "", $aryDisplayUnAnswered[$incQueue++]); ?>
                                @endif
                            </table>
                                </div>
                                @endforeach

                                 <div id="all" class="tab_content">
                                    <table cellpadding="1" cellspacing="1"   align="center" class="table table-bordered tsf_sla">

                                        {!! $head_row_sla !!}
                                        <tr class="answeredCalls"><td  align="center"><b>Answered Calls</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>

                                        </tr>
                                        {!!  $txtDisplayAllAnswered !!}
                                        <tr class="abandonedCalls">
                                            <td  align="center" ><b>Abandoned Calls</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        {!!  $txtDisplayAllUnAnswered !!}
                                        {!!   $txtDisplayAllGrandTotalRow !!}

                                    </table>
                                </div>

            </div>
        </div>
    </div>
    @endif
@endsection

@section('footer_scripts')
    <script type="text/javascript">
        $(function () {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm:ss'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

	    $(".answeredCalls").html("<td colspan='16' align='center'><strong>Answered Calls</strong></td>");
	    $(".abandonedCalls").html("<td colspan='16' align='center'><strong>Abandoned Calls</strong></td>");
        });

        $('.tsf_sla').DataTable({
            dom: 'Bfrtip',
            "ordering": false,
            buttons: [
                {
                    extend: 'csvHtml5',
                    text: '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'TsfSlaReport'+ getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'TsfSlaReport'+ getDateTime()
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>&nbsp; PDF',
                    title: 'TsfSlaReport'+  getDateTime(),
                    orientation: 'landscape'
                }
            ]
        });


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
            var start_date=$("#start_date").val();
            var end_date=$("#end_date").val();
            var client_name=$("#client_name").val();
            if(client_name == '' ){
                alert('Please select Client');
                return false;
            }
            else if(start_date == '' ){
                alert('Please enter start date');
                return false;
            }else if(end_date == '' ){
                alert('Please enter end date');
                return false;
            }

            return true;
        }
    </script>
    <script type="text/javascript" src="{{ asset('js/tabs.js') }}"></script>
    <script type="text/javascript">
        tabs_init();
    </script>
@endsection
