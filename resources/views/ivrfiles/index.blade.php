@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_ivrfile'))
        <a href="{{ route("ivrfiles.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Add New IVR file</a>
    @endif
@endsection

@section('content')

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Client</th>
                            <th>Campaign</th>
                            <th>Language</th>
                            <th>File Name</th>
                            <th>File Detail</th>
                            <th>File Type</th>
                            <th>File Path</th>
                            <th>Created By</th>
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
                ajax: '{!! route('ivrfiles.ajax_data') !!}',
                columns: [
                    { data: 'client_name', name: 'client_name' },
                    { data: 'campaign', name: 'campaign' },
                    { data: 'language', name: 'language' },
                    { data: 'file_name', name: 'file_name' },
                    { data: 'file_detail', name: 'file_detail' },
                    { data: 'file_type', name: 'file_type' },
                    { data: 'file_path', name: 'file_path' },
                    { data: 'created_by', name: 'created_by' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'modified_at', name: 'modified_at' },
                    { data: 'actions', name: 'actions', searchable: false }
                ]
            });
        });
    </script>
@endsection