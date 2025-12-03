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

    <form method="post" action="{{ route('ivrfiles.store') }}" class="form-horizontal" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('file_detail') ? ' has-error' : '' }} required-field">
                <label for="file_detail" class="col-md-4 control-label">File Detail</label>

                <div class="col-md-8">
                    <input id="file_detail" type="text" class="form-control" name="file_detail"
                           value="{{ old('file_detail') }}" required/>

                    @if ($errors->has('file_detail'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('file_detail') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('language') ? ' has-error' : '' }} ">
                <label for="Language" class="col-md-4 control-label">Language</label>
                <div class="col-md-8">
                    <select name="language" id="Language" class="select2 form-control">
                        <option value="">Select</option>
                        <option value="eng" @if(old('language') == 'eng') selected @endif>eng</option>
                        <option value="urdu" @if(old('language') == 'urdu') selected @endif>urdu</option>
                        <option value="punjabi" @if(old('language') == 'punjabi') selected @endif>punjabi</option>
                    </select>
                    @if ($errors->has('language'))
                        <span class="help-block">
                            <strong>{{ $errors->first('language') }}</strong>
                        </span>
                    @endif

                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} ">
                <label for="File Name" class="col-md-4 control-label">Client</label>
                <div class="col-md-8">
                    <select name="client_id" id="client_id" class="select2 form-control">
                        <option value="">Select</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->Id }}"
                                    @if(old('client_id') == $client->Id) selected @endif>{{ $client->client_name }}</option>
                        @endforeach
                        @if ($errors->has('client_id'))
                            <span class="help-block">
                                        <strong>{{ $errors->first('client_id') }}</strong>
                                    </span>
                        @endif
                    </select>

                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('campaign') ? ' has-error' : '' }} ">
                <label for="File Name" class="col-md-4 control-label">Campaign</label>
                <div class="col-md-8">
                    <select name="campaign" id="campaign" class="select2 form-control">
                        <option value="">Select</option>
                        <option value="IPT">IPT</option>
                    </select>
                    @if ($errors->has('campaign'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('campaign') }}</strong>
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

@section('footer_scripts')
    <script type="text/javascript">
        const get_campaign_route = "{!! route('ivrfiles.get_campaign') !!}";

        $(function () {


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#client_id').on("change", function () {
                get_campaign('{!! old('campaign') !!}');
            });


            function get_campaign(selected) {
                const client_id = $('#client_id').val();

                if (client_id != "") {
                    const params = "client_id=" + client_id;
                    $('#campaign').html("<option>Loading...</option>");
//                    $("#campaign").trigger('chosen:updated');

                    $.ajax({
                        type: "POST",
                        url: '{!! route('ivrfiles.get_campaign') !!}',
                        data: params,
                        dataType: 'json',
                        success: function (data) {
                            campaigns = data;
                            options = "";
                            optionsSelect = '<option value="">Select</option>';

                            for (i = 0; i < campaigns.length; i++) {
                                var _selected = "";
                                if (campaigns[i].campaign_name == selected) {
                                    _selected = "selected='selected'";
                                }
                                options += "<option value='" + campaigns[i].campaign_name + "' " + _selected + ">" + campaigns[i].campaign_name + "</option>";
                            }

                            if (options != "") {
                                options = optionsSelect + options;
                            }

                            if (options == "") {
                                options = "<option value=''>No Campaign Found</option>";
                            }

                            $("#campaign").html(options);
//                            $("#campaign").trigger('chosen:updated');

                        },
                        error: function (data) {
                            console.log('Error:', data);
                        }
                    });
                }
            }

            get_campaign('{!! old('campaign') !!}');

        });
    </script>
@endsection