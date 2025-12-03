@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
    @if(Auth::user()->can('add_new_hiliday'))
        <a href="{{ route("gazetted_holiday.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i
                    class="fa fa-user-plus"></i> Add New Gazetted Holidays</a>
    @endif
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>id</th>
                        <th>Holiday Date</th>
                        <th>Details</th>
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
                ajax: '{!! route('gazetted_holiday.ajax_data') !!}',
                columns: [
                    {data: 'DT_Row_Index', name: 'DT_Row_Index'},
                    {data: 'holiday_date', name: 'holiday_date'},
                    {data: 'description', name: 'description'},
                    {data: 'actions', name: 'actions', searchable: false}
                ]
            });
        });
    </script>
@endsection