@extends('layouts.admin_template')

@section('header_scripts')
@endsection

@section('top_form_buttons')
    <a href="{{ Route('menus.create') }}" class="btn btn-primary btn-sm pull-right"><i class="fa fa-plus"></i> Add Menu</a>
@endsection

@section('content')
    <div class="row">
            <div class="col-md-6" data-spy="affix" data-offset-top="170">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        Edit Menu Item: <strong>{{ $menu->title }}</strong>
                    </div>
                    <div class="panel-body">
                        <form method="post" action="{{ route('menus.update', $menu->id) }}" class="form-horizontal">
                            {{ csrf_field() }}
                            {{ method_field('patch') }}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('title') ? ' has-error' : '' }} required-field">
                                        <label for="title" class="col-md-3 control-label">Title</label>

                                        <div class="col-md-9">
                                            <input id="title" type="text" class="form-control"
                                                   name="title" value="{{ old('title', $menu->title) }}"/>

                                            @if ($errors->has('title'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('title') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('display_name') ? ' has-error' : '' }} required-field">
                                        <label for="display_name" class="col-md-3 control-label">Display Name</label>

                                        <div class="col-md-9">
                                            <input id="display_name" type="text" class="form-control" name="display_name"
                                                   value="{{ old('display_name', $menu->display_name) }}"/>

                                            @if ($errors->has('display_name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('display_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('icon') ? ' has-error' : '' }} required-field">
                                        <label for="icon" class="col-md-3 control-label">Icon</label>

                                        <div class="col-md-9">
                                            <select id="icon" class="select2 form-control" name="icon">
                                                <option value="">Select</option>
                                                @foreach($icons as $icon => $code)
                                                    <option value="{{ $icon }}" @if(old('icon', $menu->icon) == $icon) selected @endif data-icon="fa-{{ $icon }}">{{ ucwords(str_replace("-", " ", $icon)) }} </option>
                                                @endforeach
                                            </select>

                                            @if ($errors->has('icon'))
                                                <span class="help-block">
                                    <strong>{{ $errors->first('icon') }}</strong>
                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('parent_id') ? ' has-error' : '' }} required-field">
                                        <label for="parent_id" class="col-md-3 control-label">Parent Menu</label>

                                        <div class="col-md-9">
                                            <select id="parent_id" class="select2 form-control" name="parent_id">
                                                <option value="">Select</option>
                                                @foreach($all_menus as $menu_item)
                                                    <option value="{{ $menu_item->id }}" @if(old('parent_id', $menu->parent_id) == $menu_item->id) selected @endif data-icon="fa-{{ $menu_item->icon }}">{{ $menu_item->title }} </option>
                                                @endforeach
                                            </select>

                                            @if ($errors->has('parent_id'))
                                                <span class="help-block">
                                    <strong>{{ $errors->first('parent_id') }}</strong>
                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('route_name') ? ' has-error' : '' }} required-field">
                                        <label for="route_name" class="col-md-3 control-label">Route Name</label>

                                        <div class="col-md-9">
                                            <select id="route_name" class="select2 form-control" name="route_name">
                                                <option value="">Select</option>
                                                <option value="#" @if(old('route_name', $menu->route_name) == '#') selected @endif># [Not Applicable]</option>
                                                @foreach($all_routes as $route)
                                                    @if($route->getName() != "")
                                                        <option value="{{ $route->getName() }}" @if(old('route_name', $menu->route_name) == $route->getName()) selected @endif>{{ $route->getName() }} [{{ $route->uri() }}]</option>
                                                    @endif
                                                @endforeach
                                            </select>

                                            @if ($errors->has('route_name'))
                                                <span class="help-block">
                                    <strong>{{ $errors->first('route_name') }}</strong>
                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{--<div class="col-md-12">--}}
                                    {{--<div class="form-group {{ $errors->has('route_name') ? ' has-error' : '' }} required-field">--}}
                                        {{--<label for="route_name" class="col-md-3 control-label">Route Name</label>--}}

                                        {{--<div class="col-md-9">--}}
                                            {{--<input id="route_name" type="text" class="form-control" name="route_name"--}}
                                                   {{--value="{{ old('route_name', $menu->route_name) }}"/>--}}

                                            {{--@if ($errors->has('route_name'))--}}
                                                {{--<span class="help-block">--}}
                                                    {{--<strong>{{ $errors->first('route_name') }}</strong>--}}
                                                {{--</span>--}}
                                            {{--@endif--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('permission') ? ' has-error' : '' }} required-field">
                                        <label for="permission" class="col-md-3 control-label">Permission</label>

                                        <div class="col-md-9">
                                            <select id="permission" class="select2 form-control" name="permission">
                                                <option value="">Select</option>
                                                @foreach($permissions as $permission)
                                                    <option value="{{ $permission->slug }}" @if(old('permission', $menu->permission) == $permission->slug) selected @endif>{{ $permission->title }} [{{ $permission->slug }}]</option>
                                                @endforeach
                                            </select>

                                            @if ($errors->has('permission'))
                                                <span class="help-block">
                                    <strong>{{ $errors->first('permission') }}</strong>
                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('active') ? ' has-error' : '' }} required-field">
                                        <label for="active" class="col-md-3 control-label">Active</label>

                                        <div class="col-md-9">
                                            <select id="active" class="select2 form-control" name="active">
                                                <option value="">Select</option>
                                                <option value="0" @if(old('active', $menu->active) == 0) selected @endif>No</option>
                                                <option value="1" @if(old('active', $menu->active) == 1) selected @endif>Yes</option>
                                            </select>

                                            @if ($errors->has('active'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('active') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group {{ $errors->has('description') ? ' has-error' : '' }}">
                                        <label for="description" class="col-md-3 control-label">Description</label>

                                        <div class="col-md-9">
                                            <textarea id="description" type="text" class="form-control"
                                                      name="description"> {{ old('description', $menu->description) }}</textarea>

                                            @if ($errors->has('description'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('description') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-offset-3 col-md-9 bottom-margin">
                                <span class="text-muted"><em><span class="required-field-identifier">*</span> Indicates required field</em></span>
                            </div>
                            <div class="text-muted">Please note that making a parent menu item inactive will also make it's child menu items inactive and reset the menu's order.</div>
                            <div class="text-right" style="margin: 10px 20px 10px 0">
                                    <span>
                                        <button type="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Save</button>
                                    </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6 pull-right">
                @include('menus.manage')
            </div>
</div>
@endsection