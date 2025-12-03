@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
<style>
    .special-border {
        border-color: #e1e1e1 !important;
    }

    .message-hiring-manager {
        border-radius: 10px;
        background: rgb(242, 242, 242);
        padding: 20px;
        /*max-width: 600px;*/
        margin-bottom: 10px;
    }

    .ms-container {
        display: table !important;
        margin: 0 auto;
    }

    .heading-style {
        background-color: #e1e1e1;
        padding: 5px 5px;
    }

    .collicon, .colliconnew {
        cursor: pointer;
    }

    .colliconnew {
        padding: 10px;
        font-size: 16px;
    }

    .collicon::before, .colliconnew span:before {
        display: inline-block;
        font: normal normal normal 14px/1 FontAwesome;
        font-size: 14px;
        font-size: inherit;
        text-rendering: auto;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .collicon::before, .colliconnew span:before {
        content: "\f068";

    }

    .collicon.collapsed::before, .colliconnew.collapsed span:before {
        content: "\f067" !important;
    }

    .topicon {
        color: #fff;
        padding: 5px;
        text-align: right;
        width: 100%;
        position: absolute;
        right: 10px;
        top: 7px;
    }

    .colliconnew span {
        font-size: 14px;
    }
</style>

@endsection

@section('top_form_buttons')
@endsection

@section('content')

<!-- Main content -->
<section class="content">
    <div class="box box-primary" style="border-right: 1px solid #d2d6de;border-left: 1px solid #d2d6de;">
        <div class="box-header with-border" id="dispatchCollapseIcon" style="background: #3c8dbc; color:#ffff">
            <h3 class="box-title">{!! $page_title ?? "" !!}<small>{{ $page_description ?? null }}</small></h3>
        </div>
        <div class="box-body">
            <!-- Your Page Content Here -->
            <form class="" id='complaint_form'>
                {{ csrf_field() }}
                <input type='hidden' name='complaint_id' value="{{ $ticket->id }}">
                <div class="row">
                    <div class="col-sm-12">
                        {{-- <h4 class="box-title heading-style text-left "  > Complaint Details </h4> --}}
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-2"><strong>Creation Time:</strong></div>
                    <div class="col-sm-4">{{ date("d-m-Y h:i a",$ticket->time_id) }}</div>
                    <div class="col-sm-2"><strong>Update On:</strong></div>
                    <div class="col-sm-4">{{ ($ticket->updated_at !='')?date("d-m-Y h:i a",$ticket->updated_at):'-' }}</div>
                </div>

                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Lead ID:</strong></div>
                    <div class="col-sm-4">{{ $ticket->lead_id  }}</div>
                    <div class="col-sm-2"><strong>Ticket Type:</strong></div>
                    <div class="col-sm-4">{{ ucfirst($ticket->type)  }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Category:</strong></div>
                    <div class="col-sm-4">{{ $ticket->call_cate  }}</div>
                    <div class="col-sm-2"><strong>Status:</strong></div>
                    <div class="col-sm-4">{{ ucfirst($ticket->status)  }}</div>
                </div>

                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Region:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->region)  }}</div>
                    <div class="col-sm-2"><strong>Campus Name:</strong></div>
                    <div class="col-sm-4">{{ $ticket->campus }}</div>
                </div>

                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Student Name:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->first_name)  }}</div>
                    <div class="col-sm-2"><strong>Contact Number:</strong></div>
                    <div class="col-sm-4">{{ $ticket->contact_number }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Teacher Name:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->field4)  }}</div>
                    <div class="col-sm-2"><strong>Class:</strong></div>
                    <div class="col-sm-4">{{ $ticket->field1 }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Student ID:</strong></div>
                    <div class="col-sm-4">{{ $ticket->field2 }}</div>
                    <div class="col-sm-2"><strong>CNIC:</strong></div>
                    <div class="col-sm-4">{{$ticket->field3 }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>City:</strong></div>
                    <div class="col-sm-4">{{ $ticket->city }}</div>
                    <div class="col-sm-2"><strong>Emp. ID:</strong></div>
                    <div class="col-sm-4">{{$ticket->emp_id }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Parent Name:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->field5) }}</div>
                    <div class="col-sm-2"><strong>Escalation Level:</strong></div>
                    <div class="col-sm-4">{!! ucwords($ticket->escalation_level) !!}</div>
               </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Priority Name:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->priority_name) }}</div>
                </div>
                <div class="row" style='margin-top: 10px;'>
                    <div class="col-sm-2"><strong>Notes History:</strong></div>
                    <div class="col-sm-9">{!! $ticket->resolution_comments !!}</div>
                </div>


                <div class="row" style='margin-top: 10px;'>
                </div>

                @if(Auth::user()->can('edit_complaint'))
                <div id='add_notes_is_pressed'>

                    <div class="row">
                        <div class="col-sm-2">
                            <label for="complaint_status" class="control-label" style='margin-top:7px'>Ticket Status:</label>
                        </div>
                        {{-- {{dd(isSuperAdmin())}} --}}
                        @if (isSuperAdmin())
                        <div class="col-sm-9">
                            <select class="form-control" name='complaint_status'
                            id='complaint_status'>
                            @foreach(getActiveStatus() as $t_key => $ticket_type)
                            <option value="{{$t_key}}" {{ ($ticket->status==$t_key)?'selected':''}}>{{$ticket_type}}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <div class="col-sm-9">
                        <select class="form-control" name='complaint_status'
                        id='complaint_status' {{ strtolower($ticket->status) =='closed'? 'disabled':'' }}>
                        @foreach(getActiveStatus() as $t_key => $ticket_type)
                        <option value="{{$t_key}}" {{ ($ticket->status==$t_key)?'selected':''}}>{{$ticket_type}}</option>
                        @endforeach
                    </select>
                </div>
                @endif

            </div>

            <div class="row " style='margin-top: 10px;'>
             @if (isSuperAdmin())
             <div class="col-sm-2">
                <label for="case_status" class="control-label">Notes: <span
                    class='text-danger'>*</span></label>
                </div>
                <div class="col-sm-9">
                    <textarea class="form-control" name="agent_notes" id=""
                    style='resize:vertical;max-height: 100px;min-height: 100px' required></textarea>
                </div>
                @else
                 <div class="col-sm-2">
                <label for="case_status" class="control-label">Notes: <span
                    class='text-danger'>*</span></label>
                </div>
                <div class="col-sm-9">
                    <textarea class="form-control" name="agent_notes" id=""
                    style='resize:vertical;max-height: 100px;min-height: 100px'
                    {{ strtolower($ticket->status) =='closed'? 'disabled':'' }} required></textarea>
                </div>
                @endif
            </div>
            @if (isSuperAdmin())
            <div class="row " style='margin-top: 10px;'>
                <div class="col-sm-3  col-md-push-2">
                    <button class='btn btn-primary' type='submit'
                    id='submit'>
                    Submit
                </button>
            </div>
        </div>
        @else
        <div class="row " style='margin-top: 10px;'>
            <div class="col-sm-3  col-md-push-2">
                <button class='btn btn-primary' type='submit'
                id='submit' {{ strtolower($ticket->status) =='closed'? 'disabled':'' }}>
                Submit
            </button>
        </div>
    </div>
    @endif

