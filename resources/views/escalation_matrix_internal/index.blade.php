@extends('layouts.admin_template')
@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/jquery.multiselect.css') }}"/>
@endsection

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
    <form class="form-horizontal" method="post" action="#">
        {{ csrf_field() }}

        <div class="col-12 col-lg-12">
            <div class="tab tab-primary">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#primary-tab-1" data-toggle="tab" role="tab" aria-selected="true">Complaint</a></li>
                    <li class="nav-item"><a class="nav-link" href="#primary-tab-2" data-toggle="tab" role="tab" aria-selected="false">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#primary-tab-3" data-toggle="tab" role="tab" aria-selected="false">Info</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="primary-tab-1" role="tabpanel">


                    </div>



                    <div class="tab-pane" id="primary-tab-2" role="tabpanel">
                        <h4 class="tab-title">Another one</h4>
                        <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor tellus eget condimentum rhoncus. Aenean massa. Cum sociis natoque
                            penatibus et magnis neque dis parturient montes, nascetur ridiculus mus.</p>
                        <p>Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate
                            eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo.</p>
                    </div>




                    <div class="tab-pane" id="primary-tab-3" role="tabpanel">
                        <h4 class="tab-title">One more</h4>
                        <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor tellus eget condimentum rhoncus. Aenean massa. Cum sociis natoque
                            penatibus et magnis neque dis parturient montes, nascetur ridiculus mus.</p>
                        <p>Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate
                            eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo.</p>
                    </div>




                </div>
            </div>
        </div>






        <br>
        <div class="row card">

            <div class="card-header col-md-12">
                <h5 class="card-title col-md-2">Level 1</h5>
                <div class="form-group col-md-2">
                    <input type="number" class="form-control" id="hours_lvl1" name="hours_level_1" placeholder="Password">
                </div>
                <div class="form-group col-me-1">
                    Hours
                </div>

            </div>



            <div class="col-md-6">
                <div class="form-group {{ $errors->has('user_reasons') ? ' has-error' : '' }} required-field">
                    <div class="col-md-12"  id="select-cont">
                        <select multiple='multiple' name="user_reasons[]" id="user_reasons" class="form-control select2"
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
    <script nonce="2726c7f26c">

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