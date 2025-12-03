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

    <form method="post" action="{{ route('ivrvariables.update', $ivrvariable->id) }}" class="form-horizontal" >
        {{ csrf_field() }}
        {{ method_field('patch') }}

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('var_name') ? ' has-error' : '' }} required-field">
                <label for="file_detail" class="col-md-4 control-label">Variable Name</label>

                <div class="col-md-8">
                    <input id="var_name" type="text" class="form-control" name="var_name"
                           value="{{ old('var_name', $ivrvariable->var_name) }}" required/>

                    @if ($errors->has('var_name'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('var_name') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('var_value') ? ' has-error' : '' }} required-field">
                <label for="file_detail" class="col-md-4 control-label">Variable Value</label>

                <div class="col-md-8">
                    <input id="var_value" type="text" class="form-control" name="var_value"
                           value="{{ old('var_value', $ivrvariable->var_value) }}" required/>

                    @if ($errors->has('var_value'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('var_value') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('var_is_changeable') ? ' has-error' : '' }} ">
                <label for="Language" class="col-md-4 control-label">Is Changeable</label>
                <div class="col-md-8">
                    <select name="var_is_changeable" id="var_is_changeable" class="select2 form-control">
                        <option value="">Select</option>
                        <option value="Y" @if(old('var_is_changeable', $ivrvariable->var_is_changeable) == 'Y') selected @endif>Yes</option>
                        <option value="N" @if(old('var_is_changeable', $ivrvariable->var_is_changeable) == 'N') selected @endif>No</option>
                    </select>
                    @if ($errors->has('var_is_changeable'))
                        <span class="help-block">
                            <strong>{{ $errors->first('var_is_changeable') }}</strong>
                        </span>
                    @endif

                </div>
            </div>
        </div>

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