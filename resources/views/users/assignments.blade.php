@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.multiselect.css') }}"/>
@endsection

@section('top_form_buttons')
@endsection
<style>
    .ms-container .ms-selectable, .ms-container .ms-selection, .ms-container .ms-list {
        width: 250px !important;
        height: 350px !important;
    }

    .ms-container {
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
    <form class="form-horizontal" method="post" action="{{ route('users.assignment_store', $id)  }}">
        {{ csrf_field() }}

        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('user_reasons') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12" style="display: none" id="select-cont">
                        <select multiple='multiple' name="user_reasons[]" id="user_reasons" class="form-control"
                                size="20" required>
                            @foreach($reasons as $reason)
                                <option value="{{ $reason->id }}">{{ $reason->name }} </option>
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


            <div class="col-md-6">
                <div class="form-group {{ $errors->has('user_sub_reasons') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12" id="select-cont-sub">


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

            $('#user_reasons').multiSelect(
                {
                    selectableHeader: '<h4>Available Reasons</h4>',
                    selectedHeader: '<h4>Assigned Reasons</h4>',
                    afterSelect: function (values) {

                        var selected_values = $('#user_reasons').val();
                        getSubReasons(selected_values);

                    },
                    afterDeselect: function (values) {
                        var selected_values = $('#user_reasons').val();
                        getSubReasons(selected_values);
                    }
                });
            // $('#user_sub_reasons').multiSelect(
            //     {
            //         selectableHeader: '<h4>Available Sub-Reasons</h4>',
            //         selectedHeader: '<h4>Assigned Sub-Reasons</h4>'
            //     });
            $('#select-cont').show();
            $('#select-cont-sub').show();


        });

        function getSubReasons(reason_ids) {
            $("#user_sub_reasons").html("");
            $("#ms-user_sub_reasons ul.ms-list").html("");
            $.ajax({
                type: "POST",
                url: '{{route('users.get_sub_reasons')}}',
                data: {selected_values: reason_ids},
                success: function (result) {

                    $("#select-cont-sub").html(result.html);
                    $('#user_sub_reasons').multiSelect(
                        {
                            selectableHeader: '<h4>Available Sub-Reasons</h4>',
                            selectedHeader: '<h4>Assigned Sub-Reasons</h4>'
                        });
                    //$("#ms-user_sub_reasons ul.ms-list").html(result.ul);
                }
            });
        }
    </script>
    <script type="text/javascript" src="{{ asset("js/jquery.multi-select.js") }}"></script>
@endsection