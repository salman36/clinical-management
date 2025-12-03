@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.multiselect.css') }}"/>
@endsection

@section('top_form_buttons')
@endsection
<style>
    .ms-container .ms-selectable, .ms-container .ms-selection, .ms-container .ms-list{
        width:250px !important;
        height: 350px !important;
    }
    .ms-container{
        display: table !important;
        margin: 0 auto;
    }
</style>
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
    <form class="form-horizontal" method="post" action="{{ route('users.add_virtual_queue', $user->id)  }}">
        {{ csrf_field() }}
        <div class="row">
            <div class="col-md-12">
                <div class="form-group {{ $errors->has('virtual_queue_assigned') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12" style="display: none" id="select-cont">
                        <select multiple='multiple' name="virtual_queue_assigned[]" id="virtual_queue_assigned" class="form-control" size="20">
                            @foreach($virtual_queues as $vq)
                                <option  value="{{ $vq->virtual_queue }}"  @if(in_array($vq->virtual_queue, $arr_assign_virtual_queues)) selected @endif>{{ $vq->virtual_queue }} </option>
                                {{--<option value="{{ $agent->extension }}"  @if(in_array(old('client_id', $agent->extension), $agentData)) selected @endif>{{ $agent->extension }} - {{ str_limit($agent->full_name,20) }}</option>--}}
                            @endforeach
                        </select>

                        @if ($errors->has('agent_assigned'))
                            <span class="help-block">
                                    <strong>{{ $errors->first('agent_assigned') }}</strong>
                                </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="btn-toolbar">
            <a href="{{ route('users.index') }}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i>
                Cancel</a>
            <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
        </div>


    </form>
@endsection

@section('footer_scripts')
    <script>
        $(function () {
            @if(old('super_admin') == 'on')
                $('#super_admin').attr('checked', true);
            @endif

            $('#virtual_queue_assigned').multiSelect(
                {
                    selectableHeader: '<h4>Available</h4>',
                    selectedHeader: '<h4>Assigned</h4>'
                });

            $('#select-cont').show();


        });

    </script>
    <script type="text/javascript" src="{{ asset("js/jquery.multi-select.js") }}"></script>
@endsection
