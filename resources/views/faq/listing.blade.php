@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection
@section('top_form_buttons')

     @if(Auth::user()->can('faq_create'))
        <a href="{{ route("faq.create") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> FAQ</a>
    @endif
    @if(Auth::user()->can('faq_add_question'))
        <a href="{{ route("faq.addquestion") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-plus"></i> Question</a>
    @endif
    @if(Auth::user()->can('faq_question_listing'))
        <a href="{{ route("faq.qlisting") }}" class="btn btn-primary btn-sm pull-right right-margin"><i class="fa fa-list"></i> Question Listing</a>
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
                    <th>Assigned Skill</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@endsection

@section('footer_scripts')
    <script>
        agentDataTable = null;

        $(function() {


             var table = $('table').DataTable({
                processing: true,
                serverSide: true,
                stateSave: true,
                pagingType: "full_numbers",
                ajax: '{!! route('faq.ajax_data') !!}',
                columns: [
                    { data: 'name', name: 'name'},
                    { data: 'skill', name: 'skill'},
                    { data: 'active', name: 'active'},
                    { data: 'actions', name: 'actions', searchable: false,sortable:false }
                ]
            });

        });

        function searchAgentStatus() {
            agentDataTable.columns("is_active:name").search($("#slct_srch_agent_status").val()).draw();
        }

    </script>
@endsection