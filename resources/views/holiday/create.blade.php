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
<form class="form-horizontal" method="post" action="{{ route('gazetted_holiday.store') }}">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('holiday_date') ? ' has-error' : '' }} required-field">
                <label for="holiday_date" class="col-md-4 control-label">Holiday Date</label>

                <div class="col-sm-7 holidays_css">
                    <div class="form-group">
                        <div class='input-group date' id='datetimepicker1'>
                            <input id="holiday_date" type="text" class="form-control" name="holiday_date"  value="{{ old('holiday_date') }}" required/>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                            </span>
                        </div>
                    </div>

                    @if ($errors->has('holiday_date'))
                    <span class="help-block">
                        <strong>{{ $errors->first('holiday_date') }}</strong>
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('details') ? ' has-error' : '' }} required-field">
                <label for="details" class="col-md-4 control-label">Details</label>
                <div class="col-md-8">
                    <input id="details" type="text" class="form-control" name="details" value="{{ old('details') }}" required/>
                    @if ($errors->has('details'))
                    <span class="help-block">
                        <strong>{{ $errors->first('details') }}</strong>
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
            <a href="{!! route('gazetted_holiday.index') !!}" class="btn btn-danger pull-right"><i class="fa fa-chevron-left"></i>
            Cancel</a>
            <button type="submit" class="btn btn-success pull-right"><i class="fa fa-save"></i> Save</button>
        </div>
    </form>
    @endsection
    @section('footer_scripts')
    <script nonce="2726c7f26c">
       $(function () {
        $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD'});
        $('#datetimepicker1 ').datetimepicker().on('dp.change', function(e){
            $(this).data('datetimepicker1').hide();
        });

    });
</script>
@endsection