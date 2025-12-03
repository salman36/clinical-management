@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('content')
  <form>
    <div class="row">
      <div class="col-md-3">
        <div class="form-group">
          <label>Date From</label>
            <div class='input-group date' id='datetimepicker1'>
                <input id="date_from" type="text" class="form-control" name="date_from"  value="<?php echo date("Y-m-d 00:00"); ?>" required/>
                <span class="input-group-addon">
                <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>Date to</label>
            <div class='input-group date' id='datetimepicker2'>
                <input id="date_to" type="text" class="form-control" name="date_to"  value="<?php echo date("Y-m-d 23:59"); ?>" required/>
                <span class="input-group-addon">
                <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
      </div>

      <div class="col-md-2">
          <label>&nbsp;</label><br>
        <button type="button" name="submit" id="submit" class="btn btn-primary " >Apply Filters</button>
      </div>

    </div>
  </form>
  <div class="row">
      <div class="col-md-12">
          <div class="table-responsive">
              <table class="table table-bordered table-responsive" style="width:100%">
                  <thead>
                  <tr>
                    <th>Date & Time</th>
                    <th>Caller Name</th>
                    <th>Contact Number</th>
                    <th>Inquiry Details</th>
                  </tr>
                  </thead>
              </table>
          </div>
      </div>
  </div>
@endsection

@section('footer_scripts')

<script>
   
   function open_window($url)
    {
      $spec = 'titlebar=no,menubar=no,location=no,width='+ (screen.width-20) +'px,height='+ (screen.height-20) +'px,top=10,left=0';
      window.open($url,'complaint_box',$spec);
    }
    function getDateTime() {
          var now     = new Date();
          var year    = now.getFullYear();
          var month   = now.getMonth()+1;
          var day     = now.getDate();
          var hour    = now.getHours();
          var minute  = now.getMinutes();
          var second  = now.getSeconds();
          if(month.toString().length == 1) {
              month = '0'+month;
          }
          if(day.toString().length == 1) {
              day = '0'+day;
          }
          if(hour.toString().length == 1) {
              hour = '0'+hour;
          }
          if(minute.toString().length == 1) {
              minute = '0'+minute;
          }
          if(second.toString().length == 1) {
              second = '0'+second;
          }
          var dateTime = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;
          return dateTime;
    }
    // $(function() {
      $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
      $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

      form = $('form');

        var table = $('table').DataTable({
          processing: false,
            serverSide: true,
            searching: false,
            stateSave: false,
            pagingType: "full_numbers",
            pageLength : 30,
            order: [[ "2" , "DESC" ]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'InquiryReport-'+getDateTime()
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'InquiryReport-'+getDateTime(),
                    exportOptions : {
                                    modifier : {
                                        // DataTables core
                                        order : 'index',  // 'current', 'applied', 'index',  'original'
                                        page : 'all',      // 'all',     'current'
                                        search : 'applied'     // 'none',    'applied', 'removed'
                                    }
                                }
                },
                {
                    extend : 'colvis'
                }
            ],
            ajax: {
              'url':'{!! route('inquiry.ajax_data') !!}',
              'data':function(d){
                d.date_from = $("input[name='date_from']").val();
                d.date_to = $("input[name='date_to']").val();
                return d;
              }
            },
            columns: [
                { data: 'time_id', name: 'time_id' },
                { data: 'name', name: 'name' },
                { data: 'mobile_no', name: 'mobile_no' },
                { data: 'complaint_comments', name: 'complaint_comments' },
               
            ]
        });


        $("#submit").click(function (e)
        {
          table.ajax.reload();
        });





        
    // });



</script>




@endsection