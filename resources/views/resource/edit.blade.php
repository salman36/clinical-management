@extends('layouts.admin_template')
@section('top_form_buttons')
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
<form class="form-horizontal" method="post" action="{{ route('resource.update', $resource->id) }}">
    {{ csrf_field() }}
    {{ method_field('patch') }}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('district_id') ? ' has-error' : '' }} required-field">
                <label for="district_id" class="col-md-4 control-label">District</label>
                <div class="col-md-8">
                    <select id="district_id" required="" name="district_id" onchange="get_circle()" class="form-control" placeholder='Select District'>
                        @if(isset($user_districts))
                        <option value="">Select District</option>
                        @foreach($user_districts as $district)
                        <option value="{{ $district->id }}" @if( $district->id == $resource->district_id) selected   @endif>{{ $district->name }}</option>
                        @endforeach
                        @endif
                    </select>
                    @if ($errors->has('district_id'))
                    <span class="help-block">
                        <strong>{{ $errors->first('district_id') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('police_circle_id') ? ' has-error' : '' }} required-field">
                <label for="police_circle_id" class="col-md-4 control-label">Police Circle</label>
                <div class="col-md-8">
                    <select id="police_circle_id"  required="" name="police_circle_id" onchange="getPoliceStation()"  class="form-control" placeholder='Select Circle'>
                    </select>
                    @if ($errors->has('police_circle_id'))
                    <span class="help-block">
                        <strong>{{ $errors->first('police_circle_id') }}</strong>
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
                    <select id="police_station_id"  required="" name="police_station_id"  class="form-control" placeholder='Police Station'>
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
            <div class="form-group {{ $errors->has('resource_id') ? ' has-error' : '' }} required-field">
                <label for="resource_id" class="col-md-4 control-label">Resource ID</label>
                <div class="col-md-8">

                    <input disabled class="form-control" name="resource_id" value="{{ old('resource_id') == '' ? str_replace($resource->district_id, '', $resource->resource_id) : old('resource_id') }}"
                    />
                    @if ($errors->has('resource_id'))
                    <span class="help-block">
                        <strong>{{ $errors->first('resource_id') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('resource_name') ? ' has-error' : '' }}  required-field">
                <label for="resource_name" required="" class="col-md-4 control-label">Resource Name</label>

                <div class="col-md-8">
                    <input id="resource_name" type="text" class="form-control" name="resource_name"
                    value="{{ $resource->resource_name }}"/>

                    @if ($errors->has('resource_name'))
                    <span class="help-block">
                        <strong>{{ $errors->first('resource_name') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('resource_type') ? ' has-error' : '' }} required-field">
                <label for="resource_type" class="col-md-4 control-label">Resource Type</label>
                <div class="col-md-8">
                    <select name="resource_type" required="" id="resource_type" class="select2 form-control" >
                        @if(isset($resource_types))
                        <option value="">Select Resource Types</option>
                        @foreach($resource_types as $resource_type)
                        <option value="{{ $resource_type->name }}"
                            @if( $resource->resource_type == $resource_type->name  ) selected  @endif>
                            {{ $resource_type->name }}</option>
                            @endforeach
                            @endif
                        </select>
                        @if ($errors->has('resource_type'))
                        <span class="help-block">
                            <strong>{{ $errors->first('resource_type') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('phone_number') ? ' has-error' : '' }} required-field">
                    <label for="phone_number" class="col-md-4 control-label">Phone Number</label>
                    <div class="col-md-8">
                        <input id="phone_number" type="text"  maxlength="11" onkeypress="return event.charCode >= 48 && event.charCode <= 57"  class="form-control" name="phone_number" value="{{ $resource->phone_number}}" required>
                        @if ($errors->has('phone_number'))
                        <span class="help-block">
                            <strong>{{ $errors->first('phone_number') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('imei') ? ' has-error' : '' }} required-field">
                    <label for="imei" class="col-md-4 control-label">IMEI Number</label>
                    <div class="col-md-8">
                        <input id="imei" type="text" class="form-control" value="{{ old('imei') == '' ? $resource->imei : old('imei')  }}" name="imei"
                        required>
                        @if ($errors->has('imei'))
                        <span class="help-block">
                            <strong>{{ $errors->first('imei') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
             <div class="col-md-6">
            <div class="form-group {{ $errors->has('active') ? ' has-error' : '' }} required-field">
                <label for="active" class="col-md-4 control-label">Active</label>
                <div class="col-md-8">
                    <select name="active" required="" id="active" class="select2 form-control" >
                        <option value="1" @if( $resource->active == '1') selected=""  @endif>Yes</option>
                        <option value="0" @if( $resource->active == '0') selected=""  @endif>No</option>
                        </select>
                        @if ($errors->has('active'))
                        <span class="help-block">
                            <strong>{{ $errors->first('active') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-offset-2 col-md-10">
                <span class="text-muted"><em><span
                    class="required-field-identifier">*</span> Indicates required field</em></span>
                </div>
            </div>
            <div class="btn-toolbar">
                <a href="{{ URL::previous() }}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i>
                Cancel</a>
                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
            </div>
        </form>
        @endsection   
        @section('footer_scripts')
        <script>
            $(function () {

                get_circle();
                $('#district_id').on("change", function () {
                    get_circle();
                });
                $('#police_circle_id').on("change", function () {
                    getPoliceStation();
                });
            });
            $(document).ready(function () {

                $('#district_id').select2({
                    theme: "bootstrap",
                    width: "100%",
                    templateSelection: iformat,
                    templateResult: iformat,
                    allowHtml: true
                    ,placeholder: {
                        id: '-1', 
                        text: 'Select district'
                    }
                });
                $('#police_circle_id').select2({
                    theme: "bootstrap",
                    width: "100%",
                    templateSelection: iformat,
                    templateResult: iformat,
                    allowHtml: true
                    ,placeholder: {
                        id: '-1', 
                        text: 'Select Police Circle'
                    }
                });
                $('#police_station_id').select2({
                    theme: "bootstrap",
                    width: "100%",
                    templateSelection: iformat,
                    templateResult: iformat,
                    allowHtml: true
                    ,placeholder: {
                        id: '-1', 
                        text: 'Select Police Station'
                    }
                });
            });
            function getPoliceStation(){
                var police_circle = $('#police_circle_id').val();
                if (police_circle != "") {
                    var params = "police_circle_id=" + police_circle + "&selected=" + "{{ $resource->police_station_id ? $resource->police_station_id : '' }}";
                    $('#police_station_id').html("<option>Loading...</option>");
                    $.ajax({
                        type: "GET",
                        url: "{{ route('resource.getPoliceStation') }}",
                        data: params,
                        success: function (data) {

                            $("#police_station_id").empty();
                            $("#police_station_id").html(data);
                        },
                        error: function (data) {
                            console.log('Error:', data);
                        }
                    });
                }
            }
            function get_circle(){
                var district = $('#district_id').val();

                if (district != "") {
                    var params = "district_id=" + district + "&selected=" + "{{  $resource->police_circle_id ?  $resource->police_circle_id : '' }}";
                    $('#police_circle_id').html("<option>Loading...</option>");
                    $.ajax({
                        type: "GET",
                        url: "{{ route('resource.get_circle') }}",
                        data: params,
                        success: function (data) {

                            $("#police_circle_id").empty();
                            $("#police_circle_id").html(data);
                            getPoliceStation();
                        },
                        error: function (data) {
                            console.log('Error:', data);
                        }
                    });
                }
            }
        </script>
        @endsection