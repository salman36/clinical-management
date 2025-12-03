@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
    <script src="{{ asset('js/jquery-repeater.min.js') }}" type="text/javascript"></script>
    {{--    <script src="{{ asset('js/bootstrap-multiselect.js') }}" type="text/javascript"></script>--}}

@endsection

<style>
    .ms-container {
        display: table !important;
        margin: 0 auto;
    }

    .remove_input .col-md-3 {
        padding: 0px 20px 0px 15px !important;
    }

    .remove_output .col-md-3 {
        padding: 0px 20px 0px 15px !important;
    }
</style>
@section('top_form_buttons')
    <a href="{{ url("escalation_matrix") }}" class="btn btn-primary btn-sm pull-right right-margin"><i
                class="fa fa-list"></i> Escalation Matrix</a>
@endsection
@section('content')
    {{--    <form class="form-horizontal" method="post" action="{{route('escalation_matrix.store')}}">--}}
    <div class="col-12 col-lg-12">
        <div class="tab tab-primary">
            {{-- end loop through all escalation types and genrate tabs --}}

            <div style="text-align:center; margin:10px 0 200px  0;display: none " id="loader_show">
                <img src="{{url('images/805.gif')}}" height="100px" width="100px" alt="Loading" height="42"
                     width="42" style="position: fixed;
    display: inline-block;
    margin: 120px 0 0 -100px;
    z-index: 10012;">
            </div>

            {{-- send ajax call and generate html into cc_escalation matrix and append generated html into data id --}}
            <div class="tab-content">
                    <form class="form-repeat form- inline" id="sensitive_escalation" method="post">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
            
                        <div class="row">
                            <div class="col-md-12" style="margin: 12px 0px 13px 0px;">
                                <legend>Sensitive Assigment Matrix</legend>
                            </div>
                        </div>
                        @foreach ($regions as $region)
                        @php
                            $escalation_users  = [];
                           
                         
                            foreach($escalations as $escalation){
                                
                                if($escalation->region_id == $region->id){
                                    $escalation_users   = explode(",", $escalation->user_ids);
                                    break;
                                }
                            } 
                        @endphp
                        <input type="hidden" value="{{$region->id}}" name="{{$region->name}}">
                            <div class="{{$region->name."_sensitive_level"}}">
                                <div class="row">
                                    <div class="col-md-12 sub-form-group" style="margin: 12px 0px 13px 0px;">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="region" style="font-size: 12px">Region</label>
                                                <label for="region" class="form-control">{{$region->name}}</label>
                                                
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="{{strtolower($region->name)."_user_ids"}}" style="font-size: 12px">Users</label><br>
                                                <select id="{{strtolower($region->name)."_user_ids"}}" class="form-control multiselect-bs3" name="{{strtolower($region->name)."_user_ids[]"}}" multiple>
                                                    @foreach ($roleSensitive_users as $sensitive_user)
                                                        <option value="{{ $sensitive_user->id }}" @if (in_array($sensitive_user->id, $escalation_users)) {{"selected"}}@endif>{{ $sensitive_user->username }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="hours" style="font-size: 12px">Hours</label>
                                                <input type="number" class="tab-hours form-control" min="1" max="999" value="{{ $sensitive_secs }}" name="{{strtolower($region->name)."_sensitive_secs"}}" aria-label="Hours"> </div>
                                        </div> --}}
                                        {{-- <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-1 col-sm-1"> <a href="#" id="delete_sensitive" style="margin-top: 28px;" class="btn btn-danger" data-repeater-delete=""><i class="fa fa-trash"></i> </a> </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>  
                        @endforeach
                        <div class="row">
                            <div class="col-md-12" id="sensitive_escalation_messages""></div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" style="margin: 12px 0px 13px 0px;">
                                <div class="form-actions">
                                    <input type="button" id="saveSensitiveEscalation" class="btn btn-primary btn-sm" value="Save Escalation"
                                    />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

@endsection
@section('footer_scripts')
    <script type="application/javascript">
        $(document).ready(function () {
            
            $(".multiselect-bs3").multiselect({
            enableFiltering: true,
            includeSelectAllOption: true,
            maxHeight: 400,
                maxWidth :100,
                dropUp: false,
                // nonSelectedText: 'Select Category'
            });
        });


        /* save by form name */
       
        $(document).on("click", "#saveSensitiveEscalation", function(event) {
            
            if (confirm('Are you sure you want to save escalation?')) {

                $("#loader_show").show();
                var param = $("#sensitive_escalation").serialize();
                //param.push({formid: formid});
                $.ajax({
                    type: "POST",
                    url: "{{route('role_sensitive_escalation.store')}}",
                    data: param,
                    beforeSend: function (xhr, settings) {
                        settings.data += '&formid=sensitive_escalation';
                    },
                    success: function (data) {
                        $("#sensitive_escalation_messages").html(data);
                        //alert(data);
                        $("#loader_show").hide();
                    }
                });

            }
        });

    </script>
@endsection
