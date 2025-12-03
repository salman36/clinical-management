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
                 @if (session('validSMS'))
                <div class="alert alert-success">
                    {{session('validSMS')}}
                </div>
            @endif
        </div>
        <div class="col-md-12">
                 @if (session('invalidSMS'))
                <div class="alert alert-danger">
                    {{session('invalidSMS')}}
                </div>
            @endif
        </div>
    </div>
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
    <form class="form-horizontal" method="post" onsubmit="return validation();" action="{{route("SmsSuite.save")}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('upload_file') ? ' has-error' : '' }} required-field">
                    <label for="upload_file" class="col-md-4 control-label">Upload File</label>

                    <div class="col-md-8" style="margin-top: 5px;">
                        <input type="file" value="" name="upload_file" id="upload_file">

                        @if ($errors->has('upload_file'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('upload_file') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                 <label for="sample_file" class="col-md-4 control-label">Sample Template</label>
                 <div class="col-md-8" style="margin-top: 5px;"><a href="{{ asset('/samples/uploadSMSTemplate.xlsx') }}">Upload Users
                            Template</a></div>
                 </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('sms_type') ? ' has-error' : '' }} required-field">
                    <label for="sample_file" class="col-md-4 control-label">SMS Type</label>
                     <div class="col-md-8">
                        <select name="sms_type" id="sms_type" class="select2 form-control">
                            <option value="">Select</option>

                            @foreach($smsType as $key=>$val)
                                <option value="{{ $key }}" @if( $key == old("sms_type",$sms_type) ) selected   @endif>{{ $val }}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('sms_type'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('sms_type') }}</strong>
                                </span>
                        @endif
                    </div>
                 </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('schedule_date') ? ' has-error' : '' }} required-field">
                    <label for="schedule_date" class="col-md-4 control-label">Schedule Date</label>

                    <div class="col-sm-7">
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker2'>
                                <input id="schedule_date" type="text" class="form-control" name="schedule_date"  value="<?=(old("schedule_date",$schedule_date)!="" ? old("schedule_date",$schedule_date) : date("y-m-d 00:00:00") ) ?>" required/>
                                <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>

                        @if ($errors->has('schedule_date'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('schedule_date') }}</strong>
						</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('client') ? ' has-error' : '' }} required-field">
                    <label for="client_id" class="col-md-4 control-label">Client</label>

                    <div class="col-md-8">
                        <select name="client" id="client" class="select2 form-control" onchange="getMaskByClient(this.value)">
                            <option value="">Select</option>

                            @foreach($clients as $key=>$val)
                                <option value="{{ $key }}" @if( $key == old("client",$client) ) selected   @endif>{{ $val }}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('client'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('client') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('mask') ? ' has-error' : '' }} required-field">
                    <label for="mask" class="col-md-4 control-label">Mask</label>

                    <div class="col-md-7">
                        <select name="mask" id="mask" class="select2 form-control">
                            <option value="">Select</option>
                        </select>

                        @if ($errors->has('mask'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('mask') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                 <div class="form-group {{ $errors->has('source') ? ' has-error' : '' }} required-field">
                     <label for="mask" class="col-md-4 control-label">SMS Source</label>

                    <div class="col-md-7">
                        <select name="source" id="source" class="select2 form-control">
                            @foreach($smssource as $key=>$val)
                                <option value="{{ $key }}" @if( $key ==  old("source",$source) ) selected   @endif>{{ $val }}</option>
                            @endforeach
                        </select>

                        @if ($errors->has('source'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('source') }}</strong>
                                </span>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-11">
                <label for="note" class="col-md-12 control-label"><i>Note: To write sms in Urdu, Please click on this link <a href="https://www.google.com/intl/ur/inputtools/try/" target="_blank">Write Urdu SMS</a> and then copy and paste the text in text area</i></label>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group {{ $errors->has('sms_body') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12">
                         <textarea class="form-control comments" rows="" cols="" name="sms_body" id="sms_body"
                                  onkeyup="countCharacter(this.value.length)"><?php echo $records["sms_body"] ?>{{old("sms_body",$sms_body)}}</textarea>


                        @if ($errors->has('sms_body'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('sms_body') }}</strong>
                                </span>
                        @endif
                    </div>

                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-6">
                <label for="character_count" class="col-md-4 control-label">Character Count</label>
                <div for="character_count_value" class="col-md-8 control-label" id="chr_count"  style="text-align: left">0</div>

            </div>
             <div class="col-md-6">
                <label for="mask" class="col-md-4 control-label">SMS Count</label>
                <div for="mask" class="col-md-8 control-label" id="sms_count" style="text-align: left">1</div>
                    <input type="hidden" name="sms_char" id="sms_char" value="{{old("sms_char",$sms_char)}}">
                    <input type="hidden" name="sms_no" id="sms_no" value="{{old("sms_no",$sms_no)}}">
            </div>
        </div>

        <div class="btn-toolbar">

            <button type="submit"   class="btn btn-success pull-right"><i class="fa fa-save"></i> Preview</button>
        </div>

    </form>
    <div class="row">
        <div class="col-md-12">
            <label for="Procedure">Procedure</label>
            <ul style="list-style: circle; font-size: 12px">
                <li><strong>Important : First send SMS to your own number and verify that correct text is being sent, especially in case of Urdu Text</strong></li>
                <li>Download sample template and add numbers list in there.</li>
                <li>Upload the excel file.</li>
                <li>Select message type [ for English Text select English, for Urdu text select Urdu ].</li>
                <li>Select Schedule Time [ time on which SMS will be sent ].</li>
                <li>Select Client.</li>
                <li>Select mask [ for Indus mask will be 4473 if not provided].</li>
                <li>Hit Preview and then confirm button to broadcast SMS.</li>
                <li>After Previewing SMS, click on Proceed button to schedule SMS.</li>

            </ul>

        </div>
    </div>


@endsection

@section('footer_scripts')

    <script type="text/javascript">
        countCharacter($('#sms_body').val().length);

        var client  = '{{old("client",$client)}}';
        var mask    = '{{old("mask",$mask)}}';

        if(client!="" && mask=="")
        {
            getMaskByClient(client);
        }
        if(client!="" && mask!="")
        {
             getMaskByClient(client,mask);
        }

        $(function () {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });
         $("#sms_type").change(function () {
            if ($("#sms_type").val() == 'sms_urdu') {
                $('#sms_body').css('direction', 'RTL');
            } else {
                $('#sms_body').css('direction', 'ltr');
            }
            countCharacter($('#sms_body').val().length);
        });


        function countCharacter(len)
        {
            $('#chr_count').html('<strong>' + len + '</strong>');
            $('#sms_char').val(len);
            $('#sms_count').html('<strong>1</strong>');
            $('#sms_no').val('1');
            if (parseInt(len) > 70) {

                //val.value = val.value.substring(0, 500);
                if ($("#sms_type").val() == 'sms_urdu') {
                    var sms_count = Math.ceil(parseInt(len) / 70);
                } else {

                    var sms_count = Math.ceil(parseInt(len) / 160);
                }

                $('#sms_count').html('<strong>' + sms_count + '</strong>');
                $('#sms_no').val(sms_count);
            }
        }
        function getMaskByClient(client_id,mask){

            $("#mask").html("<option value=''>Loading...</option>");
            $.ajax({
                url: '{{ url('/') }}/sms_suite/getMask',
                type: 'get',
                data: {
                    client_id: client_id,
                    mask: mask
                },
                success: function (data) {
                    $("#mask").html(data);

                }
            });

        }
        function validation()
        {
//            if(document.getElementById("clients").value == '' )
//            {
//                alert('Please Select Client');
//                return false;
//            }
//            // else if(document.getElementById("queue").value == '' )
//            // {
//            //     alert('Please Select Campaign');
//            //     return false;
//            // }
//            else if(document.getElementById("date_start").value == '' )
//            {
//                alert('Please enter Start Date');
//                return false;
//            }
//            else if(document.getElementById("date_end").value == '' )
//            {
//                alert('Please enter End Date');
//                return false;
//            }
//
//            var startDate = parseNGetDate(document.getElementById("date_start").value);
//            var endDate = parseNGetDate(document.getElementById("date_end").value);
//
//            if(endDate.getTime() <= startDate.getTime())
//            {
//                alert("Start date should be less than End date");
//                return false;
//            }
            return true;
        }
    </script>


@endsection