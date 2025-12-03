@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    <div class="btn-toolbar">
        <a href="{{ URL::previous() }}" class="btn btn-danger btn-sm pull-right"><i class="fa fa-chevron-left"></i> Back</a>
        @if(Auth::user()->can('add_new_permission'))
        <a href="{{ route("permissions.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Add New Permission</a>
    </div>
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
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Module</th>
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
                ajax: '{!! route('permissions.ajax_data') !!}',
                columns: [
                    { data: 'title', name: 'title' },
                    { data: 'slug', name: 'slug' },
                    { data: 'description', name: 'description' },
                    { data: 'module', name: 'module.title' },
                    { data: 'actions', name: 'actions', searchable: false }
                ]
            });
        });
    </script>
@endsection