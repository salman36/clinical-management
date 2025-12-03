@extends('layouts.simple2')
@section('header_scripts')
  <link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
  <style>
      .special-border{
          border-color:#e1e1e1 !important;
      }
      .message-hiring-manager {
          border-radius: 10px;
          background: rgb(242, 242, 242);
          padding: 20px;
          /*max-width: 600px;*/
          margin-bottom: 10px;
      }
      .ms-container{
        display: table !important;
        margin: 0 auto;
      }
      .heading-style{
        background-color: #e1e1e1;
        padding: 5px 5px;
      }
      .collicon,.colliconnew{
          cursor: pointer;
      }
      .colliconnew{
          padding: 10px;
          font-size: 16px;
      }
      .collicon::before,.colliconnew span:before{
          display: inline-block;
          font: normal normal normal 14px/1 FontAwesome;
          font-size: 14px;
          font-size: inherit;
          text-rendering: auto;
          -webkit-font-smoothing: antialiased;
          -moz-osx-font-smoothing: grayscale;
      }
      .collicon::before,.colliconnew span:before{
          content: "\f068";

      }
      .collicon.collapsed::before,.colliconnew.collapsed span:before{
          content: "\f067" !important;
      }
      .topicon{
          color: #fff;
          padding: 5px;
          text-align: right;
          width: 100%;
          position: absolute;
          right: 10px;
          top: 7px;
      }

      .colliconnew span{
          font-size:14px;
      }
  </style>

@endsection

@section('top_form_buttons')
@endsection

