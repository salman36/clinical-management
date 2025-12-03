@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection

@section('content')
  <form>
    <div class="row">
        <div class="col-md-3  ">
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
        <div class="col-md-3  ">
        <div class="form-group">
          <label>Date to</label>
            <div class='input-group date' id='datetimepicker2'>
                <input id="date_to" type="text" class="form-control" name="date_to"  value="<?php echo date("Y-m-d 23:59");?>" required/>
                <span class="input-group-addon">
                <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
        </div>
        </div>
        <div class="col-md-3">
        <div class="form-group">
          <label for="">Complaint ID</label>
          <input type="text" name="lead_id" id="lead_id" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        </div>
        <div class="col-md-3">
        <div class="form-group">
          <label for="">Phone Number</label>
          <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="" aria-describedby="helpId">
        </div>
        </div>



        <div class="col-md-3">
        <div class="form-group">
          <label>Complaint Status</label>
          <select class='form-control' name='complaint_status'>
            <option value=''>All</option>
            <option value='Pending'>Pending</option>
            <option value='In Progress'>In Progress</option>
            <option value='Cancelled'>Cancelled</option>
            <option value='Closed'>Completed</option>
          </select>
        </div>
        </div>
        <div class="col-md-3">
        {{-- <div class="form-group">
          <label>Complaint Type</label>
          <select class='form-control' name='complaint_type'>
            <option value=''>All</option>
            <option value='complaint'>Complaint</option>
            <option value='inquiry'>Inquiry</option>
          </select>
        </div> --}}
        </div>
        <div class="col-md-2 text-right">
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
                    <th>Complaint #</th>
                    <th>Name</th>
                    <th>Contact Number</th>
                    <th>Date & Time</th>
                    <th>Queue</th>
                    <th>CRO Comments</th>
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
            //order: [[ "2" , "DESC" ]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    text:      '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                    title: 'ComplaintReport-'+getDateTime(),
                    action: newexportaction
                },
                {
                    extend: 'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                    title: 'ComplaintReport-'+getDateTime(),
                    action: newexportaction,
                    exportOptions : {
                                    modifier : {
                                        // DataTables core
                                        order : 'index',  // 'current', 'applied', 'index',  'original'
                                        page : 'all',      // 'all',    'current'
                                        search : 'applied'     // 'none',    'applied', 'removed'
                                    }
                                }
                },
                // {
                //     extend: 'excelHtml5',
                //     text:      '<i class="fa fa-file-excel-o"></i>&nbsp;Export All In Excel',
                //     title: 'ComplaintReport-'+getDateTime(),
                //     action: newexportaction
                // },
                {
                    extend : 'colvis'
                }
            ],
            ajax: {
              'url':'{!! route('complaints.ajax_data') !!}',
              'data':function(d){
                d.date_from = $("input[name='date_from']").val();
                d.date_to = $("input[name='date_to']").val();
                d.phone_number = $("input[name='phone_number']").val();
                d.id = $("input[name='lead_id']").val();
                d.complaint_status = $("select[name='complaint_status']").val();
                d.province_id = $("select[name='province_id']").val();
                d.complaint_type = $("select[name='complaint_type']").val();
                d.queue_type = $("select[name='queue_type']").val();
                return d;
              }
            },
            columns: [
                { data: 'lead_id', name: 'lead_id' },
                { data: 'full_name', name: 'full_name' },
                { data: 'cli', name: 'cli' },
                { data: 'time_id', name: 'time_id' },
                { data: 'queue', name: 'queue' },
                { data: 'cro_comments', name: 'cro_comments' },
                { data: 'actions', name: 'actions' },
            ]
        });
        $("#submit").click(function (e)
        {
            var date_start	    =	$('#date_from').val();
            var date_end		=	$('#date_to').val();
            var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);
            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay));

            var exct_diff = Math.ceil(diffDays );
            if (exct_diff  > 180) {
                alert('You cannot Fetch more then a 6 month data.');
                return false;
            }
          table.ajax.reload();
        });
    // });

   function newexportaction(e, dt, button, config) {
       var self = this;
       var oldStart = dt.settings()[0]._iDisplayStart;
       dt.one('preXhr', function (e, s, data) {
           // Just this once, load all data from the server...
           data.start = 0;
           data.length = 2147483647;
           dt.one('preDraw', function (e, settings) {
               // Call the original action function
               if (button[0].className.indexOf('buttons-copy') >= 0) {
                   $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
               } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                   $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                       $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                       $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
               } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                   $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                       $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                       $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
               } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                   $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                       $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                       $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
               } else if (button[0].className.indexOf('buttons-print') >= 0) {
                   $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
               }
               dt.one('preXhr', function (e, s, data) {
                   // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                   // Set the property to what it was before exporting.
                   settings._iDisplayStart = oldStart;
                   data.start = oldStart;
               });
               // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
               setTimeout(dt.ajax.reload, 0);
               // Prevent rendering of the full data to the DOM
               return false;
           });
       });
       // Requery the server with the new one-time export settings
       dt.ajax.reload();
   };
</script>
@endsection