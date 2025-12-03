@extends('layouts.admin_template')

@section('header_scripts')

@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_new_role'))
    <a href="{{ route("roles.create") }}" class="btn btn-primary btn-sm pull-right"><i class="fa fa-plus"></i> Add New Role</a>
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
                ajax: '{!! route('roles.ajax_data') !!}',
                columns: [
                    { data: 'title', name: 'title' },
                    { data: 'slug', name: 'slug' },
                    { data: 'description', name: 'description' },
                    { data: 'actions', name: 'actions', searchable: false}
                ]
            });
        });
    </script>
@endsection