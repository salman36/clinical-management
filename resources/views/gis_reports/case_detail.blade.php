@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
@endsection

@section('top_form_buttons')
<?php
$enableFieldOnCaseStatus = "dispatching";
?>
@endsection
<style>
    .ms-container{
        display: table !important;
        margin: 0 auto;
    }
    .heading-style{
        background-color: #e1e1e1;
        padding: 5px 5px;
        text-align: center;
    }

</style>

@section('content')
    @if($lead->call_type=="Inbound")
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="form-group pull-right">
                                    <button class="btn btn-success btn-sm" onclick="play_recording('{{$lead->queue}}', '{{$lead->first_agent}}', '{{$lead->call_id}}', '{{$lead->cli}}', 'inbound'); return false;" style="margin-top: 5px;">Play Recording</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        @endif
    <form class="form-horizontal">
        {{ csrf_field() }}
        <div class="row">
             <div class="col-md-6">
                    <div class="form-group">
                        <label for="case_status" class="col-md-4 control-label">Case Number</label>

                        <div class="col-md-8">
                            <span class="form-control">{{$lead->case_number}}</span>
                        </div>
                    </div>
             </div>
            <div class="col-md-6">
                    <div class="form-group">
                        <label for="caller_name" class="col-md-4 control-label">Reporting Time</label>

                        <div class="col-md-8">
                             <span class="form-control">{{date("Y-m-d H:i:s",$lead->time_id)}}</span>
                        </div>
                    </div>
             </div>
        </div>
        <div class="row">
             <div class="col-md-6">
                    <div class="form-group">
                        <label for="case_status" class="col-md-4 control-label">Case Status</label>

                        <div class="col-md-8">
                            <span class="form-control">{{ucfirst($lead->case_status)}}</span>
                        </div>
                    </div>
             </div>
            <div class="col-md-6">
                    <div class="form-group">
                        <label for="caller_name" class="col-md-4 control-label">Dispatcher Name</label>

                        <div class="col-md-8">
                             <span class="form-control">{{ucfirst($lead->dispatch_by)}}</span>
                        </div>
                    </div>
             </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style"> Caller Demographic Section</h4>
            </div>
        </div>
        <div class="row"></div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Caller Name</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('caller_name',$lead->caller_name) }}"/>

                        @if ($errors->has('caller_name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('caller_name') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Gender</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('gender',$lead->gender) }}"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                    <label for="contact_number" class="col-md-4 control-label">Contact Number</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('cli',$lead->cli) }}"/>
                    </div>
                </div>
            </div>
             <div class="col-md-6">
               <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Caller Address</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('gender',$lead->address) }}"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                    <label for="caller_location" class="col-md-4 control-label">Caller Location</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('caller_location',$lead->caller_location) }}"/>
                    </div>
                </div>
            </div>
             <div class="col-md-6">
               <div class="form-group">
                    <label for="near_by_location" class="col-md-4 control-label">Near By Location</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('near_by_location',$lead->near_by_location) }}"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style"> Information/Complaint Section</h4>
            </div>
        </div>
        <div class="row">
             <div class="col-md-6">
                <div class="form-group">
                    <label for="District" class="col-md-4 control-label">District</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ old('district',$lead->district) }}"/>

                        @if ($errors->has('district'))
                            <span class="help-block">
                                <strong>{{ $errors->first('district') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('police_circle') ? ' has-error' : '' }} ">
                    <label for="police_circle" class="col-md-4 control-label">Police Circle</label>

                    <div class="col-md-8">
                        <select @if($lead->case_status==$enableFieldOnCaseStatus) name="police_circle" id="police_circle" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getPoliceStation(this.value)">
                            <option value="">Select Police Circle</option>
                             <?php

                                    $selectedPoliceCircle = old('police_circle',$lead->police_circle_id)!=""?old('police_circle',$lead->police_circle_id):"";
                             ?>

                            @foreach($police_cirlces as $row)
                               <?php
                                    $selected = "";
                                    if($row->id==$selectedPoliceCircle && $selectedPoliceCircle!="")
                                    {
                                         $selected  = "selected=selected";
                                    }

                               ?>
                                <option value="{{$row->id."_".$row->name}}" {{$selected}}>{{$row->name}}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('police_circle'))
                            <span class="help-block">
                                <strong>{{ $errors->first('police_circle') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
             <div class="col-md-6">
                <div class="form-group {{ $errors->has('police_station_id') ? ' has-error' : '' }} ">
                    <label for="police_station_id" class="col-md-4 control-label">Police Station</label>

                    <div class="col-md-8">
                       <select  @if($lead->case_status==$enableFieldOnCaseStatus) name="police_station_id" id="police_station_id" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getResources(this.value)">
                            <option value="">Select Police Station</option>
                             <?php

                                    $selectedPoliceStation = old('police_station_id',$lead->police_station_id)!=""?old('police_station_id',$lead->police_station_id):"";
                             ?>

                            @foreach($police_stations as $row)
                               <?php
                                    $selected = "";
                                    if($row->id==$selectedPoliceStation)
                                    {
                                         $selected  = "selected=selected";
                                    }

                               ?>
                                <option value="{{$row->id."_".$row->name}}" {{$selected}}>{{$row->name}}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('police_station_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('police_station_id') }}</strong>
                            </span>
                        @endif
                    </div>

                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('level1_case_nature') ? ' has-error' : '' }} ">
                    <label for="level1_case_nature" class="col-md-4 control-label">Main Case Nature</label>

                    <div class="col-md-8">
                       <select @if($lead->case_status==$enableFieldOnCaseStatus) name="level1_case_nature" id="level1_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif   class="form-control" onchange="getSubCaseNature(this.value)">
                            <option value="">Select Main Case Nature</option>
                             <?php

                                    $selectedlevel1_case_nature = old('level1_case_nature',$lead->level1_case_nature_id)!=""?old('level1_case_nature',$lead->level1_case_nature_id):"";
                             ?>

                            @foreach($main_case_nature as $row)
                               <?php
                                    $selected = "";
                                    if($row->id==$selectedlevel1_case_nature)
                                    {
                                         $selected  = "selected=selected";
                                    }

                               ?>
                                <option value="{{$row->id."_".$row->level1_case_nature}}" {{$selected}}>{{$row->level1_case_nature}}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('level1_case_nature'))
                            <span class="help-block">
                                <strong>{{ $errors->first('level1_case_nature') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('level2_case_nature') ? ' has-error' : '' }} ">
                    <label for="level2_case_nature" class="col-md-4 control-label">Sub Case Nature</label>

                    <div class="col-md-8">
                       <select @if($lead->case_status==$enableFieldOnCaseStatus) name="level2_case_nature" id="level2_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif   class="form-control" onchange="getTertiaryCaseNature(this.value)">
                            <option value="">Select Sub Case Nature</option>
                             <?php

                                    $selectedlevel2_case_nature = old('level2_case_nature',$lead->level2_case_nature_id)!=""?old('level2_case_nature',$lead->level2_case_nature_id):"";
                             ?>

                            @foreach($sub_case_nature as $row)
                               <?php
                                    $selected = "";
                                    if($row->id==$selectedlevel2_case_nature)
                                    {
                                         $selected  = "selected=selected";
                                    }

                               ?>
                                <option value="{{$row->id."_".$row->level2_case_nature}}" {{$selected}}>{{$row->level2_case_nature}}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('level2_case_nature'))
                            <span class="help-block">
                                <strong>{{ $errors->first('level2_case_nature') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
             <div class="col-md-6">
                <div class="form-group {{ $errors->has('level3_case_nature') ? ' has-error' : '' }} ">
                    <label for="level3_case_nature" class="col-md-4 control-label">Tertiary Case Nature</label>

                    <div class="col-md-8">
                       <select @if($lead->case_status==$enableFieldOnCaseStatus) name="level3_case_nature" id="level3_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control">
                            <option value="">Select Tertiary Case Nature</option>
                             <?php

                                    $selectedlevel3_case_nature = old('level3_case_nature',$lead->level3_case_nature_id)!=""?old('level3_case_nature',$lead->level3_case_nature_id):"";
                             ?>

                            @foreach($tertiary_case_nature as $row)
                               <?php
                                    $selected = "";
                                    if($row->id==$selectedlevel3_case_nature)
                                    {
                                         $selected  = "selected=selected";
                                    }

                               ?>
                                <option value="{{$row->id."_".$row->level3_case_nature}}" {{$selected}}>{{$row->level3_case_nature}}</option>
                            @endforeach

                        </select>

                        @if ($errors->has('level3_case_nature'))
                            <span class="help-block">
                                <strong>{{ $errors->first('level3_case_nature') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
             <div class="col-md-12">
                <div class="form-group">
                     <label for="level2_case_nature" class="col-md-2 control-label">Description</label>
                     <div class="col-md-10">
                          <textarea disabled="disabled" class="form-control" style="padding: 5px 5px">{{$lead->cro_comments}}</textarea>
                     </div>
                </div>
             </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style">Dispatch Section</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12" style="margin:2px auto;">
                <div class="form-group" style="margin: 0px auto !important;">
                    <table class="table" style="font-size: 14px !important;">
                        <thead>
                        <th>Resource</th>
                        <th>Dispatch Time</th>
                        <th>Feedback</th>
                        <th>Arrival Time</th>
                        <th>Feedback Time</th>
                        </thead>
                        <tbody>
                        @if(is_array($dispatchDetail) && count($dispatchDetail)>0)
                        @foreach($dispatchDetail as $row)
                            <tr>
                                <td>{{$row->resource_name}}</td>
                                <td>{{($row->created_at!=""?date("Y-m-d H:i:s",$row->created_at):"-")}}</td>
                                <td>{{($row->feedback!=""?$row->feedback:"-")}}</td>
                                <td>{{($row->arrival_time!=""?date("Y-m-d H:i:s",$row->arrival_time):"-")}}</td>
                                <td>{{($row->feedback_time!=""?date("Y-m-d H:i:s",$row->feedback_time):"-")}}</td>
                            </tr>
                        @endforeach
                        @endforeach
                        @else
                            <tr><td colspan="5">No Record Found</td></tr>
                        @endif
                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </form>



@endsection

@section('footer_scripts')
    <script type="text/javascript">
        $(document).ready(function () {
//            $("#police_station_id").chosen();
//            $("#police_circle").chosen();
            $("#resource_id").chosen();

        });
        $("#submitData").click(function(e){
                e.preventDefault();
               var validationResult = form_validation();
               var data = $("#dispatchForm").serialize();
               if (validationResult ==0) {
                      $('#submitData').attr("disabled", "disabled");
                      $.ajax({
                        url: '{{url('lead_report/save_dispatch_form')}}',
                        type: 'get',
                        data: data+"&lead_id={{$lead->lead_id}}",
                        success: function (result) {
                             $('#submitData').removeAttr("disabled");
                             alert(result);
                            location.reload();

                        }
                    });
               }
               else
               {

               }
        });
        $("#saveFeedback").click(function(e){
                e.preventDefault();
               var validationResult = feedback_form_validation();
               var data = $("#dispatchForm").serialize();
               if (validationResult ==0) {
                      $('#saveFeedback').attr("disabled", "disabled");
                      $.ajax({
                        url: '{{url('lead_report/save_feedback_form')}}',
                        type: 'get',
                        data: data+"&lead_id={{$lead->lead_id}}",
                        success: function (result) {
                             $('#saveFeedback').removeAttr("disabled");
                             alert(result);
                            location.reload();

                        }
                    });
               }
               else
               {

               }
        });



        function getResources(police_station)
        {
             $('#resource_id').empty().append("<option value=''>Loading..</option>");
             $('#resource_id').trigger("chosen:updated");
             if(police_station!="")
             {
                    $('#resource_id').empty().append("<option value=''></option>");
                    $('#resource_id').trigger("chosen:updated");
                     $.ajax({
                        url: '{{url('lead_report/get_resources')}}',
                        type: 'get',
                        data: {
                            police_station: police_station
                        },
                        success: function (result) {
                            $('#resource_id').empty().append(result);
                            $('#resource_id').trigger("chosen:updated");
                        }
                    });

             }
             else
             {
                  $('#resource_id').empty().append("<option value=''></option>");
                  $('#resource_id').trigger("chosen:updated");
             }

        }
        function getPoliceStation(police_circle)
        {
            $('#police_station_id').empty().append("<option value=''>Loading..</option>");
            //$('#police_station_id').trigger("chosen:updated");
            if(police_circle!="")
            {
                $.ajax({
                        url: '{{url('lead_report/get_police_station')}}',
                        type: 'get',
                        data: {
                            police_circle: police_circle
                        },
                        success: function (result) {
                            $('#police_station_id').empty().append(result);
                //            $('#police_station_id').trigger("chosen:updated");
                        }
                    });
            }
            else
            {
                $('#police_station_id').empty().append("<option value=''>Select Police Station</option>");
                $('#resource_id').empty().append("");
                $('#resource_id').trigger("chosen:updated");
              //  $('#police_station_id').trigger("chosen:updated");
            }
        }
        function getSubCaseNature(main_case_id)
        {
            $('#level2_case_nature').empty().append("<option value=''>Loading..</option>");
            //$('#level2_case_nature').trigger("chosen:updated");
            $('#level3_case_nature').empty().append("<option value=''>Select Sub Case Nature</option>");
            //$('#level3_case_nature').trigger("chosen:updated");
            if(main_case_id!="")
            {
                $.ajax({
                        url: '{{url('lead_report/get_sub_case')}}',
                        type: 'get',
                        data: {
                            main_case_id: main_case_id
                        },
                        success: function (result) {
                            $('#level2_case_nature').empty().append(result);
//                            $('#level2_case_nature').trigger("chosen:updated");
                        }
                    });
            }
            else
            {
                $('#level2_case_nature').empty().append("<option value=''>Select Sub Case Nature</option>");
//                $('#level2_case_nature').trigger("chosen:updated");
            }
        }
        function getTertiaryCaseNature(sub_case_id)
        {
            $('#level3_case_nature').empty().append("<option value=''>Loading..</option>");
//            $('#level3_case_nature').trigger("chosen:updated");
            if(sub_case_id!="")
            {
                $.ajax({
                        url: '{{url('lead_report/get_tertiary_case')}}',
                        type: 'get',
                        data: {
                            sub_case_id: sub_case_id
                        },
                        success: function (result) {
                            $('#level3_case_nature').empty().append(result);
//                            $('#level3_case_nature').trigger("chosen:updated");
                        }
                    });
            }
            else
            {
                $('#level3_case_nature').empty().append("<option value=''>Select Sub Case Nature</option>");
//                $('#level3_case_nature').trigger("chosen:updated");
            }
        }
        function form_validation()
        {
            $('#errors_panel').hide();
            $('#errors').html("");

            $(".form-group").each(function (i, e) {
                var hasError = $(this).hasClass("has-error");
                if (hasError) {
                    $(this).removeClass("has-error");
                }
            });

            var re = /^[A-Za-z ,]*$/;
            var VALID = 0;
            var message = '';
            var error_detail = '';
            var error_message = "";
            var police_circle = $("#police_circle").val();
            if (police_circle == "") {
                error_message = "Please select Police Circle";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#police_circle').parents('.form-group');
                div.addClass("has-error");

            }
            var police_station_id = $("#police_station_id").val();
            if (police_station_id == "") {
                error_message = "Please select Police Station";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#police_station_id').parents('.form-group');
                div.addClass("has-error");

            }
            var level1_case_nature = $("#level1_case_nature").val();
            if (level1_case_nature == "") {
                error_message = "Please select Main Case Nature";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#level1_case_nature').parents('.form-group');
                div.addClass("has-error");

            }
            var level2_case_nature = $("#level2_case_nature").val();
            if (level2_case_nature == "") {
                error_message = "Please select Sub Case Nature";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#level2_case_nature').parents('.form-group');
                div.addClass("has-error");

            }
            var level3_case_nature = $("#level3_case_nature").val();
            if (level3_case_nature == "") {
                error_message = "Please select Tertiary Case Nature";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#level3_case_nature').parents('.form-group');
                div.addClass("has-error");

            }
            var resource_id = $("#resource_id").chosen().find("option:selected" ).text();
            if (resource_id == "") {
                error_message = "Please select Resource";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#resource_id').parents('.form-group');
                div.addClass("has-error");
            }



            if (message != "") {
                alert(message);
                $('#errors_panel').show();
                $('#errors').html(error_detail);
            }
            return VALID;
        }
        function feedback_form_validation()
        {
            $('#errors_panel').hide();
            $('#errors').html("");

            $(".form-group").each(function (i, e) {
                var hasError = $(this).hasClass("has-error");
                if (hasError) {
                    $(this).removeClass("has-error");
                }
            });

            var VALID = 0;
            var message = '';
            var error_detail = '';
            var error_message = "";
            var feedback = $("#feedback").val();
            if (feedback == "") {
                error_message = "Please enter Feedback";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#feedback').parents('.form-group');
                div.addClass("has-error");

            }




            if (message != "") {
                alert(message);
                $('#errors_panel').show();
                $('#errors').html(error_detail);
            }
            return VALID;
        }


    </script>

@endsection
