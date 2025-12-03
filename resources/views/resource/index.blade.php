@extends('layouts.admin_template')

@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
{{-- @if(Auth::user()->can('add_new_user')) --}}
<a href="{{ route("resource.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-user-plus"></i> Add New Resource</a>
<a href="#" onclick="openPopPup('Resource Location', '{{ route("resource.view_location") }}' , '1200', '600');" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-street-view"></i> View Resource Location</a>
{{-- @endif --}}
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered" id="resource_table">
                <thead>
                    <tr>
                        <th>District</th>
                        <th>Police Circle</th>
                        <th>Police Station</th>
                        <th>Resource ID</th>
                        <th>Resource Name</th>
                        <th>Resource Type</th>
                        <th>Phone Number</th>
                        <th>IMEI Number</th>
                        <th>Status</th>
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
        $.fn.dataTable.ext.errMode = 'none';
        var table = $('#resource_table').DataTable({
            processing: true,
            serverSide: true,
            stateSave: false,
            pagingType: "full_numbers",
            ajax: '{!! route('resource.ajax_data') !!}',
            columns: [
            { data: 'district_id', name: 'district_id' },
            { data: 'police_circle_id', name: 'police_circle_id' },
            { data: 'police_station_id', name: 'police_station_id' },
            { data: 'resource_id', name: 'resource_id' },
            { data: 'resource_name', name: 'resource_name' },
            { data: 'resource_type', name: 'resource_type' },
            { data: 'phone_number', name: 'phone_number' },
            { data: 'imei', name: 'imei' },
            { data: 'status', name: 'status' },
            { data: 'actions', name: 'actions', searchable: false }
            ]
        });
    });
	function openPopPup(title, url, w, h){
        // Fixes dual-screen position Most browsers Firefox
        var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : window.screenX;
        var dualScreenTop = window.screenTop != undefined ? window.screenTop : window.screenY;

        var width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
        var height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;
        var systemZoom = width / window.screen.availWidth;
        var left = (width - w) / 2 / systemZoom + dualScreenLeft;
        var top = (height - h) / 2 / systemZoom + dualScreenTop;
        var newWindow = window.open(url, title, 'toolbar=no,scrollbars=yes, resizable=yes,, width=' + w / systemZoom + ', height=' + h / systemZoom + ', top=' + top + ', left=' + left);

        // Puts focus on the newWindow
        if (window.focus) newWindow.focus();
    }
</script>
@endsection