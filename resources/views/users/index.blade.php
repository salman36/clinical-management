@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_new_user'))
        <a href="{{ route("users.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i
                    class="fa fa-user-plus"></i> Add New User</a>
    @endif
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Username</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Roles</th>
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
        $(function () {

            var table = $('table').DataTable({
                processing: true,
                serverSide: true,
                stateSave: true,
                pagingType: "full_numbers",
                ajax: '{!! route('users.ajax_data') !!}',
                columns: [
                    {data: 'username', name: 'username'},
                    {data: 'first_name', name: 'first_name'},
                    {data: 'last_name', name: 'last_name'},
                    {data: 'roles', name: 'roles', bSearchable: false},
                    {data: 'actions', name: 'actions', searchable: false}
                ]
            });
        });
    </script>
@endsection