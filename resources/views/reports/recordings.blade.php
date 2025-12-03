<div id='loadingbox' style="position:fixed;z-index:10000;float:left;top:0;left:0;width:100%;height:100%;background-color:rgba(50, 50, 50, 0.5);">

        <div style="position:fixed;left:50%;top:45%; background:white;padding:20px;font-size:1.2em"> Loading...</div>
 
</div>
@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
@endsection

@section('top_form_buttons')
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>



<form class="form-horizontal" method="post" id="reportForm" >
        {{ csrf_field() }}
<div class="row">
     <div class="col-md-12">
           
            <div class="box box-primary">
                <div class="box-header"  style="background: #3c8dbc;padding: 3px;">
                    <h3 class="box-title" style="color: white">Recording</h3>
                </div>
                <div class="box-body">
                    <div class="col-sm-4">
                        <div class="form-group {{ $errors->has('client_id') ? ' has-error' : '' }} required-field">
                            <label for="client_id" class="col-md-4 control-label">Client</label>
            
                            <div class="col-md-8">
                                <select name="clients" id="clients" class="select2 form-control"    onchange="get_available_campaigns(this.value)" required>
                                    <option value="">Select</option>
                                    
                                    @foreach($clients as $client)

                                    <option value="{{ $client->client_name }}" @if( $client->client_name == $clientID ) selected   @endif>{{$client->client_name}}</option>

                                    @endforeach
                                    
                                </select>
        
                                @if ($errors->has('client_id'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('client_name') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('campaign') ? ' has-error' : '' }} required-field">
                            <label for="campaign" class="col-md-4 control-label">Campaign</label>
        
                            <div class="col-md-8">
                                <select id="campaign" name="campaign"  class="select2 form-control" onchange="get_available_queues(this.value)">
        
        
                                </select>
    
                                @if ($errors->has('campaign'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('campaign') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group {{ $errors->has('queue') ? ' has-error' : '' }} ">
                            <label for="queue" class="col-md-4 control-label">Queue</label>
        
                            <div class="col-md-8">
                                <select id="queue" name="queue"  class="select2 form-control" onchange="get_available_agents(this.value,$('#campaign').val())">
        
        
                                </select>
    
                                @if ($errors->has('queue'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('queue') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group {{ $errors->has('agent') ? ' has-error' : '' }} ">
                            <label for="agent" class="col-md-4 control-label">Agent</label>
        
                            <div class="col-md-8">
                                <select id="agent" name="agent"  class="select2 form-control">
        
        
                                </select>
    
                                @if ($errors->has('agent'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('agent') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                        
                    </div>

                    
                    <div class="col-md-4">
                        <div class="form-group {{ $errors->has('date_start') ? ' has-error' : '' }} required-field">
                            <label for="date_start" class="col-md-4 control-label">Start Date</label>
        
                            <div class="col-sm-7" style="margin-left: 15px">
                                <div class="form-group">
                                    <div class='input-group date' id='datetimepicker2'>
                                        <input id="date_start" type="text" class="form-control" name="date_start"  value="<?=(isset($_REQUEST['start_date']) ? $_REQUEST['start_date'] : date("y-m-d 00:00:00") ) ?>" required/>
                                        <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
        
                                @if ($errors->has('date_start'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('date_start') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('date_end') ? ' has-error' : '' }} required-field" style="margin-top: -10px">
                            <label for="date_end" class="col-md-4 control-label">End Date</label>
        
                            <div class="col-sm-7" style="margin-left: 15px;">
        
                                <div class="form-group">
                                    <div class='input-group date' id='datetimepicker1'>
        
                                        <input id="date_end" type="text" class="form-control" name="date_end" value="<?=(isset($_REQUEST['date_end']) ? $_REQUEST['date_end'] : date("y-m-d 23:59:59") ) ?>" required/>
                                        <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
        
                                @if ($errors->has('date_end'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('date_end') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('type') ? ' has-error' : '' }} " style="margin-top: -30px">
                            <label for="type" class="col-md-4 control-label">Type</label>
        
                            <div class="col-md-8">
                                <select id="type" name="type"  class=" form-control">
                                    <option value="Inbound">Inbound</option>
                                    <option value="manual">Manual</option>
        
                                </select>
    
                                @if ($errors->has('type'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('type') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group {{ $errors->has('cli') ? ' has-error' : '' }} ">
                            <label for="cli" class="col-md-4 control-label">CLI</label>
        
                            <div class="col-md-8">
                                <input type="text" id='cli' name='cli' value='' class='form-control'>
    
                                @if ($errors->has('cli'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('cli') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                    </div>
                <div class="col-md-4">
                    <div class="form-group {{ $errors->has('disposition') ? ' has-error' : '' }} required-field">
                        <label for="disposition" class="col-md-4 control-label">Disposition</label>
    
                        <div class="col-md-8">
                            <select id="disposition" name="disposition"  class="select2 form-control" >
                                
    
                            </select>

                            @if ($errors->has('disposition'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('disposition') }}</strong>
                                    </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group {{ $errors->has('leadid') ? ' has-error' : '' }} ">
                            <label for="leadid" class="col-md-4 control-label">Lead Id</label>
        
                            <div class="col-md-8">
                                <input type="test" id='leadid' name='leadid' value='' class='form-control'>
                                @if ($errors->has('leadid'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('leadid') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>
                    <div class="form-group {{ $errors->has('duration') ? ' has-error' : '' }} ">
                        <label for="duration" class="col-md-4 control-label">Duration</label>
    
                        <div class="col-md-8">
                            <input type="number" id='duration' name='duration' value='' class='form-control'>
                            <p class="text-sm text-muted">Seconds (minimum call duration)</p>
                            @if ($errors->has('duration'))
                                <span class="help-block">
                                        <strong>{{ $errors->first('duration') }}</strong>
                                    </span>
                            @endif
                        </div>
                    </div>
                    

                   

                    <button type="submit"   class="btn btn-success pull-right" onsubmit="get_report"><i class="fa fa-search"></i> Search</button>
                   


                </div>
                    

                </div>
            </div>

                

          
     </div>
</div>


</form>
<div class="row">
    <div class="col-sm-12">
       <div id="report_portion"></div>
    </div>
</div>



        {{-- <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
		 <iframe frameborder="0" src="https://lhrfwd.ibexglobal.com/admin_lhr_cloud/public1/recording_main2_2018.php" width="100%" height="800"></iframe>
                </div>
            </div>
        </div> --}}
@endsection

@section('footer_scripts')

<script type="text/javascript">

    $(function () {
        $("#loadingbox").hide();
        $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
        $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

        $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
            $(this).data('DateTimePicker').hide();
        });

    });

    $( document ).ajaxStart(function(){
        $("#loadingbox").show();
    });

    $( document ).ajaxStop(function(){
        $("#loadingbox").hide();
    });

    function get_available_campaigns(id) {
        $('#campaign').empty();
        $('#queue').empty();
        $('#agent').empty();
        $('#disposition').empty();
        if(id == '')
        {
            return false;
        }
            
        campaign_id = 0;
        $.ajax({
            type: "GET",
            url: '{{url('callcenter_recordings/fetchCompaigns/')}}/'+id,
            success: function (data) {
                $('#campaign').empty();
                //$('#campaign').append('<option value="">All</option>');
                for(var i = 0; i < data.length; i++) {
                    if(i==0) campaign_id = data[i].virtual_queue;
                    $('#campaign').append('<option value='+data[i].virtual_queue+'   >'+data[i].virtual_queue+'</option>');
                }
               
                get_available_queues(campaign_id);
            },
            dataType: "json"
        });
    }

    

    function get_available_queues(id) {
        $('#queue').empty();
        $('#agent').empty();
        $('#disposition').empty();
        if(id == '')
            return false;
       
        $.ajax({
            type: "GET",
            url: '{{url('callcenter_recordings/fetchQueues/')}}/'+id,
            success: function (data) {
                queue = "";
                $('#queue').append('<option value="all">All</option>');
                for(var i = 0; i < data.length; i++) {
                    if(i==0)
                        queue = data[i].queue;
                    $('#queue').append('<option value='+data[i].queue+'   >'+data[i].queue+'</option>');
                }
                get_available_dispositions(queue);
            },
            dataType: "json"
        }).then(get_available_agents('All',id));


    }

    function get_available_dispositions(id) {
        $('#disposition').empty();
        if(id == '')
            return false;
        $.ajax({
            type: "GET",
            url: '{{url('callcenter_recordings/fetchDispositions/')}}/'+id,
            success: function (data) {
                //$('#disposition').empty();
                $('#disposition').append('<option value="all">All</option>');
                for(var i = 0; i < data.length; i++) {
                    if (typeof data[i].disposition_desc == 'undefined')
                        $('#disposition').append("<option value='"+data[i].disposition+"'>"+data[i].disposition+"</option>");
                    else
                        $('#disposition').append("<option value='"+data[i].disposition+"'>"+data[i].disposition_desc+"</option>");
                }
            },
            dataType: "json"
        });
    } // END function get_available_dispositions


    function get_available_agents(queue_id,campaign_id) {
       
        $('#agent').empty();
        if(queue_id == '' && campaign_id=='')
            return false;

        $.ajax({
            type: "GET",
            url: '{{url('callcenter_recordings/fetchAgents/')}}/'+queue_id+"/"+campaign_id,
            success: function (data) {
                
                
                //$('#agent').empty();
                if(typeof data === 'object' && data.length > 0)
                {
                    $('#agent').append('<option value="all">All</option>');
                    for(var i = 0; i < data.length; i++) {
                        $('#agent').append('<option value='+data[i].extension+'   >'+data[i].full_name+' ('+data[i].extension+')</option>');
                    }
                }
                else
                {
                    $('#agent').append('<option value="">---No Member Exist---</option>');
                }
                
               
            },
            dataType: "json"
        });
    }

    $("#reportForm").submit(function(e){
        e.preventDefault();
        form = $(this).serialize();
        
        // $("#report_portion").load("{{url('callcenter_recordings/getRecordingReport')}}",form);
        $.ajax({
            url:"{{url('callcenter_recordings/getRecordingReport')}}",
            dataType: 'html',
            type: 'POST',
            data: form,
            success: function(result){
                $("#report_portion").html(result);
            },
            error:function(error){
                $("#report_portion").html("<p class='text-danger'>An error occurred while generating report.</p>");
            }
        })

    });


    

</script>

@endsection
