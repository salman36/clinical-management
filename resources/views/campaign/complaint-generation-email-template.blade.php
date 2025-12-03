<table width="auto" cellpadding="5" cellspacing="0" border="1">
    <tr style="font-family:Verdana, Arial, Helvetica, sans-serif;  font-weight:bold; font-size:12px; color:#000000;">
        <td align="center" colspan="4" height="30" style="background-color: #d2d2d2">Complaint Detail</td>
    </tr>
    <tr>
        <td><strong>Complaint No.</strong></td>
        <td>{{ $complaint_obj->lead_id }}</td>
        <td><strong>Creation Time</strong></td>
        <td>{{ date('Y-m-d H:i:s', strtotime($complaint_obj->time_id)) }}</td>
    </tr>
    <tr>
        <td><strong>Lead ID</strong></td>
        <td>{{ $complaint_obj->lead_id }}</td>
        <td><strong>Name</strong></td>
        <td>{{ $complaint_obj->name }}</td>
    </tr>
    <tr>
        <td><strong>Complaint Type</strong></td>
        <td>{{ $complaint_obj->complainant }}</td>
        <td><strong>Complete Address</strong></td>
        <td>{{ $complaint_obj->complete_address }}</td>
    </tr>
    <tr>
        <td><strong>City</strong></td>
        <td>{{ ucwords($complaint_obj->city  ) }}</td>
        <td><strong>City Other</strong></td>
        <td>{{ ($complaint_obj->city_other != '' ? ucwords($complaint_obj->city_other) : '-') }}</td>
    </tr>

    <tr>
        <td><strong>Phone Number</strong></td>
        <td>{{ $complaint_obj->phone_number }}</td>
        <td><strong>Type</strong></td>
        <td>{{ $complaint_obj->type }}</td>
    </tr>

    <tr>
        <td><strong>Complaint / Feedback regarding</strong></td>
        <td>{{ ucwords($complaint_obj->complaint_feedback_reg) }}</td>
        <td><strong>Complaint / Feedback regarding (Other)</strong></td>
        <td>{{ ucwords($complaint_obj->complaint_feedback_reg_other) }}</td>
    </tr>
    <tr>
        <td><strong>Product</strong></td>
        <td>{{ ucwords($complaint_obj->product) }}</td>
        <td><strong>SKU</strong></td>
        <td>{{ ucwords($complaint_obj->sku) }}</td>
    </tr>
    <tr>
        <td><strong>Complaint Status</strong></td>
        <td colspan="3">{{ $complaint_obj->complaint_status }}</td>
    </tr>
    <tr>
        <td><strong>Details</strong></td>
        <td colspan="3">{!! $complaint_obj->details !!}</td>
    </tr>
    <tr>
        <td align="center" colspan="4" height="30" style="background-color: #d2d2d2"><strong>Actions</strong></td>
    </tr>


</table>