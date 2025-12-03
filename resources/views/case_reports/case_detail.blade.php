@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
<style>
    .special-border{
        border-color:#e1e1e1 !important;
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

.colliconnew span{
    font-size:14px;
}
</style>

@endsection

@section('top_form_buttons')
<?php
$enableFieldOnCaseStatus = "dispatching";
?>
@endsection



@section('content')
        <section  class="collapse in" id="maincoll">
<div class="row">
  @if(!empty($caseLogs))
    <div class="col-md-8">
        <div class="form-group pull-left">
            <div class="col-md-10">
                <select id="case_recording_play" name="case_recording_play" class="select2 form-control">
                    <option value="">Select Case Recording</option>
                    @if(!empty($caseLogs))
                        @foreach($caseLogs['data'] as $key=>$caseLog)
                            <option value="{{ $caseLogs['url'][$key] }}" >{{ date("Y-m-d H:i:s", $caseLog->start_time) }} - {{  $caseLog->extension }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success btn-sm" onclick="play_recording_selected(); return false;" style="margin-top: 5px;">Play</button>
            </div>
        </div>
    </div>
     @else
        <div class="col-md-8" style="margin-top: 40px;">
        </div>
    @endif
    <div class="col-md-4">
        <div class="form-group pull-right">
            <div class="col-md-12">
                <button class="btn btn-success btn-sm" onclick="play_recording('{{$lead->queue}}', '{{$lead->first_agent}}', '{{$lead->call_id}}', '{{$lead->cli}}', '{{$lead->call_type}}'); return false;" style="margin-top: 5px;">Play Recording</button>
            </div>
        </div>
    </div>
</div>
<form class="form-horizontal">
  {{ csrf_field() }}
  <div class="row">
   <div class="col-md-6">
    <div class="form-group">
      <label for="case_status" class="col-md-4 control-label">Case Number</label>

      <div class="col-md-8">
        <input type="text" name="" class="form-control" disabled="disabled" value="{{$lead->case_number}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group">
      <label for="caller_name" class="col-md-4 control-label">Reporting Time</label>

      <div class="col-md-8">
        <input type="text" name="" class="form-control" disabled="disabled" value="{{date("d-m-Y H:i:s",$lead->time_id)}}">
      </div>
    </div>
  </div>
</div>
<div class="row">
 <div class="col-md-6">
  <div class="form-group">
    <label for="case_status" class="col-md-4 control-label">Case Status</label>

    <div class="col-md-8">
      <input type="text" name="" class="form-control" disabled="disabled" value="{{ucfirst($lead->case_status)}}">
    </div>
  </div>
</div>
<div class="col-md-6">
  <div class="form-group">
    <label for="caller_name" class="col-md-4 control-label">Dispatcher Name</label>

    <div class="col-md-8">
      <input type="text" name="" class="form-control" disabled="disabled" value="{{ucfirst($lead->dispatch_by)}}">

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
  <div class="form-group {{ $errors->has('level1_case_nature') ? ' has-error' : '' }} ">
    <label for="level1_case_nature" class="col-md-4 control-label"> Case Nature</label>

    <div class="col-md-8">
     <select disabled=""  @if($lead->case_status==$enableFieldOnCaseStatus) name="level1_case_nature" id="level1_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif   class="form-control" onchange="getSubCaseNature(this.value)">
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
    <div class="form-group {{ $errors->has('police_circle') ? ' has-error' : '' }} ">
      <label for="police_circle" class="col-md-4 control-label">Police Circle</label>

      <div class="col-md-8">
        <select disabled=""  @if($lead->case_status==$enableFieldOnCaseStatus) name="police_circle" id="police_circle" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getPoliceStation(this.value)">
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
  <div class="form-group {{ $errors->has('level2_case_nature') ? ' has-error' : '' }} ">
    <label for="level2_case_nature" class="col-md-4 control-label">Level 2 Case Nature</label>

    <div class="col-md-8">
     <select disabled=""  @if($lead->case_status==$enableFieldOnCaseStatus) name="level2_case_nature" id="level2_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif   class="form-control" onchange="getTertiaryCaseNature(this.value)">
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
  <div class="form-group {{ $errors->has('police_station_id') ? ' has-error' : '' }} ">
    <label for="police_station_id" class="col-md-4 control-label">Police Station</label>
    <div class="col-md-8">
     <select disabled=""   @if($lead->case_status==$enableFieldOnCaseStatus) name="police_station_id" id="police_station_id" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control" onchange="getResources(this.value)">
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
  <div class="form-group {{ $errors->has('level3_case_nature') ? ' has-error' : '' }} ">
    <label for="level3_case_nature" class="col-md-4 control-label">Level 3 Case Nature</label>

    <div class="col-md-8">
     <select disabled=""  @if($lead->case_status==$enableFieldOnCaseStatus) name="level3_case_nature" id="level3_case_nature" @elseif($lead->case_status!=$enableFieldOnCaseStatus) disabled="disabled" @endif class="form-control">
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
    <textarea disabled="disabled" class="form-control" rows="6" style="padding: 5px 5px;resize: none;">{{$lead->cro_comments}}</textarea>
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
                            <th>Agent/ User</th>
                            <th>Created At</th>
                            <th>Source</th>
                            </thead>
                            <tbody>
                            @foreach($caseNotes as $row)
                                <tr>
                                    <td>{{$row->notes}}</td>
                                    <td>{{$row->agent_name}}</td>
                                    <td>{{($row->created_at!=""?date("d-m-Y H:i:s",$row->created_at):"-")}}</td>
                                    <td>{{ strtoupper($row->source)}}</td>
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

    <div class="row">
    <div class="col-md-12" style="margin:2px auto;">
        <div class="form-group" style="margin: 0px auto !important;">
            <table class="table" style="font-size: 14px !important;">
                <thead>
                <th>Resource</th>
                <th>Dispatch Time</th>
                <th>Arrival Time</th>
                </thead>
                <tbody>
                <?php
                $feedbackDetail = [];
                ?>
                @if(is_array($dispatchDetail) && count($dispatchDetail)>0)
                    @foreach($dispatchDetail as $row)
                        <?php
                    $feedbackDetail[$row->id."_".$row->resource_name."_".$row->feedback_type] = json_decode($row->feedback,true);
                        ?>
                    <tr>
                        <td>{{$row->resource_name}}</td>
                        <td>{{($row->created_at!=""?date("d-m-Y H:i:s",$row->created_at):"-")}}</td>
                        <td>{{($row->arrival_time!=""?date("d-m-Y H:i:s",$row->arrival_time):"-")}}</td>
                    </tr>
                @endforeach
                @else
                    <tr><td colspan="3">No Record Found</td></tr>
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
              <?php
                  $Portalcount = 0;
                  $Arrivalcount = 0;
                  $Finalcount = 0;

                  $PortalFeedback ='';
                  $ArrivalFeedback ='';
                  $FinalFeedback= '';
                  ?>
                @if(is_array($feedbackDetail) && count($feedbackDetail)>0)
                {{-- <pre>{{ var_dump($feedbackDetail) }}</pre> --}}
                    @foreach($feedbackDetail as $key=>$val)
                        <?php
                        $parts = explode("_",$key);
                        $case_dispatch_id = $parts[0];
                        $resourceName = $parts[1];
                        $feedback_type = $parts[2];
                        ?>
                        @if(is_array($val) && count($val)>0)
                          @foreach($val as $v)
                                  @if($v['feedback_type'] == 'Arrival' )
                                    <?php
                                    $ArrivalFeedback .= ' <tr>
                                        <td>'.
                                        $resourceName ;
                                            if ($v['lat']!= '' &&  $v['long']!= '')
                                            {
                                                $url  =   "'".url('case_report/feedback/gis') .'/'. $case_dispatch_id.'/'.$v['lat'].'/'.$v['long'] ."'";
                                                $ArrivalFeedback .='  <span style="cursor: pointer;" title="Case Feedback GIS"  onclick="openPopPup( \'Case Feedback GIS\' , '.$url.' , 950 , 600);" ><i class="fa fa-map-marker"></i></span>';
                                            }
                                       $ArrivalFeedback .=' </td>

                                        <td colspan="2">'.$v['feedback'].'</td>
                                        <td>'. ($v["feedback_time"]!=""?date("d-m-Y H:i:s",$v["feedback_time"]):"-" ).'</td>
                                    </tr>';
                                    ?>

                                    @elseif($v['feedback_type'] == 'Final' )
                                        <?php
                                        $FinalFeedback .= ' <tr>
                                        <td>'.
                                            $resourceName ;

                                        if ($v['lat']!= '' &&  $v['long']!= '')
                                        {
                                            $url  =   "'".url('case_report/feedback/gis') .'/'. $case_dispatch_id.'/'.$v['lat'].'/'.$v['long'] ."'";
                                            $FinalFeedback .='   <span style="cursor: pointer;" title="Case Feedback GIS"  onclick="openPopPup( \'Case Feedback GIS\' , '.$url.' , 950 , 600);" ><i class="fa fa-map-marker"></i></span>';
                                        }
                                        $FinalFeedback .=' </td>

                                        <td colspan="2">'.$v['feedback'].'</td>
                                        <td>'. ($v["feedback_time"]!=""?date("d-m-Y H:i:s",$v["feedback_time"]):"-" ).'</td>
                                    </tr>';
                                        ?>
                                  @else
                                        <?php
                                        $PortalFeedback .= ' <tr>
                                        <td>'.
                                            $resourceName;
                                        if ($v['lat']!= '' &&  $v['long']!= '')
                                        {
                                            $url  =   "'".url('case_report/feedback/gis') .'/'. $case_dispatch_id.'/'.$v['lat'].'/'.$v['long'] ."'";

                                            $PortalFeedback .='  <span style="cursor: pointer;" title="Case Feedback GIS"  onclick="openPopPup( \'Case Feedback GIS\' , '.$url.' , 950 , 600);" ><i class="fa fa-map-marker"></i></span>';
                                        }
                                        $PortalFeedback .=' </td>

                                        <td colspan="2">'.$v['feedback'].'</td>
                                        <td>'. ($v["feedback_time"]!=""?date("d-m-Y H:i:s",$v["feedback_time"]):"-" ).'</td>
                                    </tr>';
                                        ?>

                                    @endif
                                        @endforeach
                                @endif
                            @endforeach

               @if($ArrivalFeedback != '')
                <tr ><td colspan="3"><label for="">Arrival Feedbacks</label></td></tr>
                    {!! $ArrivalFeedback !!}
               @endif

                @if ($FinalFeedback != '')
                <tr ><td colspan="3"><label for="">Final Feedbacks </label></td></tr>
                {!! $FinalFeedback !!}
                @endif

              @if ($PortalFeedback != '')
                <tr ><td colspan="3"><label for=""> Portal Feedbacks </label></td></tr>
                {!! $PortalFeedback !!}
                @endif

                @else
                    <tr><td colspan="4">No Record Found</td></tr>
                @endif
                </tbody>
            </table>


        </div>
    </div>

</div>

    </section>
</form>
@if(count($case_details) > 0)
<div class="row">
    <div class="col-md-12">
        <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#casefieldDetail" aria-expanded="false" aria-controls="casefieldDetail">Case Field Detail <span  class=" pull-right" ></span></h4>
    </div>
</div>
<section   class="collapse in" id="casefieldDetail">

    <div class="row">
        <div class="col-md-12 col-lg-12 col-sm-12">
            @php  $x=0; @endphp
            @foreach($case_details as $case_detail )
                <div class="message-hiring-manager center-block">
                    <div class="row">
                        <div class="col-xs-10 col-md-11 pull-left">
                            <label class="message-name text-right">{{ $case_detail->resource->resource_name }} | {{ date('Y-m-d H:i:s',$case_detail->time_id) }} | <span onclick="openPopPup('Case Field GIS', '{{ url("case_report/field") }}/{{$case_detail->id}}' , '950', '600');"><i class="fa fa-map-marker"></i></span> </label>
                        </div>
                        <div class="col-md-1 col-sm-1 col-xs-2 text-right message-date pull-right">
                            <div class="img-wrapper">
                                @if($case_detail['file_name'] != '')
                                    <a class="fancybox" rel="gallery1" href="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" title="{{$case_detail->resource->resource_name  }}">
                                        <img src="{{ asset('storage/app/case_files/'.$case_detail['file_name']) }}" class="img-responsive img-thumbnail " alt="{{$case_detail->resource->resource_name  }}" />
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
@endif

@if( $lead->case_status == 'closed' && ( Auth::user()->can('merge_case')  || isSuperAdmin()) )
<form class="form-horizontal" id="reOpenForm">

    <div class="row">
        <div class="col-md-12">
            <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#reponesec" aria-expanded="false" aria-controls="reponesec" > Re-Open Case  <span  class=" pull-right" ></span></h4>
        </div>
    </div>
    <section   class="collapse in" id="reponesec">


    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="case_status" class="col-md-4 control-label">Reason</label>
                <div class="col-md-8">
                    <select id="reopen_reason" name="reopen_reason" class="form-control required-field">
                        <option value=""> Select Reason </option>
                        @if(isset($reopen_reasons))
                            @foreach( $reopen_reasons as $reason)
                                <option value="{{ $reason->id }}">{{$reason->name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <div class="form-group ">
                <label for="feedback" class="col-md-2 control-label">Comments</label>
                <div class="col-md-10">
                    <textarea name="reopen_comments" id="reopen_comments" class="form-control required-field"></textarea>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="case_status" class="col-md-4 control-label"></label>
                <div class="col-md-8">
                    <button type="button" id="btnReOpen" class="btn btn-success "><i class="fa fa-save"></i> Reopen Case</button>
                </div>
            </div>
        </div>
    </div>
    </section>
</form>
@endif

@if( $lead->case_status == 'closed' && ( Auth::user()->can('add_caller_feedback') || isSuperAdmin()) )

    {{-- user can take feedback if it is first time OR he can take feedback again if previously it was 'Not Responding'--}}
    @if( empty($lead->caller_feedback) || $lead->caller_feedback == 'Not Responding')
        <form class="form-horizontal" id="callerFeedbackForm">
            <div class="row">
                <div class="col-md-12">
                    <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#feedback_reponesec" aria-expanded="false" aria-controls="feedback_reponesec">
                        Caller Feedback<span class=" pull-right"></span></h4>
                </div>
            </div>
            <section class="collapse in" id="feedback_reponesec">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="feedback_fetched_by" class="col-md-4 control-label">Fetched By</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" disabled="disabled" value="{{isset($fdbk_fetched_by_user) ? ($fdbk_fetched_by_user->first_name . ' ' . $fdbk_fetched_by_user->last_name) : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="feedback_fetch_time" class="col-md-4 control-label">Fetch Time</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" disabled="disabled" value="{{date("d-m-Y H:i:s", $caller_feedback_modify_at)}}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="caller_feedback_status" class="col-md-4 control-label">Feedback Status</label>
                            <div class="col-md-8">
                                <select id="caller_feedback_status" name="caller_feedback_status" class="form-control required-field" {{ ($can_edit_caller_feedback ? "" : "disabled='disabled'")}}>
                                    <option value=""> Select Feedback Status</option>
                                    <option value="Positive">Positive</option>
                                    <option value="Negative">Negative </option>
                                    <option value="Not Responding">Not Responding</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="feedback_fetch_time" class="col-md-4 control-label">Fetch Attempts</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" disabled="disabled" value="{{ $caller_feedback_attempts }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group ">
                            <label for="caller_feedback_comments" class="col-md-2 control-label">Feedback Comments</label>
                            <div class="col-md-10">
                                <textarea name="caller_feedback_comments" id="caller_feedback_comments" class="form-control required-field" {{ ($can_edit_caller_feedback ? "" : "disabled='disabled'")}}></textarea>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="case_status" class="col-md-4 control-label"></label>
                            <div class="col-md-8">
                                <button type="button" id="btnCallerFeedbackForm" class="btn btn-primary " {{ ($can_edit_caller_feedback ? "" : "disabled='disabled'")}}><i class="fa fa-save"></i> Submit Feedback </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    @else {{--user cannot take feedback if it is already taken before, then show previous feedback details in disbaled fields --}}
    <div class="form-horizontal">
        <div class="row">
            <div class="col-md-12">
                <h4 class="box-title heading-style text-left colliconnew" data-toggle="collapse" href="#feedback_reponesec_show" aria-expanded="false" aria-controls="feedback_reponesec_show">
                    Caller Feedback<span class=" pull-right"></span></h4>
            </div>
        </div>
        <section class="collapse in" id="feedback_reponesec_show">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="feedback_fetched_by" class="col-md-4 control-label">Fetched By</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" disabled="disabled" value="{{isset($fdbk_saved_by_user) ? ($fdbk_saved_by_user->first_name . ' ' . $fdbk_saved_by_user->last_name) : '' }}">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="feedback_fetch_time" class="col-md-4 control-label">Fetch Time</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" disabled="disabled" value="{{date("d-m-Y H:i:s", $lead->caller_feedback_modify_at)}}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="caller_feedback_status" class="col-md-4 control-label">Feedback Status</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" disabled="disabled" value="{{ $lead->caller_feedback }}">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="feedback_fetch_time" class="col-md-4 control-label">Fetch Attempts</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" disabled="disabled" value="{{ $lead->caller_feedback_attempts }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group ">
                        <label for="caller_feedback_comments" class="col-md-2 control-label">Feedback Comments</label>
                        <div class="col-md-10">
                            <textarea id="caller_feedback_comments" class="form-control" disabled="disabled">{!! $lead->caller_feedback_comments !!}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @endif
@endif

</section>
@endsection

@section('footer_scripts')
<script type="text/javascript">
  $(document).ready(function () {
      $("#dispatchCollapseIcon").append('<span data-toggle="collapse" href="#maincoll" aria-expanded="false" aria-controls="maincoll" class="collicon topicon" ></span>')
      $(".fancybox").fancybox({
          openEffect  : 'none',
          closeEffect : 'none'
      });
//            $("#police_station_id").chosen();
//            $("#police_circle").chosen();
$("#reopen_reason").chosen();

});
  $("#btnReOpen").click(function(e)
  {
      message = '';
      error_detail = '';
      VALID = 0;
      var reopen_reason = $("#reopen_reason").val();
      if (reopen_reason == "") {
          error_message = "Please select reason";
          message += error_message + " \n";
          error_detail += "<li>" + error_message + "</li>";
          VALID = 1;
          var div = $('#reopen_reason').parents('.form-group');
          div.addClass("has-error");

      } else {
          var div = $('#reopen_reason').parents('.form-group');
          div.removeClass("has-error");
      }
      var reopen_comments = $("#reopen_comments").val();
      if (reopen_comments == "") {
          error_message = "Please enter comments";
          message += error_message + " \n";
          error_detail += "<li>" + error_message + "</li>";
          VALID = 1;
          var div = $('#reopen_comments').parents('.form-group');
          div.addClass("has-error");

      }
      else {
          var div = $('#reopen_comments').parents('.form-group');
          div.removeClass("has-error");
      }

      if (message != "") {
          alert(message);
          return false;
      }

    if (message == '')
    {
        var data = $("#reOpenForm").serialize();
        //$('#btnReOpen').attr("disabled", "disabled");
        $.ajax({
        url: '{{url('case_report/save_reopen')}}',
        type: 'get',
        dataType: 'json',
        data: data+"&lead_id={{$lead->lead_id}}",
        success: function (result) {

            if(result.error == 0) {
                alert(result.msg);
                location.reload();
            } else {
                alert(result.msg);
                $('#saveFeedback').removeAttr("disabled");
                $(this).show();
            }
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

  $("#btnCallerFeedbackForm").click(function (e) {
      var message = '';
      var error_detail = '';
      var VALID = 0;

      var caller_feedback_status    = $("#caller_feedback_status").val();
      var caller_feedback_comments  = $("#caller_feedback_comments").val();

      if (caller_feedback_status == "")
      {
          error_message = "Please Select Feedback Status";
          message += error_message + " \n";
          error_detail += "<li>" + error_message + "</li>";
          VALID = 1;
          var div = $('#caller_feedback_status').parents('.form-group');
          div.addClass("has-error");
      }else if(caller_feedback_status == 'Negative' && caller_feedback_comments == ""){

          error_message = "Please Provide Feedback Comments";
          message += error_message + " \n";
          error_detail += "<li>" + error_message + "</li>";
          VALID = 1;
          var div = $('#caller_feedback_comments').parents('.form-group');
          div.addClass("has-error");
          var div = $('#caller_feedback_status').parents('.form-group');
          div.removeClass("has-error");
      }
      else
      {
          var div = $('#caller_feedback_status').parents('.form-group');
          div.removeClass("has-error");
          var div = $('#caller_feedback_comments').parents('.form-group');
          div.removeClass("has-error");
      }
      if (message != "")
      {
          alert(message);
          return false;
      }
      else if (message == '')
      {
          $('#btnCallerFeedbackForm').attr("disabled", "disabled");

          var data = $("#callerFeedbackForm").serialize();
          $.ajax({
              url: '{{url('case_report/save_caller_feedback/ajax')}}',
              type: 'GET',
              dataType: 'JSON',
              data: data + "&lead_id={{$lead->lead_id}}",
              success: function (result)
              {
                  if (result.success)
                  {
                      alert(result.message);
                      location.reload();
                  }
                  else
                  {
                      alert(result.message);
                      $('#btnCallerFeedbackForm').removeAttr("disabled");
                      $(this).show();
                  }
              },
              error: function (error)
              {
                  console.log(error);
              }
          });
      }
  });

</script>
@endsection