@section('content')
  <form class="" id='complaint_form'>  
      {{ csrf_field() }}
    <input type='hidden' name='complaint_id' value = "{{ $complaint->lead_id }}">
    <div class="row">
        <div class="col-sm-12">
            {{-- <h4 class="box-title heading-style text-left "  > Complaint Details </h4> --}}
        </div>
    </div>

    <div class="row">
      
        <div class="col-sm-2"><strong>Date & Time:</strong></div>
        <div class="col-sm-4">{{ date("d-m-Y h:i a",$complaint->time_id) }}</div>
      
        <div class="col-sm-2"><strong>Status of Complaint:</strong></div>
        <div class="col-sm-4">{{ ucwords(str_replace("_"," ", $complaint->complaint_status)) }}</div>
      
    </div>

    <div class="row" style='margin-top: 10px;'>
        
          <div class="col-sm-2"><strong>Complaint ID:</strong></div>
          <div class="col-sm-4">{{ str_repeat("0",(5-strlen($complaint->lead_id))>0?5-strlen($complaint->lead_id):1).$complaint->lead_id  }}</div>


        <div class="col-sm-2"><strong>Province:</strong></div>
        <div class="col-sm-4">{{ ucwords($complaint->province) }}</div>
{{--          <div class="col-sm-2"><strong>Feedback Required:</strong></div>--}}
{{--          <div class="col-sm-4">{{ ucwords($complaint->feedback_required==1? 'Yes':'No') }}</div>--}}
        
    </div>
      <div class="row" style='margin-top: 10px;'>

          <div class="col-sm-2"><strong>City:</strong></div>
          <div class="col-sm-4">{{ ucwords($complaint->city)  }}</div>
          <div class="col-sm-2"><strong>District:</strong></div>
          <div class="col-sm-4">{{ $complaint->district }}</div>
      </div>
      <div class="row" style='margin-top: 10px;'>
          <div class="col-sm-2"><strong>Hospital:</strong></div>
          <div class="col-sm-4">{{ ucwords($complaint->field6)  }}</div>
      </div>
    <div class="row" style='margin-top: 10px;'>
        
        <div class="col-sm-2"><strong>Name:</strong></div>
        <div class="col-sm-4">{{ ucwords($complaint->full_name)  }}</div>
        <div class="col-sm-2"><strong>Contact Number:</strong></div>
        <div class="col-sm-4">{{ $complaint->phone_number }}</div>
    </div>

    <div class="row" style='margin-top: 10px;'>
        <div class="col-sm-2"><strong>Complaint Type:</strong></div>
        <div class="col-sm-4">{{ $complaint->complaint_type  }}</div>

        @if($complaint->complaint_type == 'Other')
                <div class="col-sm-2"><strong>Complaint Type:</strong></div>
                <div class="col-sm-4">{{ $complaint->field1	}}</div>
            @endif
    </div>

    <div class="row" style='margin-top: 10px;'>
        <div class="col-sm-2"><strong>Complaint Details:</strong></div>
        <div class="col-sm-9" >{{$complaint->complaint_details }}</div>
    </div>
      <div class="row" style='margin-top: 10px;'>
        <div class="col-sm-2"><strong>CRO Comments:</strong></div>
        <div class="col-sm-9" >{{$complaint->cro_comments }}</div>
    </div>
    <div class="row" style='margin-top: 10px;'>
        <div class="col-sm-2"><strong>Optional Complaint Details:</strong></div>
        <div class="col-sm-9" >{{$complaint->field7 }}</div>
    </div>

    <div class="row" style='margin-top: 10px;'>
        <div class="col-sm-2"><strong>Notes:</strong></div>
        <div class="col-sm-9" >{!! $complaint->comments !!}</div>
    </div>
    
    <div class="row ">
      <div class="col-md-3  col-md-push-2">
        {{-- @if(Auth::user()->can('edit_complaint'))
          <button class='btn btn-primary btn-block' onclick="javascript:$('#add_notes_is_pressed').slideDown(500);$(this).attr('disabled','disabled');generate_time();" type='button'>Add Notes</button>
        @endif --}}
      </div>
      
    </div>
    <div class="row" >
        <div class="col-md-12">
            {{-- <h4 class="box-title heading-style text-left "  > Update Complaint </h4> --}}
            <hr>
        </div>
    </div>
    @if(Auth::user()->can('edit_complaint'))
    <div id='add_notes_is_pressed'>
      
      <div class="row">
        <div class="col-sm-2">
          <label for="complaint_status" class="control-label" style='margin-top:7px' >Complaint Status:</label>
        </div>
        <div class="col-sm-9">
        <select class="form-control" name='complaint_status' id='complaint_status' {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}>
          <option value='pending' {{ strtolower($complaint->complaint_status) =='pending'? 'selected':'' }}>Pending</option>
          <option value='In Progress' {{ ($complaint->complaint_status) =='In Progress'? 'selected':'' }}>In Progress</option>
          <option value='closed' {{ strtolower($complaint->complaint_status) =='closed'? 'selected':'' }}>Completed</option>
          <option value='cancelled' {{ strtolower($complaint->complaint_status) =='cancelled'? 'selected':'' }}>Cancelled</option>
        </select>
        </div>
      </div>






        
        {{-- <div class="col-md-6">
            <div class="form-group">
                <label for="case_status" class="col-md-4 control-label">Date & Time (Updated)</label>
                <div class="col-md-8">
                  <input type="text" name="updated_datetime" class="form-control" readonly="readonly" id='updated_time' value="">
                </div>
              </div>
        </div> --}}
        {{-- <div class="col-md-6">
          <div class="form-group">
            
            <label for="" class="col-md-4 control-label">Priority:</label>
            <div class="col-md-6" style='margin-top:5px'>
              
                  <label for='test1'>
                    <input class="form-check-input" type="radio" name="priority" value="low" {{ $complaint->priority == 'low' ? 'checked': '' }} {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}> Low
                  </label>
                  <label for='test1' style="margin-left:20px">
                    <input class="form-check-input" type="radio" name="priority" value="medium" {{ ($complaint->priority == 'medium' || empty($complaint->priority))   ? 'checked': '' }} {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}> Medium
                  </label>
                  <label for='test1' style="margin-left:20px">
                    <input class="form-check-input" type="radio" name="priority" value="high" {{ $complaint->priority == 'high' ? 'checked': '' }} {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}> High
                  </label>
                
              
            </div>
            
          </div>
        </div> --}}

      <div class="row " style='margin-top: 10px;'>
        <div class="col-sm-2">
          <label for="case_status" class="control-label">Notes: <span class='text-danger'>*</span></label>
        </div>        
        <div class="col-sm-9">
          <textarea class="form-control" name="agent_notes" id=""  style='resize:vertical;max-height: 100px;min-height: 100px' {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }} required></textarea>
        </div>

      </div>

      <div class="row " style='margin-top: 10px;'>
        <div class="col-sm-3  col-md-push-2">
          <button class='btn btn-primary' type='submit' id='submit' {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}>Submit</button>
        </div>
      </div>
    </div>
    @else

    <strong><em>Complaint updating rights are disabled....</em></strong>

    @endif
  </form>
