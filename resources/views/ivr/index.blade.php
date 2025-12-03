@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_ivrvariable'))
        <a href="{{ route("ivrs.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Add New IVR Flow</a>
    @endif
@endsection

@section('content')


    {{--<div class="row">--}}
        {{--<div class="col-md-12">--}}
            {{--<form method="POST" id="search-form" class="form-inline" role="form">--}}
                {{--<div class="form-group">--}}
                    {{--<label for="client_id">Client:</label>--}}
                    {{--<select name="client_id" id="client_id" class="select2 form-control">--}}
                        {{--<option value="">Select</option>--}}
                        {{--@foreach($clients as $client)--}}
                            {{--<option value="{{ $client->Id }}" @if(old('client_id') == $client->Id) selected @endif>{{ $client->client_name }}</option>--}}
                        {{--@endforeach--}}
                    {{--</select>--}}
                {{--</div>--}}
                {{--<div class="form-group">--}}
                        {{--<label for="ivr_name">IVR Name:</label>--}}
                            {{--<input id="ivr_name" type="text" class="form-control" name="ivr_name" value="{{ old('ivr_name') }}" />--}}
                {{--</div>--}}
                {{--<button type="submit" class="btn btn-primary">Search</button>--}}
            {{--</form>--}}
        {{--</div>--}}
    {{--</div>--}}
    {{--<hr />--}}

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            {{--<th></th>--}}
                            <th>IVR Name</th>
                            <th>File Name</th>
                            <th>Client</th>
                            <th>Creation Date</th>
                            <th>Modification Date</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

@endsection

@section('footer_scripts')
    <script>

        function format ( d ) {
            return 'Full name: '+d.ivr_name+'<br>'+
                'The child row can contain any data you wish, including links, images, inner tables etc.';
        }



        $(function() {
            var dt = $('table').DataTable({
                processing: true,
                serverSide: true,
                stateSave: true,
                pagingType: "full_numbers",
                ajax: '{!! route('ivrs.ajax') !!}',
                {{--ajax: {--}}
                    {{--url: '{!! route('ivrs.ajax') !!}',--}}
                    {{--data: function (d) {--}}
                        {{--d.client_id = $('#client_id').val();--}}
                        {{--d.ivr_name = $('#ivr_name').val();--}}
                    {{--}--}}
                {{--},--}}
                columns: [

                    /*{
                        "class":          "details-control",
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": ""
                    },*/

                    { data: 'ivr_name', name: 'ivr_name' },
                    { data: 'ivr_file_name', name: 'ivr_file_name' },
                    { data: 'client.client_name', name: 'client.client_name',
                        "render": function ( data, type, row, meta ) {
                        if(row.client)
                        {
                            return row.client.client_name;
                        }
                        return "";
                    }},
                    { data: 'create_time', name: 'create_time' },
                    { data: 'update_time', name: 'update_time' },
                    { data: 'actions', name: 'actions', searchable: false , width:'15%'}
                ]
            });

//            $('#search-form').on('submit', function(e) {
//                dt.draw();
//                e.preventDefault();
//            });

            /*

            var detailRows = [];

            $('table tbody').on( 'click', 'tr td.details-control', function () {
                var tr = $(this).closest('tr');
                var row = dt.row( tr );
                var idx = $.inArray( tr.attr('id'), detailRows );

                if ( row.child.isShown() ) {
                    tr.removeClass( 'details' );
                    row.child.hide();

                    // Remove from the 'open' array
                    detailRows.splice( idx, 1 );
                }
                else {
                    tr.addClass( 'details' );
                    row.child( format( row.data() ) ).show();

                    // Add to the 'open' array
                    if ( idx === -1 ) {
                        detailRows.push( tr.attr('id') );
                    }
                }
            } );

            // On each draw, loop over the `detailRows` array and show any child rows
            dt.on( 'draw', function () {
                $.each( detailRows, function ( i, id ) {
                    $('#'+id+' td.details-control').trigger( 'click' );
                } );
            } );

            */


        });
    </script>
@endsection