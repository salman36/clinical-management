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
    <form class="form-horizontal" method="post" action="{{ route('permissions.update', $permission->id) }}">
            {{ csrf_field() }}
            {{ method_field('patch') }}
            <div class="row" id="existing_module">
                <div class="col-md-6">
                    <div class="form-group {{ $errors->has('module') ? ' has-error' : '' }} required-field">
                        <label for="module" class="col-md-4 control-label">Module</label>

                        <div class="col-md-8">
                            <select id="module" class="select2 form-control" name="module">
                                <option value="">Select</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}" @if(old('module', $permission->parent_id) == $module->id) selected @endif>{{ $module->title }}</option>
                                @endforeach
                            </select>

                            @if ($errors->has('module'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('module') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <div class="checkbox col-md-10 col-md-offset-2">
                        <label>
                            <input type="checkbox" id="is_new" name="is_new"> Create A New Module
                        </label>
                    </div>
                </div>
            </div>
            <div class="row none" id="new_module_panel">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-heading"><strong>New Module</strong></div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group {{ $errors->has('module_title') ? ' has-error' : '' }} required-field">
                                        <label for="module_title" class="col-md-4 control-label">Module Title</label>

                                        <div class="col-md-8">
                                            <input id="module_title" type="text" class="form-control" name="module_title" value="{{ old('module_title') }}" />

                                            @if ($errors->has('module_title'))
                                                <span class="help-block">
                                            <strong>{{ $errors->first('module_title') }}</strong>
                                        </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group {{ $errors->has('module_slug') ? ' has-error' : '' }} required-field">
                                        <label for="module_slug" class="col-md-4 control-label">Module Slug</label>

                                        <div class="col-md-8">
                                            <input id="module_slug" type="text" class="form-control" name="module_slug" value="{{ old('module_slug') }}" />

                                            @if ($errors->has('module_slug'))
                                                <span class="help-block">
                                            <strong>{{ $errors->first('module_slug') }}</strong>
                                        </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('module_description') ? ' has-error' : '' }} required-field">
                                        <label for="module_description" class="col-md-2 control-label">Module Description</label>

                                        <div class="col-md-10">
                                            <textarea id="module_description" type="text" class="form-control" name="module_description"> {{ old('module_description') }}</textarea>

                                            @if ($errors->has('module_description'))
                                                <span class="help-block">
                                            <strong>{{ $errors->first('module_description') }}</strong>
                                        </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="checkbox col-md-10 col-md-offset-2">
                                            <label>
                                                <input type="checkbox" id="module_super_admin" name="module_super_admin"> This Module Is Visible To Super Admin Only
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group {{ $errors->has('title') ? ' has-error' : '' }} required-field">
                        <label for="title" class="col-md-4 control-label">Permission Title</label>

                        <div class="col-md-8">
                            <input id="title" type="text" class="form-control" name="title" value="{{ old('title', $permission->title) }}" required/>

                            @if ($errors->has('title'))
                                <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group {{ $errors->has('slug') ? ' has-error' : '' }} required-field">
                        <label for="slug" class="col-md-4 control-label">Permission Slug</label>

                        <div class="col-md-8">
                            <input id="slug" type="text" class="form-control" name="slug" value="{{ old('slug', $permission->slug) }}" required />

                            @if ($errors->has('slug'))
                                <span class="help-block">
                                            <strong>{{ $errors->first('slug') }}</strong>
                                        </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group {{ $errors->has('description') ? ' has-error' : '' }} required-field">
                        <label for="description" class="col-md-2 control-label">Permission Description</label>

                        <div class="col-md-10">
                            <textarea id="description" type="text" class="form-control" name="description" required> {{ old('description', $permission->description) }}</textarea>

                            @if ($errors->has('description'))
                                <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <div class="checkbox col-md-10 col-md-offset-2">
                            <label>
                                <input type="checkbox" id="super_admin" name="super_admin"> This Permission Is Visible To Super Admin Only
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-offset-2 col-md-10">
                    <span class="text-muted"><em><span class="required-field-identifier">*</span> Indicates required field</em></span>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 btn-toolbar">
                    <a href="{!! route('permissions.index') !!}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i> Cancel</a>
                    <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Update</button>
                </div>
            </div>
        </form>
@endsection

@section('footer_scripts')
    <script nonce="2726c7f26c">
        $(function () {
            @if(old('is_new') == 'on')
                $('#is_new').attr('checked', true);
            $('#module').attr('disabled', 'disabled');
            $('#module').val('');
            $('#existing_module').hide('');
            $('#new_module_panel').show('');
            @endif
            @if(old('super_admin', $permission->super_admin) == 'on')
                $('#super_admin').attr('checked', true);
            @endif
            @if(old('module_super_admin') == 'on')
                $('#module_super_admin').attr('checked', true);
            @endif
            $('input#is_new').on('change', function(){
                if ($('input#is_new').is(':checked')) {
                    $('#module').attr('disabled', 'disabled');
                    $('#module').val('');
                    $('#existing_module').hide('');
                    $('#new_module_panel').show('');

                } else {
                    $('#module').removeAttr('disabled');
                    $('#existing_module').show('');
                    $('#new_module_panel').hide('');
                }
            });
        });
    </script>
@endsection