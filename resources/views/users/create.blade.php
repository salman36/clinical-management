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
    <form class="form-horizontal" method="post" action="{{ route('users.store') }}">
        {{ csrf_field() }}
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('username') ? ' has-error' : '' }} required-field">
                    <label for="username" class="col-md-4 control-label">Username</label>

                    <div class="col-md-8">
                        <input id="username" type="text" class="form-control" name="username"
                               value="{{ old('username') }}"/>
                        @if ($errors->has('username'))
                            <span class="help-block">
                                <strong>{{ $errors->first('username') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('first_name') ? ' has-error' : '' }} required-field">
                    <label for="first_name" class="col-md-4 control-label">First Name</label>

                    <div class="col-md-8">
                        <input id="first_name" type="text" class="form-control" name="first_name"
                               value="{{ old('first_name') }}" required/>

                        @if ($errors->has('first_name'))
                            <span class="help-block">
                                            <strong>{{ $errors->first('first_name') }}</strong>
                                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('last_name') ? ' has-error' : '' }} required-field">
                    <label for="last_name" class="col-md-4 control-label">Last Name</label>

                    <div class="col-md-8">
                        <input id="last_name" type="text" class="form-control" name="last_name"
                               value="{{ old('last_name') }}" required/>

                        @if ($errors->has('last_name'))
                            <span class="help-block">
                                            <strong>{{ $errors->first('last_name') }}</strong>
                                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }} required-field">
                    <label for="email" class="col-md-4 control-label">Email</label>

                    <div class="col-md-8">
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}"
                               required/>

                        @if ($errors->has('email'))
                            <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('contact_number') ? ' has-error' : '' }} required -field">
                    <label for="contact_number" class="col-md-4 control-label">Contact Number</label>

                    <div class="col-md-8">
                        <input  type="text" maxlength="11" id="contact_number"  class="form-control" name="contact_number"
                               value="{{ old('contact_number') }}" />

                        @if ($errors->has('contact_number'))
                            <span class="help-block">
                                            <strong>{{ $errors->first('contact_number') }}</strong>
                                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('roles') ? ' has-error' : '' }} required-field">
                    <label for="roles" class="col-md-4 control-label">Roles</label>

                    <div class="col-md-8">
                        <select name="roles[]" id="roles" class="select2 form-control" multiple>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                        @if(old('roles') && in_array($role->id, old('roles'))) selected @endif>{{ $role->title }}</option>
                            @endforeach
                        </select>

                        @if ($errors->has('roles'))
                            <span class="help-block">
                                        <strong>{{ $errors->first('roles') }}</strong>
                                    </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }} required-field">
                    <label for="password" class="col-md-4 control-label">Password</label>

                    <div class="col-md-8">
                        <input id="password" type="password" class="form-control" name="password" required>

                        @if ($errors->has('password'))
                            <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('password_confirmation') ? ' has-error' : '' }} required-field">
                    <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>
                    <div class="col-md-8">
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                               required>
                        @if ($errors->has('password_confirmation'))
                            <span class="help-block">
                                <strong>{{ $errors->first('password_confirmation') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group {{ $errors->has('twofa_type') ? ' has-error' : '' }}">
                    <label for="twofa_type" class="col-md-4 control-label">Authentication Method</label>
                    <div class="col-md-8">
                        <select id="twofa_type" class="select2 form-control" name="twofa_type">
                            @foreach($twofa_types as $id => $title)
                                <option value="{{ $id }}" @if(old('twofa_type') == $id) selected @endif>{{ $title }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('twofa_type'))
                            <span class="help-block">
                                <strong>{{ $errors->first('twofa_type') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <div class="row">






        <div class="row">
            @if(auth()->user()->isSuperAdmin())
            <div class="col-md-6">
                <div class="form-group">
                    <div class="checkbox col-md-10 col-md-offset-2">
                        <label>
                            <input type="checkbox" id="super_admin" name="super_admin"> Is Super Admin
                        </label>
                    </div>
                </div>
            </div>
            @endif
{{--            <div class="col-md-6">--}}
{{--                <div class="form-group">--}}
{{--                    <div class="checkbox col-md-10 col-md-offset-2">--}}
{{--                        <label>--}}
{{--                            <input type="checkbox" id="all_data_access" name="all_data_access"> Can Access All Data--}}
{{--                        </label>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
        <div class="row">
            <div class="col-md-offset-2 col-md-10">
                <span class="text-muted"><em><span
                                class="required-field-identifier">*</span> Indicates required field</em></span>
            </div>
        </div>

        <div class="btn-toolbar">
            <a href="{!! route('users.index') !!}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i>
                Cancel</a>
            <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
        </div>
    </form>
@endsection

@section('footer_scripts')
    <script nonce="2726c7f26c">
        function getHospitals() {
            var dbSelect = $('#hospital_id');
            addLoadSpiner(dbSelect);
            dbSelect.empty();
            var province_id = $("#province_id").val();
            var selected = "";
            $form = $("#dashboard_form").serialize();
            var url = '{{url("/")}}/users/get_hospitals?province_id=' + province_id;
            $.ajax({
                type : "POST",
                url : url,
                //data : $("#postcontent").serialize(),
                beforeSend : function() {

                },
                success : function(response) {
                    alert(response);
                    $("#return_update_msg").html(response);
                    $(".post_submitting").fadeOut(1000);
                }
            });
            e.preventDefault();
            // dbSelect.append(data);
            // hideLoadSpinner(dbSelect);
        }
    </script>
@endsection