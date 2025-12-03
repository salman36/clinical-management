{{--{{ $contexts }}--}}
@extends('layouts.empty')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_ivrvariable'))
        <a href="{{ route("ivrs.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Add New IVR Flow</a>
    @endif
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Context Name</th>
                        <th>Creation Date</th>
                        <th>Modification Date</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($contexts as $context)
                        <tr>
                            <td>{{ $context->ivr_name }}</td>
                            <td>{{ date('Y-m-d H:i:s', $context->create_time) }}</td>
                            <td>@if ($context->update_time)  {{ date('Y-m-d H:i:s', $context->update_time) }} @else - @endif </td>

                            <td>
                                <a class="btn btn-info btn-sm action-btn" target="_blank"  href="{{ route("ivrs.show", $context->id) }}" data-toggle="tooltip" title="Show IVR"><i class="fa fa-eye"></i></a>
                                <?php
                                $actions = "";
                                if (Auth::user()->can('delete_ivrvariable')) {
                                $actions = '<form method="post" action="' . route('ivrs.destroy_context', $context->id) . '" class="listing-form">
                                    ' . csrf_field() . '
                                    ' . method_field('delete') . '
                                    <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.IVR_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this '.(($ivr->parent_id == 0) ? "IVR Flow":"Context").' "><i class="fa fa-trash"></i></button>
                                </form>';
                                echo $actions;
                                } ?>
                                {{--{{$actions}}--}}

                            </td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('footer_scripts')
    <script>

        $(function() {
            var dt = $('table').DataTable({});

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