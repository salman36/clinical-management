@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
@endsection
@section('top_form_buttons')
<?php
$enableFieldOnCaseStatus = "dispatching";
$user = Auth::user();
?>
@endsection
<style>
.rowHeight{
    line-height: 0.5 !important;
}
.message-hiring-manager {
    border-radius: 10px;
    background: rgb(242, 242, 242);
    padding: 20px;
    /*max-width: 600px;*/
    margin-bottom: 10px;
}
.ms-container{
    display: table !important;
    margin: 0 auto;
}
.heading-style{
    background-color: #e1e1e1;
    padding: 5px 5px;
}
.collicon,.colliconnew{
cursor: pointer;
}
.colliconnew{
    padding: 10px;
    font-size: 16px;
}

.collicon::before,.colliconnew span:before{
    display: inline-block;
    font: normal normal normal 14px/1 FontAwesome;
    font-size: 14px;
    font-size: inherit;
    text-rendering: auto;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
    .collicon::before,.colliconnew span:before{
        content: "\f068";

    }
    .collicon.collapsed::before,.colliconnew.collapsed span:before{
        content: "\f067" !important;
    }
    .topicon{
        color: #fff;
        padding: 5px;
        text-align: right;
        width: 100%;
        position: absolute;
        right: 10px;
        top: 7px;
    }
    .maindiv{
        position: relative;
    }
    .special-border{
        border-color:#e1e1e1 !important;
    }

.colliconnew span{
    font-size:14px;
}
    .all-side-border{
        border-top: 1px solid #e1e1e1;
        border-left: 1px solid #e1e1e1;
        border-right: 1px solid #e1e1e1;
    }

    .all-side-border:last-child{
        border-bottom: 1px solid #e1e1e1;
    }
    .left-border{
        border-left: 1px solid #e1e1e1;
    }

</style>


@section('content')
<section  class="collapse in" id="maincoll">

    <div class="row">
        <div class="col-md-12">
            <div class="col-md-12 alert alert-danger" id="errors_panel" style="display: none;">
                <strong>Please add the missing information</strong>
                <ul id="errors">
                </ul>
            </div>
        </div>
    </div>

        <div class="row">
            <div class="col-md-12">
	<!--
                @if( $lead->case_status!="closed" )
                    <div class="form-group pull-right">
                    <button class="btn btn-success btn-sm" id="dpatch_dial_btn" onclick="dipatcher_dial_number(); return false;" style="margin-top: 5px;">Dial</button>
                    <i class="fa fa-refresh fa-spin" id="dpatch_dial_span" style="display: none" ></i>
                    </div>
                @endif
	-->
                @if($lead->call_type=="Inbound" )
                    <div class="form-group pull-right">
                        <button class="btn btn-success btn-sm" onclick="play_recording('{{$lead->queue}}', '{{$lead->first_agent}}', '{{$lead->call_id}}', '{{$lead->cli}}', 'inbound'); return false;" style="margin-top: 5px;">Play Recording</button>
                    </div>
                @endif
            </div>
        </div>

    <form class="form-horizontal" method="post" action="#" id="dispatchForm">
        {{ csrf_field() }}
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="case_status" class="col-md-4 control-label">Case Number</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ $lead->case_number }}"/>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Reporting Time</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{date("d-m-Y H:i:s",$lead->time_id)}}"/>

                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="case_status" class="col-md-4 control-label">Case Status</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ucfirst($lead->case_status)}}"/>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Dispatcher Name</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{ucfirst($lead->dispatch_by)}}"/>
                    </div>
                </div>
            </div>
        </div>
        @if($lead->first_dispatch_time!="" || $lead->first_arrival_time!="" )
        <div class="row">
            @if($lead->first_dispatch_time!="")
            <div class="col-md-6">
                <div class="form-group">
                    <label for="case_status" class="col-md-4 control-label">First Dispatch Time</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{($lead->first_dispatch_time!=""?date("d-m-Y H:i:s",$lead->first_dispatch_time):"-")}}"/>
                    </div>
                </div>
            </div>
            @endif
            @if($lead->first_arrival_time!="")
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">First Arrival Time</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{($lead->first_arrival_time!=""?date("d-m-Y H:i:s",$lead->first_arrival_time):"-")}}"/>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif
        @if($lead->feedback_time!="")
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="caller_name" class="col-md-4 control-label">Last Feedback Time</label>

                    <div class="col-md-8">
                        <input type="text" disabled="disabled" class="form-control" value="{{($lead->feedback_time!=""?date("d-m-Y H:i:s",$lead->feedback_time):"-")}}"/>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#cdemo" aria-expanded="false" aria-controls="cdemo" > Caller Demographic Section <span  class=" pull-right" ></span></h4>
            </div>
        </div>
        <section   class="collapse in" id="cdemo">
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
        </section>
        <div class="row">
            <div class="col-md-12">

                <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#infocs" aria-expanded="false" aria-controls="infocs"> Information/Complaint Section <span  class=" pull-right" ></span></h4>
            </div>
        </div>
        <section  class="collapse in" id="infocs">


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
                <div class="form-group {{ $errors->has('level1_case_nature') ? ' has-error' : '' }} required-field">
                    <label for="level1_case_nature" class="col-md-4 control-label"> Case Nature</label>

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
                <div class="form-group {{ $errors->has('police_circle') ? ' has-error' : '' }} required-field">
                    <label for="police_circle" class="col-md-4 control-label">Police Circle</label>

                    <div class="col-md-8">
                        {{--<select @if($lead->case_status==$enableFieldOnCaseStatus) name="police_circle" id="police_circle" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getPoliceStation(this.value)">--}}
                        <select  name="police_circle" id="police_circle" class="form-control" onchange="getPoliceStation(this.value)">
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
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('level2_case_nature') ? ' has-error' : '' }} required-field">
                    <label for="level2_case_nature" class="col-md-4 control-label">Level 2 Case Nature</label>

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
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('police_station_id') ? ' has-error' : '' }} required-field">
                    <label for="police_station_id" class="col-md-4 control-label">Police Station</label>

                    <div class="col-md-8">
                        {{--<select  @if($lead->case_status==$enableFieldOnCaseStatus) name="police_station_id" id="police_station_id" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getResources(this.value)">--}}
                            <select   name="police_station_id" id="police_station_id" class="form-control" onchange="getResources(this.value)">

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
                <div class="form-group {{ $errors->has('level3_case_nature') ? ' has-error' : '' }} required-field">
                    <label for="level3_case_nature" class="col-md-4 control-label">Level 3 Case Nature</label>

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
                        <textarea disabled="disabled" rows="6" class="form-control" style="padding: 5px 5px;resize: none;">{{$lead->cro_comments}}</textarea>
                    </div>
                </div>
            </div>
        </div>
        @if(count($childLeads)>0)
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-offset-2 col-md-10 well">
                            <table class="table table-responsive table-bordered special-border" style="font-size: 14px !important;">
                                <thead>
                                <tr class="">
                                    <th class="special-border"  colspan="5" style="text-align: center">Associative Cases</th>
                                </tr>
                                <tr class="">
                                    <th class="special-border" width="20%">Case Number</th>
                                    <th class="special-border" width="10%">Entry Date</th>
                                    <th class="special-border" width="10%">Phone Number</th>
                                    <th class="special-border" width="50%">Description</th>
                                    <th class="special-border" width="10%">View Detail</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($childLeads as $child)
                                    <tr>
                                        <td class="special-border" >{{$child->case_number}}</td>
                                        <td class="special-border" >{{ ($child->time_id!=""?date("d-m-Y H:i:s",$child->time_id):"") }}</td>
                                        <td class="special-border" >{{$child->cli}}</td>
                                        <td class="special-border" >{{$child->cro_comments}}</td>
                                        <td class="special-border" ><a style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead({{$child->lead_id}})" data-toggle="tooltip" title="View Detail"><i class="fa fa-eye"></i></a></td>
                                    </tr>

                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        @endif
        </section>
       

        @if(isset($caseNotes) && count($caseNotes)>0)

        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#casenotes" aria-expanded="false" aria-controls="casenotes">Additional Information <span  class=" pull-right" ></span></h4>
            </div>
        </div>
        <section   class="collapse in" id="casenotes">
            <div class="row">
                <div class="col-md-12" style="margin:2px auto;">
                    <div class="form-group" style="margin: 0px auto !important;">
                        <table class="table" style="font-size: 14px !important;">
                            <thead>
                                <th>Notes</th>
                                <th>Agent</th>
                                <th>Created At</th>
                            </thead>
                            <tbody>
                                @foreach($caseNotes as $row)
                                    <tr>
                                        <td>{{$row->notes}}</td>
                                        <td>{{$row->agent_name}}</td>
                                        <td>{{($row->created_at!=""?date("d-m-Y H:i:s",$row->created_at):"-")}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </section>
        @endif

        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#dissec" aria-expanded="false" aria-controls="dissec">Dispatch Section <span  class=" pull-right" ></span></h4>
            </div>
        </div>
        <section   class="collapse in" id="dissec">
        <?php
        $resourceDetailData = [];
        $resourceDetailIdsData = [];
        ?>
        @foreach($resourceAssignmentData as $row)
            <?php
            $resourceDetailData[] = $row->resource_name;
            $resourceDetailIdsData[] = $row->resource_id;
            ?>
        @endforeach
        @if(is_array($resourceDetailData) && count($resourceDetailData)>0 && $lead->case_status!="closed")
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="resource_id" class="col-md-4 control-label">Assigned Resources</label>
                        <div class="col-md-8">

                            <?php echo implode(",",$resourceDetailData)?>
                        </div>

                    </div>
                </div>
            </div>
        @endif
        @if($lead->case_status!="closed")
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group {{ $errors->has('resource_id') ? ' has-error' : '' }} required-field">
                        <label for="resource_id" class="col-md-4 control-label">Resources</label>
                        <div class="col-md-8">
                            {{--@if($lead->case_status==$enableFieldOnCaseStatus)--}}

                            <select name="resource_id[]" multiple="multiple" id="resource_id" class="form-control">
                                <option value=""></option>
                                @foreach($resources as $row)
                                    @if(!in_array($row->resource_id,$resourceDetailIdsData) && $lead->case_status!="reopen")
                                        <option value="{{$row->id}}">{{$row->resource_name}} [{{$row->resource_type}}] [{{ucfirst($row->status)}}]</option>
                                    @elseif($lead->case_status=="reopen")
                                        <option value="{{$row->id}}">{{$row->resource_name}} [{{$row->resource_type}}] [{{ucfirst($row->status)}}]</option>
                                    @endif
                                @endforeach

                            </select>

                            @if ($errors->has('resource_id'))
                                <span class="help-block">
                <strong>{{ $errors->first('resource_id') }}</strong>
            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            {{--@if($lead->case_status==$enableFieldOnCaseStatus)--}}
            <div class="row">
                <div class="col-md-2">
                </div>
                <div class="col-md-10">
                    <button type="button" id="submitData" class="btn btn-success"><i class="fa fa-save"></i> Dispatch Case </button>
                </div>
            </div>
            <div class="row" style="margin:2px auto"><hr/></div>
        @endif

        @if($lead->case_status=="dispatched" || $lead->case_status=="feedback" || $lead->case_status=="closed")
            <div class="row">
                <div class="col-md-12" style="margin:2px auto;">
                    <div class="form-group" style="margin: 0px auto !important;">
                        <table class="table" style="font-size: 14px !important;">
                            <thead>
                            <th>Resource</th>
                            <th>Dispatch Time</th>
                            <th>Arrival Time</th>
                            <th>Resource Status</th>
                            @if($lead->case_status!="closed")
                                <th>Feedback</th>
                            @endif
                            </thead>
                            <tbody>
                            <?php
                            $feedbackDetail = [];
                            ?>
                            @if(is_array($dispatchDetail) && count($dispatchDetail)>0)
                                @foreach($dispatchDetail as $row)
                                    <?php
                                    $feedbackDetail[$row->id."_".$row->resource_name] = json_decode($row->feedback,true);
                                   ?>
                                    <tr>
                                        <td>{{$row->resource_name}}</td>
                                        <td>{{($row->created_at!=""?date("d-m-Y H:i:s",$row->created_at):"-")}}</td>
                                        <td>{{($row->arrival_time!=""?date("d-m-Y H:i:s",$row->arrival_time):"-")}}</td>
                                        <td>{{ ($row->resource_status == '1' ? 'Assigned' : 'Unassigned')}}</td>
                                        @if($lead->case_status!="closed")
                                            @if($row->reopen_count==$lead->reopen_count)
                                            <td>
                                                @if ($row->resource_status == '1')
                                                <a class='lightbox btn btn-primary btn-xs' href="{{url('lead_report/load_feedback_form/')}}/{{$row->id}}/{{$row->lead_id}}"><i class='fa fa-edit'></i> </a>
                                                @endif

                                            </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr><td colspan="<?php echo ($lead->case_status!="closed"?3:4)?>">No Record Found</td></tr>
                            @endif
                            </tbody>
                        </table>
                        <table class="table" style="font-size: 14px !important;">
                            <thead>
                            <th>Resource</th>
                            <th colspan="2">Feedback</th>
                            <th>Feedback Time</th>
                            </thead>
                            <tbody>
                            @if(is_array($feedbackDetail) && count($feedbackDetail)>0)
                                @foreach($feedbackDetail as $key=>$val)
                                    <?php
                                        $parts = explode("_",$key);
                                        $resourceName = $parts[1];
                                    ?>
                                    @if(is_array($val) && count($val)>0)
                                        @foreach($val as $v)
                                        <tr>
                                            <td>{{$resourceName}}</td>
                                            <td colspan="2">{{$v['feedback']}}</td>
                                            <td>{{($v['feedback_time']!=""?date("d-m-Y H:i:s",$v['feedback_time']):"-")}}</td>
                                        </tr>
                                       @endforeach
                                   @endif
                                @endforeach
                            @else
                                <tr><td colspan="4">No Record Found</td></tr>
                            @endif
                            </tbody>
                        </table>


                    </div>
                </div>

            </div>


            @if($lead->case_status=="feedback")
                @if($closeButtonFlag==1)
                <div class="row">
                    <div class="btn-toolbar" style="margin-right:5px">
                        <button type="button" id="closeCase" class="btn btn-success pull-right"><i class="fa fa-save"></i> Close Case</button>
                    </div>
                </div>
                @endif
            @endif
        @endif
        </section>

    </form>



</section>


<main>
    <h4 class="box-title heading-style text-left colliconnew" style="background: #3c8dbc;color:#fff;" data-toggle="collapse" href="#resourcelocation" aria-expanded="false" aria-controls="resourcelocation">Resource Location <span  class=" pull-right" ></span></h4>
    <section   class="collapse in" id="resourcelocation">
        <div class="row">
            <div class="col-md-12">
                <a href="#" onclick="getResourceLocationMap()">
                    <span class="glyphicon glyphicon-refresh pull-right"></span>
                </a>
            </div>
        </div>
        <div class="row" style="margin-top: 10px;">

            <!--Main layout-->
            <main class=" m-0 p-0">
                <div class="container-fluid m-0 p-0">

                    <!--Google map-->
                    <div id="map" class="z-depth-1-half map-container-4" style="height: 800px; width: 100%"></div>

                </div>
            </main>
        </div>
    </section>
</main>
@if(count($case_details) > 0)
<main>
    <h4 class="box-title heading-style text-left colliconnew" style="background: #3c8dbc;color:#fff;" data-toggle="collapse" href="#casefieldDetail" aria-expanded="false" aria-controls="casefieldDetail">Case Field Detail <span  class=" pull-right" ></span></h4>
    <section  class="collapse in" id="casefieldDetail">
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12">
                @php  $x=0; @endphp
                @foreach($case_details as $case_detail )
                    <div class="message-hiring-manager center-block">
                        <div class="row">
                            <div class="col-xs-7 col-md-7 pull-left">
                                <label class="message-name text-right">{{ $case_detail->resource->resource_name }} | {{ date('Y-m-d H:i:s',$case_detail->time_id) }} | <span onclick="openPopPup('Case Field GIS', '{{ url("case_report/field") }}/{{$case_detail->id}}' , '950', '600');"><i class="fa fa-map-marker"></i></span></label>
                            </div>
                            <div class="col-md-5 col-sm-5 col-xs-5 text-right message-date pull-right">
                                <div class="img-wrapper">
                                    @if($case_detail['file_name'] != '')
                                       
                                        <a class="fancybox" rel="gallery1" href="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" title="{{$case_detail->resource->resource_name  }}">
                                            @if($case_detail['file_type'] == 'image')
                                            <img src="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" class="img-responsive img-thumbnail " alt="{{$case_detail->resource->resource_name  }}" width="400" />
                                            
                                            @elseif($case_detail['file_type'] == 'audio')
                                            <audio controls>
                                                <source src="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" type="audio/ogg">
                                            </audio>
                                            @elseif($case_detail['file_type'] == 'video')
                                            <video width="400" controls>
                                                 <source src="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" type="video/mp4">
                                            </video>
                                            @endif
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="message-text">
                            <p>{{ $case_detail->notes }}</p>
                        </div>
                    </div>
                    @php  $x++; @endphp
                @endforeach

            </div>
        </div>
    </section>
</main>
    @endif

@endsection


@section('footer_scripts')
<script type="text/javascript">
$(document).ready(function () {
        $(".fancybox").fancybox({
            openEffect  : 'none',
            closeEffect : 'none'
        });
      $("#dispatchCollapseIcon").append('<span data-toggle="collapse" href="#maincoll" aria-expanded="false" aria-controls="maincoll" class="collicon topicon" ></span>')

//            $("#police_station_id").chosen();
//            $("#police_circle").chosen();
    $("#resource_id").chosen();
    $('a.lightbox').colorbox({
        onClosed:function(){ location.reload(true);}
    });
    $("#map").css("position","fixed !important");
});
$("#submitData").click(function(e){
    e.preventDefault();
    var validationResult = form_validation();
    var data = $("#dispatchForm").serialize();
    var police_station_id = $('#police_station_id').val();
    if (validationResult ==0) {
       var confirmValue = confirm("Are you sure to dispatch lead");
       if(confirmValue)
       {
        $('#submitData').attr("disabled", "disabled");
        $.ajax({
            url: '{{url('lead_report/save_dispatch_form')}}',
            type: 'get',
            data: data+"&lead_id={{$lead->lead_id}}"+"&police_station_id="+police_station_id,
            success: function (result) {
             $('#submitData').removeAttr("disabled");
             alert(result);
             location.reload();

         }
     });
    }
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
      var confirmValue = confirm("Are you sure to save feedback");
      if(confirmValue)
      {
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

}
else
{

}
});
$("#closeCase").click(function(e){
  e.preventDefault();

  var confirmValue = confirm("Are you sure to close lead");
  if(confirmValue)
  {
    var data = $("#dispatchForm").serialize();
    $('#closeCase').attr("disabled", "disabled");
    $.ajax({
        url: '{{url('lead_report/save_close_form')}}',
        type: 'get',
        data: data+"&lead_id={{$lead->lead_id}}",
        success: function (result) {
         $('#closeCase').removeAttr("disabled");
         alert(result);
         location.reload();

     }
 });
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
    $('#resource_id').empty().append("");
    $('#resource_id').trigger("chosen:updated");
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


function getResourceLocationMap()
{
    $.ajax({
        url:"{!! route('resource.get_location') !!}",
        dataType: 'json',
        type: 'GET',
        data : {
            district_id: ['{{$lead->district_id}}'],
            circle_id: '{{$lead->police_circle_id}}',
            station_id:'{{$lead->police_station_id}}'
        },
        success: function(result){
            if(result!='' && result.length > 0){
                $.each(result, function(i, item) {
                    //console.log(item);
                    // Adds a marker at the center of the map.
                    if(item.lat && mapMarkersLatLng[item.id]){
                        if(item.lat != mapMarkersLatLng[item.id].lat || item.long != mapMarkersLatLng[item.id].lng){
                            deleteMarker(item);
                            addMarker(item);
                        }
                    }
                    else{
                        addMarker(item);
                    }
                    if(item.location_time)
                        mapMarkersTime[item.id] 	= item.location_time;
                });
            }
            else{
                deleteMarkers();
            }
            //map.set('data',mapLatLong);
        },
        error:function(error){

        }
    });
}
function updateMap() {
    for(var time in mapMarkersTime ){
        if(mapMarkersTime[time] && Math.floor(Date.now()/1000)-mapMarkersTime[time] > 180){
            mapMarkersInfo[time].setIcon('{{'images/red-dot.png'}}');
        }
        else{
            mapMarkersInfo[time].setIcon('{{'images/green-dot.png'}}');
        }
    }
}



var map,mapMarkersLatLng = [], mapMarkersInfo = [], mapMarkersTime = [], mapIcon;
function myMap(val) {
    //var sLatLng = {lat: '{{ $resource->lat }}', lng: '{{ $resource->long }}'};
     var sLatLng = {lat: 31.1704063, lng: 72.7097161};
    mapIcon = { // car icon
        path: google.maps.SymbolPath.CIRCLE,
        scale: 10,
        //fillColor: "#427af4", //<-- Car Color, you can change it
        fillOpacity: 1,
        strokeWeight: 1,
        //anchor: new google.maps.Point(0, 5),
        //rotation: data.val().angle //<-- Car angle
    };
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 7,
        center: sLatLng
    });
    /*
    var marker = new google.maps.Marker({
        position: sLatLng,
        map: map,
        //title: 'ABC',
        title: '{{ $resource->address }}',
				icon:icon
			});
			var sinfowindow = new google.maps.InfoWindow({
				content: 'ABC'
			});
			/*
			marker.addListener('click', function() {
				sinfowindow.open(map, marker);
			});*/
}

// Adds a marker to the map and push to the array.
function addMarker(item) {
    var iconPath = '{{url('/')}}/images/green-dot.png';
    if(item.location_time && Math.floor(Date.now()/1000)-item.location_time > 180){
        iconPath = '{{url('/')}}/images/red-dot.png';
    }
    var sLatLng = {lat: parseFloat(item.lat), lng: parseFloat(item.long)};
    var marker = new google.maps.Marker({
        id: item.id,
        position: sLatLng,
        map: map,
        //title: 'ABC',
        title: item.resource_name+' ['+item.resource_id+']' ,
        icon: {
            url: iconPath
        }
    });
    //console.log(marker);
    if(!mapMarkersInfo[item.id])
        mapMarkersInfo[item.id]		= marker;
    if(!mapMarkersLatLng[item.id])
        mapMarkersLatLng[item.id] 	= sLatLng;

}

// Sets the map on specific marker in the array.
function setMapOnSpecific(map, marker) {
    if(marker){
        marker.setMap(map);
    }
}
// Sets the map on all markers in the array.
function setMapOnAll(map) {
    if(mapMarkersInfo){
        for (var key in mapMarkersInfo) {
            mapMarkersInfo[key].setMap(map);
        }
    }
}

// Removes the markers from the map, but keeps them in the array.
function clearMarker(item) {
    setMapOnSpecific(null, item);
}
// Removes the markers from the map, but keeps them in the array.
function clearMarkers() {
    setMapOnAll(null);
}

// Shows any markers currently in the array.
function showMarkers() {
    setMapOnAll(map);
}

// Deletes all markers in the array by removing references to them.
function deleteMarker(item) {
    clearMarker(mapMarkersInfo[item.id]);
    delete mapMarkersInfo[item.id];
    delete mapMarkersLatLng[item.id];
}
// Deletes all markers in the array by removing references to them.
function deleteMarkers() {
    clearMarkers();
    mapMarkersInfo = [];
    mapMarkersLatLng = [];
}

function dipatcher_dial_number()
{
    // used for validations only
    var citizen_number = '{{$lead->cli}}';
    var agent_number = '{{$user->contact_number}}';

    if(citizen_number == '' )
    {
        alert('Caller number is missing');
        return false;
    }
    if(agent_number == '' )
    {
        alert('Agent number is not define');
        return false;
    }

    $('#dpatch_dial_btn').attr("disabled", "disabled");

    $.ajax({
        url: '{{url('lead_report/dial_number')}}',
        type: 'get',
        dataType: 'json',
        data: "lead_id={{$lead->lead_id}}",
        success: function (result) {
            if(result.error == 1){
                alert(result.msg);
                $('#dpatch_dial_btn').removeAttr("disabled");
            }
            else
            {
                $('#dpatch_dial_span').show();
            }
        }
    });

}
function view_lead(lead_id)
{
    url = '{{ url('case_report/detail') }}/'+lead_id;
    window.open(url,'_blank', 'toolbar=no, scrollbars=yes, resizable=yes, top=500, left=500, width=1200, height=700');
}
function openPopPup(title, url, w, h){
    // Fixes dual-screen position Most browsers Firefox
    var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : window.screenX;
    var dualScreenTop = window.screenTop != undefined ? window.screenTop : window.screenY;

    var width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
    var height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;
    var systemZoom = width / window.screen.availWidth;
    var left = (width - w) / 2 / systemZoom + dualScreenLeft;
    var top = (height - h) / 2 / systemZoom + dualScreenTop;
    var newWindow = window.open(url, title, 'toolbar=no,scrollbars=yes, resizable=yes,, width=' + w / systemZoom + ', height=' + h / systemZoom + ', top=' + top + ', left=' + left);

    // Puts focus on the newWindow
    if (window.focus) newWindow.focus();
}
getResourceLocationMap();
</script>

<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC7_juj7Rm6SkmQhOVUJIWScX96NKL7rng&callback=myMap">
</script>



@endsection
