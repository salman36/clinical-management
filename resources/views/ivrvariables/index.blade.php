@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_ivrvariable'))
        <a href="{{ route("ivrvariables.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Add New Variable</a>
    @endif
@endsection

@section('content')

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Value</th>
                            <th>Type</th>
                            <th>Changeable</th>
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
        $(function() {
            var table = $('table').DataTable({
                processing: true,
                serverSide: true,
                stateSave: true,
                pagingType: "full_numbers",
                ajax: '{!! route('ivrvariables.ajax') !!}',
                columns: [
                    { data: 'var_name', name: 'var_name' },
                    { data: 'var_value', name: 'var_value' },
                    { data: 'var_type', name: 'var_type' },
                    { data: 'var_is_changeable', name: 'var_is_changeable' },
                    { data: 'var_created_on', name: 'var_created_on' },
                    { data: 'var_modified_on', name: 'var_modified_on' },
                    { data: 'actions', name: 'actions', searchable: false }
                ]
            });
        });
    </script>
@endsection