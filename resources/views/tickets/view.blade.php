@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
<link rel="stylesheet" type="text/css" href="{{ asset('css/ticket_custom.css') }}"/>

@endsection

@section('top_form_buttons')
@endsection

@section('content')

<!-- Main content -->
<section class="content">
    <div class="box box-primary border-right">
        <div class="box-header with-border border-bg" id="dispatchCollapseIcon">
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

                <div class="row margin-top">
                    <div class="col-sm-2"><strong>Lead ID:</strong></div>
                    <div class="col-sm-4">{{ $ticket->lead_id  }}</div>
                    <div class="col-sm-2"><strong>Ticket Type:</strong></div>
                    <div class="col-sm-4">{{ ucfirst($ticket->type)  }}</div>
                </div>
                <div class="row margin-top">
                    <div class="col-sm-2"><strong>Category:</strong></div>
                    <div class="col-sm-4">{{ $ticket->call_cate  }}</div>
                    <div class="col-sm-2"><strong>Status:</strong></div>
                    <div class="col-sm-4">{{ ucfirst($ticket->status)  }}</div>
                </div>

                <div class="row margin-top">
                    <div class="col-sm-2"><strong>Region:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->region)  }}</div>
                    <div class="col-sm-2"><strong>Campus Name:</strong></div>
                    <div class="col-sm-4">{{ $ticket->campus }}</div>
                </div>

                <div class="row margin-top">
                    @if($ticket->ticket_flow != 'internal')
                        <div class="col-sm-2"><strong>Student Name:</strong></div>
                    @else
                        <div class="col-sm-2"><strong>Name:</strong></div>
                    @endif
                    <div class="col-sm-4">{{ ucwords($ticket->first_name)  }}</div>
                    <div class="col-sm-2"><strong>Contact Number:</strong></div>
                    <div class="col-sm-4">{{ $ticket->contact_number }}</div>
                </div>
                @if($ticket->ticket_flow != 'internal')
                    <div class="row margin-top">
                        <div class="col-sm-2"><strong>Teacher Name:</strong></div>
                        <div class="col-sm-4">{{ ucwords($ticket->field4)  }}</div>
                        <div class="col-sm-2"><strong>Class:</strong></div>
                        <div class="col-sm-4">{{ $ticket->field1 }}</div>
                    </div>
                    <div class="row margin-top">
                        <div class="col-sm-2"><strong>Student ID:</strong></div>
                        <div class="col-sm-4">{{ $ticket->field2 }}</div>
                        <div class="col-sm-2"><strong>CNIC:</strong></div>
                        <div class="col-sm-4">{{$ticket->field3 }}</div>
                    </div>
                @endif
                <div class="row margin-top">
                    <div class="col-sm-2"><strong>City:</strong></div>
                    <div class="col-sm-4">{{ $ticket->city }}</div>
                    @if($ticket->ticket_flow != 'internal')
                        <div class="col-sm-2"><strong>Emp. ID:</strong></div>
                        <div class="col-sm-4">{{$ticket->emp_id }}</div>
                    @endif
                    @if($ticket->ticket_flow == 'internal')
                        <div class="col-sm-2"><strong>RO Departments:</strong></div>
                        <div class="col-sm-4">{{ ucwords($ticket->ro_departments) }}</div>
                    @endif
                </div>
                @if($ticket->ticket_flow != 'internal')
                    <div class="row margin-top">
                        <div class="col-sm-2"><strong>Parent Name:</strong></div>
                        <div class="col-sm-4">{{ ucwords($ticket->field5) }}</div>
                        <div class="col-sm-2"><strong>Escalation Level:</strong></div>
                        <div class="col-sm-4">{!! ucwords($ticket->escalation_level) !!}</div>
                </div>
               @endif
               <div class="row margin-top">
                    <div class="col-sm-2"><strong>Sub Category:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->field7) }}</div>
                    <div class="col-sm-2"><strong>School Name:</strong></div>
                    <div class="col-sm-4">{{$ticket->field6}}</div>
               </div>
               
                <div class="row margin-top">
                    <div class="col-sm-2"><strong>Priority Name:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->priority_name) }}</div>
                    <div class="col-sm-2"><strong>Ticket Flow:</strong></div>
                    <div class="col-sm-4">{{ ucwords($ticket->ticket_flow) }}</div>
                </div>
                <div class="row margin-top">
                    <div class="col-sm-2"><strong>Notes History:</strong></div>
                    <div class="col-sm-9">{!! $ticket->resolution_comments !!}</div>
                </div>


                <div class="row margin-top">
                </div>

                @if(Auth::user()->can('edit_complaint'))
                <div id='add_notes_is_pressed'>

                    <div class="row">
                        <div class="col-sm-2">
                            <label for="complaint_status" class="control-label margin-top-s">Ticket Status:</label>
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
                        @if(strtolower($ticket->status) =='closed')
                            <select class="form-control" name='complaint_status' id='complaint_status'>
                                <option value="Re-Open">Re-Open</option>
                            </select>
                        @else
                        <select class="form-control" name='complaint_status' id='complaint_status' 
                        {{-- {{ strtolower($ticket->status) =='closed'? 'disabled':'' }} --}}
                        >
                        @foreach(getActiveStatus() as $t_key => $ticket_type)
                        <option value="{{$t_key}}" {{ ($ticket->status==$t_key)?'selected':''}}>{{$ticket_type}}</option>
                        @endforeach
                        @endif
                       
                </div>
                @endif

            </div>

            <div class="row margin-top">
             @if (isSuperAdmin())
             <div class="col-sm-2">
                <label for="case_status" class="control-label">Notes: <span
                    class='text-danger'>*</span></label>
                </div>
                <div class="col-sm-9">
                    <textarea class="form-control resize" name="agent_notes" id="" required></textarea>
                </div>
                @else
                 <div class="col-sm-2">
                <label for="case_status" class="control-label">Notes: <span
                    class='text-danger'>*</span></label>
                </div>
                <div class="col-sm-9">
                    <textarea class="form-control resize" name="agent_notes" id="" required></textarea>
                </div>
                @endif
            </div>
            @if (isSuperAdmin())
            <div class="row margin-top">
                <div class="col-sm-3  col-md-push-2">
                    <button class='btn btn-primary' type='submit'
                    id='submit'>
                    Submit
                </button>
            </div>
        </div>
        @else
        <div class="row margin-top">
            <div class="col-sm-3  col-md-push-2">
                <button class='btn btn-primary' type='submit' id='submit' style="{{($ticket->status =='closed' && $role_name == 'Supervisor') ? 'display:none':''}}">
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
            <button type="button" class="btn btn-primary" id="btn_yes_yes" name='btn_yes'>Yes</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
        </div>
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


<script nonce="2726c7f26c">

    $('#exampleModal').on('show.bs.modal', event => {
        var button = $(event.relatedTarget);
        var modal = $(this);
            // Use above variables to manipulate the DOM

        });
    </script>


    @endsection

    @section('footer_scripts')
    <script nonce="2726c7f26c">
        var role_name = '{{ $role_name }}';

        $(document).on("change", "#complaint_status", function(){

            if($(this).val() != "Closed" && role_name == "Supervisor"){

                $('#submit').show();
            }else if($(this).val() == "Closed" && role_name == "Supervisor"){

                $('#submit').hide();
            }
        });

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
                $('#btn_yes_yes').prop('disabled', true);
                $(':input[type="submit"]').prop('disabled', true);
                $.ajax({
                    url: "{{ route('complaints.update') }}",
                    dataType: 'JSON',
                    type: 'POST',
                    data: $("#complaint_form").serialize(),
                    success: function (result) {
                        $(':input[type="submit"]').prop('disabled', false);
                        $('#btn_yes_yes').prop('disabled', false);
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