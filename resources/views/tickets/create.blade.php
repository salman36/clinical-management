@extends('layouts.admin_template')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}" />
@endsection

{{-- @section('top_form_buttons')
@if(Auth::user()->can('inquiry_question_listing'))
<a href="{{ route("inquiry.qlisting") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-list"></i> Question Listing</a>
@endif
@if(Auth::user()->can('inquiry_add_question'))
<a href="{{ route("inquiry.addquestion") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Question</a>
@endif
@if(Auth::user()->can('inquiry_listing'))
<a href="{{ route("inquiry.listing") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-list"></i> Inquiry Listing</a>
@endif
@endsection --}}

@section('content')
<div class="row">
    <div class="col-md-12">
        @if(Session::has('flash_message'))
            @if(Session::get('flash_message') != "")
            <div class="alert alert-success">
                {{Session::get('flash_message')}}
            </div>
            @endif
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
<form class="form-horizontal" method="post" action="{{ route('ticket.saveform') }}" onsubmit="return validateForm()">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('skill') ? ' has-error' : '' }}">
                <label for="skill" class="col-md-4 control-label">Skill</label>

                <div class="col-md-8">
                    <select name="skill" id="skill" data-placeholder="Select Skill" class="form-control select2">
                        <option value="">Select Skill</option>
                        @if( isset($queues) && (count($queues)>0))
                        @foreach($queues as $queue)
                        <?php
                        $selectedTtype = old("skill") != "" ? old("skill") : '';
                        $selected = "";
                        if ($queue->campaign == $selectedTtype) {
                            $selected  = "selected=selected";
                        }
                        ?>
                        <option value="{{$queue->campaign}}" {{$selected}}>{{$queue->campaign}}</option>
                        @endforeach

                        @endif
                    </select>
                    @if ($errors->has('skill'))
                    <span class="help-block">
                        <strong>{{ $errors->first('skill') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="first_name" class="col-md-4 control-label">Student Name</label>

                <div class="col-md-8">
                    <input id="first_name" type="text" class="form-control" name="first_name" value="{{ old('first_name') }}" />
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="field2" class="col-md-4 control-label">Student ID</label>

                <div class="col-md-8">
                    <input id="field2" type="text" class="form-control" name="field2" value="{{ old('field2') }}" />
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="field3" class="col-md-4 control-label">CNIC</label>

                <div class="col-md-8">
                    <input id="field3" type="text" class="form-control" name="field3" value="{{ old('field3') }}" />
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="emp_id" class="col-md-4 control-label">Emp. ID</label>

                <div class="col-md-8">
                    <input id="emp_id" type="text" class="form-control" name="emp_id" value="{{ old('emp_id') }}" />
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('contact_number') ? ' has-error' : '' }}">
                <label for="contact_number" class="col-md-4 control-label">Contact Number</label>
                <div class="col-md-8">
                    <input id="contact_number" type="text" class="form-control" name="contact_number" value="{{ old('contact_number') }}" />
                    @if ($errors->has('contact_number'))
                    <span class="help-block">
                        <strong>{{ $errors->first('contact_number') }}</strong>
                    </span>
                @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="email" class="col-md-4 control-label">Email</label>

                <div class="col-md-8">
                    <input id="email" type="text" class="form-control" name="email" value="{{ old('email') }}" />
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="age" class="col-md-4 control-label">Age</label>

                <div class="col-md-8">
                    <input id="age" type="text" class="form-control" name="age" value="{{ old('age') }}" />
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="other" class="col-md-4 control-label">Other</label>

                <div class="col-md-8">
                    <input id="other" type="text" class="form-control" name="other" value="{{ old('other') }}" />
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="field5" class="col-md-4 control-label">Parent Name</label>

                <div class="col-md-8">
                    <input id="field5" type="text" class="form-control" name="field5" value="{{ old('field5') }}" />
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="parent_type" class="col-md-4 control-label">Parent Type</label>

                <div class="col-md-8">
                    <select name="parent_type" id="parent_type" data-placeholder="Select parent type" class="form-control select2">
                        <option value="">Select Parent Type</option>
                        <?php

                        $selectedTtype = old("parent_type") != "" ? old("parent_type") : '';
                        $selected1 = "";
                        $selected2 = "";
                        if ("Potential Parent" == $selectedTtype) {
                            $selected1  = "selected=selected";
                        }elseif("Existing Parent" == $selectedTtype){
                            $selected2  = "selected=selected";
                        }
                        ?>
                        <option value="Potential Parent" {{ $selected1 }}>Potential Parent</option>
                        <option value="Existing Parent" {{ $selected2 }}>Existing Parent</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="field4" class="col-md-4 control-label">Teacher Name</label>

                <div class="col-md-8">
                    <input id="field4" type="text" class="form-control" name="field4" value="{{ old('field4') }}" />
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="field1" class="col-md-4 control-label">Class</label>

                <div class="col-md-8">
                    <input id="field1" type="text" class="form-control" name="field1" value="{{ old('field1') }}" />
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('type') ? ' has-error' : '' }}">
                <label for="type" class="col-md-4 control-label">Type</label>

                <div class="col-md-8">
                    <select name="type" id="type" data-placeholder="Select Type" class="form-control select2">
                        <option value="">Select Type</option>
                        @if( isset($ticket_types) && (count($ticket_types)>0))
                        @foreach($ticket_types as $tp)
                        <?php

                        $selectedTtype = old("type") != "" ? old("type") : '';
                        $selected = "";
                        if ($tp->id == $selectedTtype) {
                            $selected  = "selected=selected";
                        }
                        ?>
                        <option value="{{$tp->id}}" {{$selected}}>{{$tp->name}}</option>
                        @endforeach

                        @endif
                    </select>
                    @if ($errors->has('type'))
                    <span class="help-block">
                        <strong>{{ $errors->first('type') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('ticket_flow') ? ' has-error' : '' }}">
                <label for="ticket_flow" class="col-md-4 control-label">Ticket Flow</label>

                <div class="col-md-8">
                    <select name="ticket_flow" id="ticket_flow" data-placeholder="Select ticket flow" class="form-control select2">
                        <option value="">Select Flow</option>
                        <option value="external">External</option>
                        <option value="internal">Internal</option>
                    </select>
                    @if ($errors->has('ticket_flow'))
                    <span class="help-block">
                        <strong>{{ $errors->first('ticket_flow') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="call_cate" class="col-md-4 control-label">Category</label>

                <div class="col-md-8">
                    <select name="call_cate" id="call_cate" data-placeholder="Select parent type" class="form-control select2">
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="subcategory" class="col-md-4 control-label">Sub Category</label>

                <div class="col-md-8">
                <select name="subcategory" id="subcategory_id" data-placeholder="Select Sub Category" class="form-control">
              </select>
                </div>
            </div>
        </div>   
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('region') ? ' has-error' : '' }}">
                <label for="region" class="col-md-4 control-label">Region</label>

                <div class="col-md-8">
                    <select name="region" id="region" data-placeholder="Select Type" class="form-control select2">
                        <option value="">Select Region</option>
                        @if( isset($regions) && (count($regions)>0))
                        @foreach($regions as $region)
                        <?php

                        $selectedTtype = old("region") != "" ? old("region") : '';
                        $selected = "";
                        if ($region->id == $selectedTtype) {
                            $selected  = "selected=selected";
                        }
                        ?>
                        <option value="{{$region->id}}" {{$selected}}>{{$region->name}}</option>
                        @endforeach

                        @endif
                    </select>
                    @if ($errors->has('region'))
                    <span class="help-block">
                        <strong>{{ $errors->first('region') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="city" class="col-md-4 control-label">City</label>
                <div class="col-md-8">
                    <select name="city_id" id="city_id" data-placeholder="Select City" class="form-control select2">
                        <option value="">Select City</option>
                        @if( isset($cities) && (count($cities)>0))
                        @foreach($cities as $city)
                        <?php
                        $selectedTtype = old("city_id") != "" ? old("city_id") : '';
                        $selected = "";
                        if ($city->id == $selectedTtype) {
                            $selected  = "selected=selected";
                        }
                        ?>
                        <option value="{{$city->id}}" {{$selected}}>{{$city->name}}</option>
                        @endforeach

                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="priority_name" class="col-md-4 control-label">Priority</label>
                <div class="col-md-8">
                    <select name="priority_name" id="priority_name" data-placeholder="Select priority" class="form-control select2">
                        <option value="">Select Priority</option>
                        @if( isset($priorities) && (count($priorities)>0))
                            @foreach($priorities as $priority)
                            <?php

                            $selectedPtype = old("priority_name") != "" ? old("priority_name") : '';
                            $selected = "";
                            if ($priority->id == $selectedPtype) {
                                $selected  = "selected=selected";
                            }
                            ?>
                            <option value="{{$priority->id}}" {{$selected}}>{{$priority->name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('campus') ? ' has-error' : '' }}">
                <label for="campus" class="col-md-4 control-label">Campus Name</label>
                <div class="col-md-8">
                    <select name="campus" id="campus" data-placeholder="Select Campus" class="form-control select2 campus">
                        <option value="">Select Campus</option>
                    </select>
                    @if ($errors->has('campus'))
                    <span class="help-block">
                        <strong>{{ $errors->first('campus') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="school_id" class="col-md-4 control-label">School</label>
                <div class="col-md-8">
                <select name="school_id" id="school_id" data-placeholder="Select School" class="form-control school">
              </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="cro_comments" class="col-md-4 control-label">Comments</label>
                <div class="col-md-8">
                    <textarea class=" form-control cro_comments" name="cro_comments">@if(isset($ticket->cro_comments)) {{ $ticket->cro_comments }} @endif</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="btn-toolbar">
            <a href="{{ URL::previous() }}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i> Cancel</a>
            <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
        </div>
    </div>
</form>
@endsection

@section('footer_scripts')
<script nonce="2726c7f26c">
    $(document).ready(function() {

    });

    function ajaxGetOption(obj, url, append_id) {
        var selected_item = $(obj).val();
        console.log(selected_item);
        $("#loader_show").show();
        $('#' + append_id).append([]);
        $('#' + append_id).trigger('change');
        $.ajax({
            type: "POST",
            dataType: "html",
            url: url,
            data: {
                city_id: selected_item,
                "_token": "{{ csrf_token() }}"
            },
            success: function(result) {
                $('#' + append_id).html(result);
                $('#' + append_id).trigger('change');
                $("#loader_show").hide();
            }
        });
    }

    function validateForm() {

    }
    function getcampus(region) {
        if (region != '') {
            $('.campus ').empty();
            $('.campus').append("<option value='' >Loading...</option>");
            let $ticket_flow = $('#ticket_flow').val();
            $.ajax({
                    url:"{{ route('ticket.campusList')}}",    //the page containing php script 
                    type: "get",    //request type,
                    data: {region: region, ticket_flow :$ticket_flow},
                    success:function(result){
                        $('.campus ').empty();
                        $('.campus').append(result);
                        $('.school ').empty();
                        $('.school').append(result);
                    }
                });
        }else{
            // alertMessage('Please Select Region', "warning");
        }
    }
    $("#region").change(function(){
        getcampus($("#region").val())
    });

     $('#call_cate').on('change', function () {
                var categoryId = this.value;
               $('#subcategory_id').empty();
                $.ajax({
                    url: "{{url('tickets/subcategory')}}",
                    type: "get",
                    data: {
                        categoryId: categoryId,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                     $('#subcategory_id').empty();

                     $('#subcategory_id').html('<option  value="">-- Select Sub Category --</option>');
                        $.each(res.category, function (key, value) {
                            $("#subcategory_id").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });

            // $('#region').on('change', function () {
            //     var regionId = this.value;
            //   $("#city-dropdown").html('');
            //     $.ajax({
            //         url: "{{url('tickets/campus')}}",
            //         type: "get",
            //         data: {
            //             regionId: regionId,
            //             _token: '{{csrf_token()}}'
            //         },
            //         dataType: 'json',
            //         success: function (res) {
            //          $('#school_id').empty();
            //          $('#school_id').html('<option  value="">-- Select School --</option>');
            //             $.each(res.campus, function (key, value) {
            //                 $("#school_id").append('<option value="' + value
            //                     .id + '">' + value.name + '</option>');
            //             });
            //          }
            //     });
            // });


            $('#ticket_flow').on('change', function () {
                var categoryId = this.value;
               $('#call_cate').empty();
               $('#subcategory_id').empty();
                $.ajax({
                    url: "{{url('ticket/getCategory')}}",
                    type: "get",
                    data: {
                        categoryId: categoryId,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        console.log(res);
                     $('#call_cate').empty();

                     $('#call_cate').html('<option  value="">-- Select Category --</option>');
                        $.each(res, function (key, value) {
                            $("#call_cate").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });

</script>
{{-- --}}


<script type="text/javascript" src="{{ asset("multiselect-two-sides/dist/js/multiselect.js") }}"></script>
@endsection