</div>
@else

<strong><em>Ticket updating rights are disabled....</em></strong>

@endif
</form>
<br>
</div>
</div>
</section><!-- /.content -->


<!-- Modal -->
<div class="modal fade" id="confirmation_modal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Confirmation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="container-fluid" id='modal_text'>

            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" name='btn_yes'>Yes</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
        </div>
    </div>
</div>
</div>

<div class="content row" style="display: none">
    <div class="box box-primary" style="border-right: 1px solid #d2d6de;border-left: 1px solid #d2d6de;">
        <div class="box-header with-border" id="dispatchCollapseIcon" style="background: #3c8dbc; color:#ffff">
            <h3 class="box-title">Transfer Ticket<small></small></h3>
        </div>
        <form class="" id='complaint_transform_form'>
            {{ csrf_field() }}
            <input type='hidden' name='complaint_id' value="{{ $complaint->lead_id }}">
            <br>
            <div class="row">
                <div class="col-sm-1"></div>
                <div class="col-sm-2">
                    <label for="complaint_status" class="control-label" style='margin-top:7px'>Complaint
                    Type:</label>
                </div>
                <div class="col-sm-8">
                    <select class='form-control' name='complaint_type_id' required>
                        <option value=''>Select Ticket Type</option>
                        @foreach(config('custom.ticket_types') as $t_key => $ticket_type)
                        <option value="{{$t_key}}">{{$ticket_type}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-1"></div>

            </div>
            <br>
            <div class="row " style='margin-top: 10px;'>
                <div class="col-sm-3  col-md-push-2">
                    <button class='btn btn-primary' type='submit'
                    id='transfer_complaint' {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}>
                    Transfer Complaint
                </button>
            </div>
        </div>
        <br>
    </form>
</div>
</div>
<div class="content row" style="display: none">
    <div class="box box-primary" style="border-right: 1px solid #d2d6de;border-left: 1px solid #d2d6de;">
        <div class="box-header with-border" id="dispatchCollapseIcon" style="background: #3c8dbc; color:#ffff">
            <h3 class="box-title">Transfer History<small></small></h3>
        </div>
        <div class="box-body">
            <table class="table">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">Ticket Type</th>
                        <th scope="col">Province</th>
                        <th scope="col">Transfer Date</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($complaint_transfer_history)
                    @foreach($complaint_transfer_history as $history)
                    <tr>
                        @if ($history->old_complaint_type_name != '0')
                        <td>{{$history->old_complaint_type_name}}</td>
                        <td>{{$history->old_province_name}}</td>
                        <td>{{$history->created_at}}</td>
                        @endif
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>

    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="confirmation_transform_modal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Confirmation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="container-fluid" id='modal_transfer_text'>

            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" name='btn_transform_yes'>Yes</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
        </div>
    </div>
</div>
</div>


<script>

    $('#exampleModal').on('show.bs.modal', event => {
        var button = $(event.relatedTarget);
        var modal = $(this);
            // Use above variables to manipulate the DOM

        });
    </script>


    @endsection

    @section('footer_scripts')
    <script type="text/javascript">

        function generate_time() {
            $.ajax({
                url: "{{ route('complaints.gettime') }}",
                dataType: "json",
                type: "get",
                success: function (result) {
                    $("#updated_time").val(result);
                },
                error: function () {
                    $('#add_notes_is_pressed').hide();
                    alert("An error occurred, Please check your network connection and try again!");
                }
            })
        }

        $(document).ready(function () {
            // $('#add_notes_is_pressed').hide();
            $("#complaint_form").submit(function (e) {
                e.preventDefault();
                complaint_status = $("select[name='complaint_status']").val();
                if (complaint_status == 'closed') {
                    $("#modal_text").html("If you CLOSE the complaint then you will not be able to edit it.<br><br>Do you really want to close it?");
                    $("#confirmation_modal").modal("show");
                } else {
                    $("#modal_text").html("Do you want to continue?");
                    $("#confirmation_modal").modal("show");
                }
            });
            $("button[name='btn_yes']").click(function (e) {
                $.ajax({
                    url: "{{ route('complaints.update') }}",
                    dataType: 'JSON',
                    type: 'POST',
                    data: $("#complaint_form").serialize(),
                    success: function (result) {
                        opener.table.ajax.reload();
                        alert("Data has been updated.");
                        location.reload();
                        // window.close();
                    },
                    error: function (result) {
                        alert("Data is not updated. Please check your internet connection and try again.");
                    }
                })
            });


            $("#complaint_transform_form").submit(function (e) {
                e.preventDefault();
                // form = $(this).serialize();
                $("#modal_transfer_text").html("Do you want to continue to transfer the complaint?");
                $("#confirmation_transform_modal").modal("show");
            });
            $("button[name='btn_transform_yes']").click(function (e) {
                $.ajax({
                    url: "{{ route('complaints.transfer_update') }}",
                    dataType: 'JSON',
                    type: 'POST',
                    data: $("#complaint_transform_form").serialize(),
                    success: function (result) {
                        opener.table.ajax.reload();
                        alert("Data has been updated.");
                        location.reload();
                        // window.close();
                    },
                    error: function (result) {
                        alert("Data is not updated. Please check your internet connection and try again.");
                    }
                })
            });


        });

    </script>
    @endsection