<br>

  <!-- Modal -->
  <div class="modal fade" id="confirmation_modal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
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

  <div class="content row">
      <div class="box box-primary" style="border-right: 1px solid #d2d6de;border-left: 1px solid #d2d6de;">
          <div class="box-header with-border" id="dispatchCollapseIcon" style="background: #3c8dbc; color:#ffff">
            <h3 class="box-title">Transfer Complaint<small></small> </h3>
          </div>
        <form class="" id='complaint_transform_form'>
          {{ csrf_field() }}
          <input type='hidden' name='complaint_id' value = "{{ $complaint->lead_id }}">
          <br>
          <div class="row">
              <div class="col-sm-1"></div>
              <div class="col-sm-2">
                  <label for="complaint_status" class="control-label" style='margin-top:7px' >Complaint Type:</label>
              </div>
              <div class="col-sm-8">
                  <select class='form-control' name='complaint_type_id' required>
                      <option value=''>Select Complaint Type</option>
                      @if(count($complaints_types)>0)
                          @foreach($complaints_types  as $complain)
                              <option value='{{$complain->id}}' {{ ($complaint->complaint_type_id ==$complain->id) ? 'selected':''  }}> {{$complain->name}}</option>
                          @endforeach
                      @endif
                  </select>
              </div>
              <div class="col-sm-1"></div>

          </div>

          <br>
          <div class="row">
              <div class="col-sm-1"></div>

              <div class="col-sm-2">
                  <label for="complaint_status" class="control-label" style='margin-top:7px' >Province:</label>
              </div>
              <div class="col-sm-8">
                  <select class='form-control' name='province_id'>
                      <option value="">Select Province</option>
                      @if(count($province)>0)
                          @foreach($province  as $pro)
                              <option value='{{$pro->id}}' {{ ($complaint->province_id ==$pro->id) ? 'selected':''  }}>{{$pro->name}}</option>
                          @endforeach
                      @endif
                  </select>
              </div>
              <div class="col-sm-1"></div>

          </div>
            <br>
          <div class="row " style='margin-top: 10px;'>
              <div class="col-sm-3  col-md-push-2">
                  <button class='btn btn-primary' type='submit' id='transfer_complaint' {{ strtolower($complaint->complaint_status) =='closed'? 'disabled':'' }}>Transfer Complaint</button>
              </div>
          </div>
            <br>
      </form>
      </div>
  </div>
  <div class="content row">
      <div class="box box-primary" style="border-right: 1px solid #d2d6de;border-left: 1px solid #d2d6de;">
          <div class="box-header with-border" id="dispatchCollapseIcon" style="background: #3c8dbc; color:#ffff">
              <h3 class="box-title">Transfer History<small></small> </h3>
          </div>
          <div class="box-body">
              <table class="table">
                  <thead class="thead-light">
                  <tr>
                      <th scope="col">Complaint Type</th>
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
  <div class="modal fade" id="confirmation_transform_modal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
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

    function generate_time()
      {
        $.ajax({
          url: "{{ route('complaints.gettime') }}",
          dataType: "json",
          type: "get",
          success: function(result){
            $("#updated_time").val(result);
          },
          error: function(){
            $('#add_notes_is_pressed').hide();
            alert("An error occurred, Please check your network connection and try again!");
          }
        })
      }

    $(document).ready(function() {
      // $('#add_notes_is_pressed').hide();
      $("#complaint_form").submit(function(e){
        e.preventDefault();
          complaint_status = $("select[name='complaint_status']").val();
          if(complaint_status == 'closed')
          {
              $("#modal_text").html("If you CLOSE the complaint then you will not be able to edit it.<br><br>Do you really want to close it?");
              $("#confirmation_modal").modal("show");
          }
          else
          {
              $("#modal_text").html("Do you want to continue?");
              $("#confirmation_modal").modal("show");
          }
      });
      $("button[name='btn_yes']").click(function(e){
        $.ajax({
          url:"{{ route('complaints.update') }}",
          dataType: 'JSON',
          type: 'POST',
          data: $("#complaint_form").serialize(),
          success: function(result){
            opener.table.ajax.reload();
            alert("Data has been updated.");
            location.reload();
            // window.close();
          },
          error: function (result){
            alert("Data is not updated. Please check your internet connection and try again.");
          }
        })
      });





    $("#complaint_transform_form").submit(function(e){
        e.preventDefault();
        // form = $(this).serialize();
            $("#modal_transfer_text").html("Do you want to continue to transfer the complaint?");
            $("#confirmation_transform_modal").modal("show");
    });
    $("button[name='btn_transform_yes']").click(function(e){
        $.ajax({
            url:"{{ route('complaints.transfer_update') }}",
            dataType: 'JSON',
            type: 'POST',
            data: $("#complaint_transform_form").serialize(),
            success: function(result){
                opener.table.ajax.reload();
                alert("Data has been updated.");
                location.reload();
                // window.close();
            },
            error: function (result){
                alert("Data is not updated. Please check your internet connection and try again.");
            }
        })
    });


    });

  </script> 
@endsection