@extends('layouts.admin_template')

@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('css/datatables.bootstrap.min.css') }}"/>
@endsection
@section('top_form_buttons')
@if(Auth::user()->can('create_ticket'))
<a href="{{ route("ticket.create") }}" class="btn btn-success btn-sm pull-right right-margin"><i class="fa fa-plus"></i>Open Ticket Form</a>
@endif
@endsection
@section('content')

<form id="reportForm">

    <div class="row">
        <div class="col-md-12">

        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Date From</label>
                    <div class='input-group date' id='datetimepicker1'>
                        <input id="date_from" type="text" class="form-control" name="date_from"
                        value="<?php echo date("Y-m-d 00:00"); ?>" required/>
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 ">
                <div class="form-group">
                    <label>Date to</label>
                    <div class='input-group date' id='datetimepicker2'>
                        <input id="date_to" type="text" class="form-control" name="date_to"
                        value="<?php echo date("Y-m-d 23:59");?>" required/>
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label for="">Ticket ID</label>
                    <input type="text" name="id" id="id" class="form-control" placeholder=""
                    aria-describedby="helpId">
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label for="">Phone Number</label>
                    <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder=""
                    aria-describedby="helpId">
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Ticket Status</label>
                    <select class='form-control' name='complaint_status' id="complaint_status">
                        <option value=''>All</option>
                        @foreach(getActiveStatus() as $t_key => $status)
                        <option value="{{$t_key}}">{{$status}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
                <div class="col-md-3 col-lg-3">
                    <div class="form-group">
                        <label>Ticket Type</label>
                        <select class='form-control' name='complaint_type' id="complaint_type" >
                            <option value=''>Select</option>
                            @if(!empty($ticket_types))
                            @foreach($ticket_types as $t_key => $type)
                            <option value="{{$type->id}}">{{$type->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-lg-3">
                    <div class="form-group">
                        <label>Region</label>
                        <select class='form-control' name='region' id="region">
                            <option value=''>Select</option>
                            @foreach(getUserAssignedRegion(Auth::user()->id) as $t_key => $reg)
                            <option value="{{$reg->id}}">{{$reg->name}}</option>
                            @endforeach
                        </select>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 ">
                <div class="form-group">
                    <label>Campus Name</label>
                    <select class='form-control' name='campus[]' id="campus" multiple>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Ticket Flow</label>
                    <select class='form-control' name='ticket_flow' id="ticket_flow">
                        <option value='all'>All</option>
                        <option value='external'>External</option>
                        <option value='internal'>Internal</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Category</label>
                    <select class='form-control' name='call_cate' id="call_cate">
                        <option value="">All</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Sub Category</label>
                    <select class='form-control' name='sub_category' id="sub_category">
                       
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>Ticket Priority</label>
                    <select class='form-control' name='priority_name' id="priority_name">
                        <option value="">Select Priority</option>
                        @if(!empty($priorities))
                            @foreach($priorities as $id => $name)
                            <option value="{{ $id }}" @if(isset($ticket->priority_id) && $ticket->priority_id == $id) selected="selected" @endif>{{ $name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3 col-lg-3">
                <div class="form-group">
                    <label>City</label>
                    <select class='form-control' name='city' id="city">
                        <option value="">Select City</option>
                        @if(!empty($cities))
                            @foreach($cities as $id => $name)
                            <option value="{{ $id }}" @if(isset($ticket->city_id) && $ticket->city_id == $id) selected="selected" @endif>{{ $name}}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-md-9 col-lg-9">
                <div class="btn-toolbar padding-float-right">
                    <button type="button" class="btn btn-success pull-right" id="submit"><i class="fa fa-search"></i> Apply
                        Filters
                    </button>
                    <button type="button" id="export_report"
                    class="btn btn-primary pull-right mrgn-right"><i class="fa fa-download"></i> Export All
                </button>
                </div>
            </div>
        </div>
    </div>
</form>
<div class="row"></div>
<div class="pipeline_loader" id="loader_show">
    <img src="{{url('images/805.gif')}}" height="100px" width="100px" alt="Loading" height="42"
    width="42">
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered table-responsive full-width">
                <thead>
                    <tr>
                        <th>Ticket ID#</th>
                        <th>Lead ID#</th>
                        <th>Entry Date</th>
                        <th>Updated At</th>
                        <th>Updated By</th>
                        <th>CLI</th>
                        <th>Extension</th>
                        <th>Agent</th>
                        <th>Queue</th>
                        <th>Status</th>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>CNIC  </th>
                        <th>Contact Number</th>
                        <th>Other  </th>
                        <th>Parent Name</th>
                        <th>Parent Type</th>
                        <th>Teacher Name  </th>
                        <th>Class   </th>
                        <th>Type</th>
                        <th>Category   </th>
                        <th>Sub Category   </th>
                        <th>Region </th>
                        <th>Campus Name</th>
                        <th>School Name</th>
                        <th>City </th>
                        <th>Emp. ID </th>
                        <th>Priority</th>
                        <th>Ticket Flow</th>
                        <th>RO Departments</th>
                        <th>Comments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection
@section('footer_scripts')
<script nonce="2726c7f26c">
    $(document).ready(function () {
        $('select').select2({
            theme: "bootstrap",
            width: "100%",
            templateSelection: iformat,
            templateResult: iformat,
            allowHtml: true
        });
        

        // var dataTable = $('table').DataTable();

            //ajaxPrepareHtml('comp', 'complaint');
        });
        var table = '';

    // function open_window($url) {
    //     $spec = 'titlebar=no,menubar=no,location=no,width=' + (screen.width - 20) + 'px,height=' + (screen.height - 20) + 'px,top=10,left=0';
    //     window.open($url, 'complaint_box', $spec);
    // }
    

    function getDateTime() {
        var now = new Date();
        var year = now.getFullYear();
        var month = now.getMonth() + 1;
        var day = now.getDate();
        var hour = now.getHours();
        var minute = now.getMinutes();
        var second = now.getSeconds();
        if (month.toString().length == 1) {
            month = '0' + month;
        }
        if (day.toString().length == 1) {
            day = '0' + day;
        }
        if (hour.toString().length == 1) {
            hour = '0' + hour;
        }
        if (minute.toString().length == 1) {
            minute = '0' + minute;
        }
        if (second.toString().length == 1) {
            second = '0' + second;
        }
        var dateTime = year + '-' + month + '-' + day + ' ' + hour + ':' + minute + ':' + second;
        return dateTime;
    }

        // $(function() {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

            form = $('form');
            var table = $('table').DataTable({
                fixedColumns: {
                left: 1,
                right: 1
            },
            fixedHeader: {
                header: true,
                footer: true
            },
            scrollCollapse: true,
            scrollX: true,
            "initComplete": function(settings, json) {
                $('.dataTables_scrollBody thead tr').css({display:'collapse'});
            },
            scrollY: 350,
                processing: false,
                serverSide: true,
                searching: false,
                stateSave: false,
                pagingType: "full_numbers",
                pageLength: 30,
            //order: [[ "2" , "DESC" ]],
            dom: 'Bfrtip',
            buttons: [
            {
                extend: 'csvHtml5',
                text: '<i class="fa fa-file-text-o"></i>&nbsp; CSV',
                title: 'ComplaintReport-' + getDateTime(),
                action: newexportaction
            },
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',
                title: 'ComplaintReport-' + getDateTime(),
                action: newexportaction,
                exportOptions: {
                    modifier: {
                            // DataTables core
                            order: 'index',  // 'current', 'applied', 'index',  'original'
                            page: 'all',      // 'all',    'current'
                            search: 'applied'     // 'none',    'applied', 'removed'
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
                    extend: 'colvis'
                }
                ],
                ajax: {
                    'url': '{!! route('complaints.ajax_data') !!}',
                    'data': function (d) {
                        d.date_from = $("input[name='date_from']").val();
                        d.date_to = $("input[name='date_to']").val();
                        d.phone_number = $("input[name='phone_number']").val();
                        d.id = $("input[name='id']").val();
                        d.ticket_flow = $("select[name='ticket_flow']").val();
                        d.complaint_type = $("select[name='complaint_type']").val();
                        d.complaint_status = $("select[name='complaint_status']").val();
                        d.call_cate = $("select[name='call_cate']").val();
                        d.sub_category = $("select[name='sub_category']").val();
                        d.priority_name = $("select[name='priority_name']").val();
                        d.city = $("select[name='city']").val();
                        d.region = $("select[name='region']").val();
                        d.campus = $("select[name='campus[]']").val();
                        return d;
                    }
                },
                columns: [
                {data: 'id', name: 'id'},
                {data: 'lead_id', name: 'lead_id'},
                {data: 'time_id', name: 'time_id'},
                {data: 'updated_at', name: 'updated_at'},
                {data: 'updated_by_name', name: 'updated_by_name'},
                {data:'cli',name:'cli'},
                {data: 'extension', name: 'extension'},
                {data: 'agent', name: 'agent'},
                {data: 'queue', name: 'queue'},
                {data: 'status', name: 'status'},
                {data: 'first_name', name: 'first_name'},
                {data: 'field2', name: 'field2'},
                {data: 'email', name: 'email'},
                {data: 'age', name: 'age'},
                {data: 'field3', name: 'field3'},
                {data: 'contact_number', name: 'contact_number'},
                {data: 'other', name: 'other'},
                {data: 'field5', name: 'field5'},
                {data: 'parent_type', name: 'parent_type'},
                {data: 'field4', name: 'field4'},
                {data: 'field1', name: 'field1'},
                {data: 'type', name: 'type'},
                {data: 'call_cate', name: 'call_cate'},
                {data: 'field7', name: 'field7'},
                {data: 'region', name: 'region'},
                {data: 'campus', name: 'campus'},
                {data: 'field6', name: 'field6'},
                {data: 'city', name: 'city'},
                {data: 'emp_id', name: 'emp_id'},
                {data: 'priority_name', name: 'priority_name'},
                {data: 'ticket_flow', name: 'ticket_flow'},
                {data: 'ro_departments', name: 'ro_departments'},
                {data: 'cro_comments', name: 'cro_comments'},
                {data: 'actions', name: 'actions'},
                ]
            });
            
            table.ajax.reload();
            $("#submit").click(function (e) {
                
                $("#loader_show").show();
                var date_start = $('#date_from').val();
                var date_end = $('#date_to').val();
                var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
                var firstDate = new Date(date_start);
                var secondDate = new Date(date_end);
                var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));

                var exct_diff = Math.ceil(diffDays);
                if (exct_diff > 93) {
                    alert('You cannot Fetch more then a 3 months data.');
                    $("#loader_show").hide();
                    return false;
                }
                change_columns();
                table.ajax.reload();
                $("#loader_show").hide();
                
                return false;
            });
            $(function(){
                $("#region").on('change', function(){
                ajaxGetOption(this , '{{route('escalation_matrix.ajax_get_campus_tickets')}}' ,'campus' );
                })
            });
            $(function(){
                $("#call_cate").on('change', function(){
                    ajaxGetSubCategory(this , '{{route('tickets.getsubCategory')}}' ,'sub_category' );
                })
            });
            $(function(){
                $("#export_report").on('click', function(){
                    export_report();
                })
                $(document).on('click','body .open_btn_class',function(){
                    var short_name =$(this).attr("data-short_name");
                            var url =$(this).attr("data-url");
                            open_window(url);
                });

            });
            

            function ajaxGetOption(obj, url, append_id) {
                var selected_item = $(obj).val();
                console.log(selected_item);
                $("#loader_show").show();
                $('#' + append_id).append([]);
                $('#' + append_id).trigger('change');
                $.ajax({
                    type: "POST",
                    dataType: "html",
                    url: url,
                    data: {region: selected_item, "_token": "{{ csrf_token() }}"},
                    success: function (result) {
                        $('#' + append_id).html(result);
                        $('#' + append_id).trigger('change');
                        $("#loader_show").hide();
                    }
                });
            }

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

        function export_report() {
            var date_start = $('#date_from').val();
            var date_end = $('#date_to').val();

            var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
            var firstDate = new Date(date_start);
            var secondDate = new Date(date_end);

            var diffDays = Math.abs((firstDate.getTime() - secondDate.getTime()) / (oneDay));
            var exct_diff = Math.ceil(diffDays);
            if (exct_diff > 93) {
                alert('You cannot Export more then 3 months data.');
                return false;
            }

            location.href = "{{url('/')}}/tickets/export?export=1&" + $("#reportForm").serialize();
        }
            $("body").on('click', '#edit_ticket', function (e) {
                $url = $(this).data("route");
                $spec = 'titlebar=no,menubar=no,location=no,width=' + (screen.width - 20) + 'px,height=' + (screen.height - 20) + 'px,top=10,left=0';
                window.open($url, 'complaint_box', $spec);
            });
            $("body").on('click', '.read-more', function (e) {
                var hrefid = $(this).data('id');
                if($('.first'+hrefid).css("display") == "none"){
                    $('.first'+hrefid).show();
                }else{
                    $('.first'+hrefid).hide();
                }
            });
            $("body").on('click', '.read-more', function (e) {
               
            });
            function change_columns() {
                var ticket_flow = $('#ticket_flow').val();
                if(ticket_flow == 'internal'){
                    table.column( 11 ).visible( false );
                    table.column( 12 ).visible( false );
                    table.column( 13 ).visible( false );
                    table.column( 14 ).visible( false );
                    table.column( 16 ).visible( false );
                    table.column( 17 ).visible( false );
                    table.column( 18 ).visible( false );
                    table.column( 19 ).visible( false );
                    table.column( 20 ).visible( false );
                    table.column( 28 ).visible( false );
                    table.column( 31 ).visible( true );
                    // renameColumnHeader(10, 'Name');
                }else{
                    table.column( 11 ).visible( true );
                    table.column( 12 ).visible( true );
                    table.column( 13 ).visible( true );
                    table.column( 14 ).visible( true );
                    table.column( 16 ).visible( true );
                    table.column( 17 ).visible( true );
                    table.column( 18 ).visible( true );
                    table.column( 19 ).visible( true );
                    table.column( 20 ).visible( true );
                    table.column( 28 ).visible( true );
                    table.column( 31 ).visible( false );
                    // renameColumnHeader(10, 'Student Name');
                }
                
                
            }
    // function renameColumnHeader(columnIndex, newName) {
    //     var header = table.column(columnIndex).header();
    //     header.innerHTML = newName;
    // }
            function ajaxGetSubCategory(obj, url, append_id) {
               
                var selected_item = $(obj).val();
                console.log(selected_item);
                $("#loader_show").show();
                $('#' + append_id).append([]);
                $('#' + append_id).trigger('change');
                $.ajax({
                    type: "GET",
                    dataType: "html",
                    url: url,
                    data: {categoryId: selected_item, "_token": "{{ csrf_token() }}"},
                    success: function (result) {
                        $('#' + append_id).html(result);
                        $('#' + append_id).trigger('change');
                        $("#loader_show").hide();
                    }
                });
            }


            $('#ticket_flow').on('change', function () {
                var categoryId = this.value;
               $('#call_cate').empty();
               $('#sub_category').empty();
                $.ajax({
                    url: "{{url('ticket/getCategory')}}",
                    type: "get",
                    data: {
                        categoryId: categoryId,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        console.log(res);
                     $('#call_cate').empty();

                     $('#call_cate').html('<option  value="">-- Select Category --</option>');
                        $.each(res, function (key, value) {
                            $("#call_cate").append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    }
                });
            });
    </script>
    @endsection