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

    <form method="post" action="{{ route('ivrs.store') }}" class="form-horizontal" >
        {{ csrf_field() }}
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('ivr_name') ? ' has-error' : '' }} required-field">
                <label for="ivr_name" class="col-md-4 control-label">IVR Name<span class="required">*</span></label>

                <div class="col-md-8">
                    <input id="ivr_name" type="text" class="form-control" name="ivr_name"
                           value="{{ old('ivr_name') }}" required/>

                    @if ($errors->has('ivr_name'))
                        <span class="help-block">
                                        <strong>{{ $errors->first('ivr_name') }}</strong>
                                    </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} ">
                <label for="File Name" class="col-md-4 control-label">Client<span class="required">*</span></label>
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