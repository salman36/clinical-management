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

    <form method="post" action="{{ route('ivrfiles.update', $ivrfile->id) }}" class="form-horizontal" enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('patch') }}


        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">File Name</label>
                <div class="col-md-8">
                    <input type="text" class="form-control" name="file_name"
                           value="{{ old('file_name', $ivrfile->file_name) }}" disabled/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">File Detail</label>
                <div class="col-md-8">

                    <input type="text" class="form-control" value="{{ $ivrfile->file_detail }}" disabled/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">File Type</label>
                <div class="col-md-8">

                    <input id="file_type" type="text" class="form-control" name="file_type"
                           value="{{ old('file_type', $ivrfile->file_type) }}" disabled/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">Language</label>
                <div class="col-md-8">

                    <input id="language" type="text" class="form-control" name="language"
                           value="{{ old('language', $ivrfile->language) }}" disabled/>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">Client</label>
                <div class="col-md-8">
                    <input id="client_name" type="text" class="form-control" name="client_name"
                           value="{{ @old('client->client_name', $ivrfile->client->client_name) }}" disabled/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">Campaign</label>
                <div class="col-md-8">
                    <input id="campaign" type="text" class="form-control" name="campaign"
                           value="{{ old('campaign', $ivrfile->campaign) }}" disabled/>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">Creation Date</label>
                <div class="col-md-8">
                    {{--{{ \Carbon\Carbon::parse($ivrfile->created_at)->format('d/m/Y')}}--}}
                    <input type="text" class="form-control" value="{{$ivrfile->created_at}}" disabled/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="File Name" class="col-md-4 control-label">Modified Date</label>
                <div class="col-md-8">
                    <input type="text" class="form-control" value="{{$ivrfile->modified_at}}" disabled/>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('file_detail') ? ' has-error' : '' }} required-field">
                <label for="file_detail" class="col-md-4 control-label">File Detail</label>

                <div class="col-md-8">
                    <input id="file_detail" type="text" class="form-control" name="file_detail"  value="{{ old('file_detail', $ivrfile->file_detail) }}" required/>

                    @if ($errors->has('file_detail'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('file_detail') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('ivr_file') ? ' has-error' : '' }} required-field">
                <label for="ivr_file" class="col-md-4 control-label">IVR File</label>

                <div class="col-md-8">

                    <input id="ivr_file" type="file" class="form-control" name="ivr_file"/>

                    @if ($errors->has('ivr_file'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('ivr_file') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        {{--<div class="row">--}}

        {{--<div class="col-md-12">--}}
        {{--<div class="form-group {{ $errors->has('description') ? ' has-error' : '' }}">--}}
        {{--<label for="description" class="col-md-3 control-label">Description</label>--}}

        {{--<div class="col-md-9">--}}
        {{--<input id="file_detail" type="text" class="form-control" name="description"> {{ old('description', $menu->description) }}</input>--}}

        {{--@if ($errors->has('description'))--}}
        {{--<span class="help-block">--}}
        {{--<strong>{{ $errors->first('description') }}</strong>--}}
        {{--</span>--}}
        {{--@endif--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
        <div class="col-md-offset-3 col-md-9 bottom-margin">
            <span class="text-muted"><em><span class="required-field-identifier">*</span> Indicates required field</em></span>
        </div>

        <div class="text-right" style="margin-top: 10px">
                                    <span>
                                        <button type="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Save</button>
                                    </span>
        </div>
    </form>


@endsection