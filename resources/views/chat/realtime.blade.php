@extends('layouts.admin_template')

@section('top_form_buttons')
@endsection
@section('content')
<p>
<table class="table table-bordered table-striped" id="tbl_live_chats_monitor" style="width:100%;">
    <thead>
        <tr>
            <th>User1</th>
            <th>User2</th>
            <th>Last message sent At</th>
            <th>Monitor</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="4">Checking...</td>
        </tr>
    </tbody>
</table>
</p>

<p>
<table class="table table-bordered table-striped" id="tbl_live_chats_group_monitor" style="width:100%;">
    <thead>
        <tr>
            <th>Group Name</th>
            <th>Last message sent At</th>
            <th>Monitor</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="3">Checking...</td>
        </tr>
    </tbody>
</table>
</p>


@endsection

@section('footer_scripts')
@endsection