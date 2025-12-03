@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_new_menu'))
    <a href="{{ route("menus.create") }}" class="btn btn-primary btn-sm pull-right"><i class="fa fa-plus"></i> Add New Menu Item</a>
    @endif
@endsection

@section('content')
    <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Title</th>
                            <th>Display Name</th>
                            <th>Description</th>
                            <th>Route Name</th>
                            <th>Permission</th>
                            <th>Active</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
@endsection

@section('footer_scripts')
    <script nonce="2726c7f26c">
        $(function() {
            var table = $('table').DataTable({
                processing: true,
                serverSide: true,
                stateSave: true,
                pagingType: "full_numbers",
                ajax: '{!! route('menus.ajax_data') !!}',
                columns: [
                    { data: 'title', name: 'title' },
                    { data: 'display_name', name: 'display_name' },
                    { data: 'description', name: 'description' },
                    { data: 'route_name', name: 'route_name' },
                    { data: 'permission', name: 'permission' },
                    { data: 'active', name: 'active' },
                    { data: 'actions', name: 'actions', searchable: false }
                ]
            });
        });
    </script>
@endsection