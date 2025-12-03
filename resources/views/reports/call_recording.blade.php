@php
// Defining disconnection reasons.
$diconnectedBy = array("COMPLETECALLER" => "Caller", "TRANSFER" => "Transfer", "COMPLETEAGENT" => "Agent");

@endphp
<div class="table-responsive">

  <table id="activity_table" class="table  table-bordered table-sm">
    <thead>
      <tr bgcolor="#d8e9f3"><th colspan="10" style="font-weight: bold;text-align: center;font-size: 18px" >Call Recording Report</th></tr>
      <tr bgcolor="#222d32"  style="color: white;font-size: 9px">
        <th>Call Date</th>
        <th>Agent</th>
        <th>Extension</th>
        <th>Queue</th>
        <th>Lead ID</th>
        <th>Phone #</th>
        <th>Duration</th>
        <th>Disconnected By</th>
        {{-- <th>Disposition</th>
        <th>Sub-disposition</th>
        <th>QA</th> --}}
      </tr>
    </thead>
    <tbody>
      @if(!is_object($sql))
      <tr>
        <td colspan="10" ><i>{{$sql}}</i></td>
      </tr>
      @else 
        @php
           date_default_timezone_set('Asia/Karachi');
        @endphp
        @foreach($sql as $key => $value)
          <tr style="font-size: 12px">
            <td>{{date("Y-m-d H:i:s",$value->time_id)}}</td>
            <td>{{$agentNames[substr($value->agent, strrpos($value->agent, "/") + 1)]}}</td>
            <td>{{substr($value->agent, strrpos($value->agent, "/") + 1)}}</td>
            <td>{{$value->queue}}</td>
            <td>{{$LeadIds[$value->call_id]}}</td>
            <td><a href='#' id='btn_cli{{$LeadIds[$value->call_id]}}' class='btn_cli' data-lead="{{$LeadIds[$value->call_id]}}"  data-queue="{{$value->queue}}" data-campaign="{{$campaign}}" >{{$value->arg4}}</a></td>
            @php
              date_default_timezone_set('UTC');
            @endphp
            @if($value->event == 'Transfer')
              <td>{{date("H:i:s",$value->arg3)}}</td>
            @else
              <td>{{date("H:i:s",$value->arg2)}}</td>
            @endif
            <td>{{$diconnectedBy[$value->event]}}</td>
            {{-- <td>{{$value->disposition}}</td>
            <td>{{$value->sub_disposition}}</td>
            <td>{{$value->sub_disposition}}</td> --}}
          </tr>
        @endforeach
      @endif
      

    </tbody>
  </table>
</div>

{{-- MODAL --}}
<div class="modal fade" id="favoritesModal" 
     tabindex="-1" role="dialog" 
     aria-labelledby="favoritesModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" 
          data-dismiss="modal" 
          aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" 
        id="favoritesModalLabel">Lead Report</h4>
      </div>
      <div class="modal-body">
          <div id='lead_content'></div>        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  
  //$('.btn_cli').unbind("click");

  // $('#favoritesModal').on('show.bs.modal',function(e){
      
      
  //   });

  $("[id ^='btn_cli']").click(function(e){
    e.preventDefault();

    leadid = $(this).data('lead');
    queue = $(this).data('queue');
    campaign = $(this).data('campaign');

    $.ajax({
        url: "{{url('callcenter_recordings/fetchLeadReport')}}",
        data:{'leadid':leadid,'queue':queue,'campaign':campaign},
        type:'GET',
        dataType: 'html',
        success: function (result) {
          $("#lead_content").html(result);
          $('#favoritesModal').modal({
            backdrop: 'static',
            keyboard: false
            })
        },
        error: function(result) {
          $("#lead_content").html("<p class='text-danger'>An error occurred while generating report.</p>");
        }
        
      })
    

    

    
  });

  

</script>