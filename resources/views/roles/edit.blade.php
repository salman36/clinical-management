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
    <form class="form-horizontal" method="post" action="{{ route('roles.update', $role->id) }}">
            {{ csrf_field() }}
            {{ method_field("patch") }}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group {{ $errors->has('title') ? ' has-error' : '' }} required-field">
                        <label for="title" class="col-md-4 control-label">Title</label>

                        <div class="col-md-8">
                            <input id="title" type="text" class="form-control" name="title" value="{{ old('title', $role->title) }}" />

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
                        <label for="slug" class="col-md-4 control-label">Slug</label>

                        <div class="col-md-8">
                            <input id="slug" type="text" class="form-control" name="slug" value="{{ old('slug', $role->slug) }}" disabled />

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
                        <label for="description" class="col-md-2 control-label">Description</label>

                        <div class="col-md-10">
                            <textarea id="description" type="text" class="form-control" name="description" required>{{ old('description', $role->description) }}</textarea>

                            @if ($errors->has('description'))
                                <span class="help-block">
                                            <strong>{{ $errors->first('description', $role->description) }}</strong>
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
                                <input type="checkbox" id="super_admin" name="super_admin"> This Role Is Visible To Super Admin Only
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group {{ $errors->has('selected_permissions') ? ' has-error' : '' }} required-field">
                        <label for="description" class="col-md-2 control-label">Permissions</label>

                        <div class="col-md-10">
                            <input type="hidden" id="selected_permissions" name="selected_permissions">
                            <div id="permissions">
                                <ul>
                                    @foreach($permissions as $permission)
                                        @if($permission->permissions()->count() > 0)
                                            <li id="{{ $permission->id }}">{{ $permission->title }}
                                                <ul>
                                                    @foreach($permission->permissions as $sub_permission)
                                                        <li @if(in_array($sub_permission->id, old('selected_permissions', array_pluck($role->permissions->toArray(), 'id')))) data-jstree='{"selected":true}' @endif id="{{ $sub_permission->id }}">{{ $sub_permission->title }} {{ ($sub_permission->description != '' ? '[' . $sub_permission->description . ']' : "") }}</li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li @if(in_array($permission->id, old('selected_permissions', array_pluck($role->permissions->toArray(), 'id')))) data-jstree='{"selected":true}' @endif id="{{ $permission->id }}">{{ $permission->title }} {{ ($permission->description != '' ? '[' . $permission->description . ']' : "") }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>

                            @if ($errors->has('selected_permissions'))
                                <span class="help-block">
                                            <strong>{{ $errors->first('selected_permissions') }}</strong>
                                        </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-offset-2 col-md-10">
                    <span class="text-muted"><em><span class="required-field-identifier">*</span> Indicates required field</em></span>
                </div>
            </div>
            <div class="btn-toolbar">
                <a href="{!! route('roles.index') !!}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left fa-fw"></i>Cancel</a>
                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save fa-fw"></i> Save</button>
            </div>
        </form>
@endsection

@section('footer_scripts')
    <link rel="stylesheet" href="{{ asset('assets/jstree/dist/themes/default/style.min.css') }}" />
    <script src="{{ asset('assets/jstree/dist/jstree.min.js') }}"></script>
    <script nonce="2726c7f26c">
        $(function () {
            @if($role->super_admin == true)
                $('#super_admin').attr('checked', true);
            @endif
            $('#permissions').jstree({
                'plugins': ["checkbox"],
                "core": {
                    "themes": {
                        "icons": false
                    }
                }
            })
                .on('changed.jstree', function (e, data) {
                    var i, j, r = [];
                    for(i = 0, j = data.selected.length; i < j; i++) {
                        r.push(data.instance.get_node(data.selected[i]).id);
                    }
                    $('#selected_permissions').val(r);
                })
        });
    </script>
@endsection