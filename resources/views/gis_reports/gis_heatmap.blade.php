
@extends('layouts.admin_template')

@section('header_scripts')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/dataTables.bootstrap.min.css') }}"/>
@endsection
@section('content')
<style>
    .even{background-color: #d8e9f3  !important;}
    .select2{ width: 100% };
    .text-wrap{
        white-space:normal;
    }
    .width-200{
        width:105px;
    }
    #gis_report_table_data
    {
        font-size: 12px !important;
    }
    #reportForm .form-group {
        margin-bottom: 7px !important;
    }
    #heatmap {
        height: 100%;
    }

</style>
    <form class="form-horizontal" method="post" id="reportForm" action="">

        <div id="div_report_filter" >
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date_start" class="col-md-4 control-label">Start Date</label>
                        <div class="col-sm-8">
                                <div class='input-group date' id='datetimepicker1'>
                                    <input id="date_start" type="text" class="form-control" name="date_start"  value="<?php echo date("Y-m-d 00:00:00"); ?>" required/>
                                <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date_end" class="col-md-4 control-label">End Date</label>

                        <div class="col-sm-8">
                                <div class='input-group date' id='datetimepicker2'>
                                    <input id="date_end" type="text" class="form-control" name="date_end"  value="<?php echo date("Y-m-d 23:59:59"); ?>" required/>
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="case_number" class="col-md-4 control-label">Case Number</label>
                        <div class="col-md-8">
                            <input type="test" id='case_number' placeholder="Case Number" name='case_number' class='form-control'>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="col-md-4 control-label">Case Nature</label>
                        <div class="col-sm-8">
                            <select id="level1_case_nature_id" name="level1_case_nature_id" class="select2 form-control">
                                <option value="">Select Case Nature</option>
                                @if(isset($level1_case_natures))
                                    @foreach($level1_case_natures as $level1_case_nature)
                                        <option value="{{ $level1_case_nature->id }}" >{{ $level1_case_nature->level1_case_nature }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="col-md-4 control-label">Level 2</label>
                        <div class="col-sm-8">
                            <select id="level2_case_id" name="level2_case_id" class="select2 form-control">
                                <option value="">Select Level 2</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group  ">
                        <label class="col-md-4 control-label">Level 3</label>
                        <div class="col-sm-8">
                            <select id="level3_case_id" name="level3_case_id" class="select2 form-control">
                                <option value="">Select Level 3</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group {{ $errors->has('district_id') ? ' has-error' : '' }}">
                        <label for="district_id" class="col-md-4 control-label">Select District</label>
                        <div class="col-md-8">
                            <select id="district_id" name="district_id[]" multiple class="form-control" placeholder='Select District'>
                                @if(isset($user_districts))
                                    @foreach($user_districts as $district)
                                        <option value="{{ $district->id }}" @if( $district->id == '') selected   @endif>{{ $district->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group {{ $errors->has('circle_id') ? ' has-error' : '' }}">
                        <label for="circle_id" class="col-md-4 control-label">Select Circle</label>
                        <div class="col-md-8">
                            <select id="circle_id" name="circle_id" class="form-control" placeholder='Select Circle'>
                                <option value="">Select Circle</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group {{ $errors->has('station_id') ? ' has-error' : '' }}">
                        <label for="station" class="col-md-4 control-label">Select Station</label>
                        <div class="col-md-8">
                            <select id="station_id" name="station_id" class="form-control" placeholder='Select Station'>
                                <option value="">Select Station</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="campaign" class="col-md-4 control-label">Case Status</label>
                        <div class="col-md-8">
                            <select id="case_status" name="case_status[]" multiple class="form-control" >
                                @if(isset($case_statuses))
                                    @foreach($case_statuses as $case_status)
                                        <option value="{{ $case_status->name }}" @if( $case_status->name == '' ) selected   @endif >{{ ucwords($case_status->name) }}</option>
                                    @endforeach
                                @endif

                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="cli" class="col-md-4 control-label">Phone No.</label>
                        <div class="col-md-8">
                            <input type="text" id='cli' name='cli' placeholder='Enter Phone No.' class='form-control'>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group ">
                        <label for="agent" class="col-md-4 control-label">By Agent</label>
                        <div class="col-md-8">
                            <input type="text" id='agent' name='agent' placeholder='Agent/Call Taker' class='form-control'>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit"   class="btn btn-success pull-right" onsubmit="get_report"><i class="fa fa-search"></i> Search</button>
            <button type="button" onclick="reset_form('reportForm');" style="margin-right: 5px;"  class="btn btn-primary pull-right" onsubmit="get_report"><i class="fa fa-refresh"></i> Reset</button>
        </div>
    </form>

<div class="row">

    <!--Main layout-->
    <main class=" m-0 p-0">
        <div class="container-fluid m-0 p-0">

            <!--Google map-->
            <div id="map" class="z-depth-1-half map-container-4" style="height: 800px; width: 100%"></div>

        </div>
    </main>
</div>

@endsection

@section('footer_scripts')

    <script type="text/javascript">

        $("#show_hide_search_button").click(function (){
           if($("#div_report_filter").is(":visible") )
           {
               $("#div_report_filter").slideUp();
               $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
           }
           else
           {
               $("#div_report_filter").slideDown();
               $(this).find('i').removeClass('fa-minus').addClass('fa-plus');
           }

        });

/*
        setInterval(function(){
                // alert("Hello");
                $('#reportForm').submit();
            },
            60000);*/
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


        $('.buttons-excel, .buttons-csv,.buttons-pdf, .buttons-colvis').each(function() {
            $(this).removeClass('btn-default').addClass('btn btn-primary');
        });
        // open view detail popup
        function view_lead(lead_id)
        {
            url = '{{ url('case_report/detail') }}/'+lead_id;
            window.open(url,'_blank', 'toolbar=no, scrollbars=yes, resizable=yes, top=500, left=500, width=1200, height=700');
        }

        $(document).ready(function () {
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});
			
            $.fn.dataTable.ext.errMode = 'none';
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });


			$('#reportForm').on('submit', function(e) {
//            table.draw();
				$.ajax({
					url:"{!! route('gis_report.get_latlong') !!}",
					dataType: 'json',
					type: 'POST',
					data :  $("#reportForm").serializeArray(),
					success: function(result){
						var mapLatLong = [];
						if(result!='' && result.length > 0){
							$.each(result, function(i, item) {
								mapLatLong.push(new google.maps.LatLng(item.lat, item.long));
							});
							heatmap.set('data',mapLatLong);
						}
						else{
							heatmap.set('data',mapLatLong);
						}
					},
					error:function(error){

					}
				});

				e.preventDefault();
			});
			
            $("#map").css("position","fixed !important");
            $('#level1_case_nature_id').change(function() {
                $.ajax({
                    url:"{!! route('gis_report.get_level2') !!}",
                    dataType: 'html',
                    type: 'GET',
                    data :  {case_nature_id: this.value},
                    success: function(result){
                        $("#level3_case_id").html('<option value="">Select Level 3</option>');
                        if(result!='')
                            $("#level2_case_id").html(result);
                    },
                    error:function(error){

                    }
                });
            });
            $('#level2_case_id').change(function() {
                $.ajax({
                    url:"{!! route('gis_report.get_level3') !!}",
                    dataType: 'html',
                    type: 'GET',
                    data :  {case_nature_id: this.value},
                    success: function(result){
                        if(result!='')
                            $("#level3_case_id").html(result);
                    },
                    error:function(error){

                    }
                });
            });
            $('#district_id').change(function() {
                $.ajax({
                    url:"{!! route('gis_report.get_circles') !!}",
                    dataType: 'html',
                    type: 'GET',
                    data :  {district_id: $("#district_id").val()},
                    success: function(result){
                        $("#station_id").html('<option value="">Select Station</option>');
                        if(result!='')
                            $("#circle_id").html(result);
                    },
                    error:function(error){

                    }
                });
            });
            $('#circle_id').change(function() {
                $.ajax({
                    url:"{!! route('gis_report.get_stations') !!}",
                    dataType: 'html',
                    type: 'GET',
                    data :  {police_circle_id: this.value},
                    success: function(result){
                        if(result!='')
                            $("#station_id").html(result);
                    },
                    error:function(error){

                    }
                });
            });
            $('#case_status').select2({
                theme: "bootstrap",
                width: "100%",
                templateSelection: iformat,
                templateResult: iformat,
                allowHtml: true
                ,placeholder: {
                    id: '-1', // the value of the option
                    text: 'Select Case Status'
                }
            });
            $('#district_id').select2({
                theme: "bootstrap",
                width: "100%",
                templateSelection: iformat,
                templateResult: iformat,
                allowHtml: true
                ,placeholder: {
                    id: '-1', // the value of the option
                    text: 'Select District'
                }
            });
        });

    </script>


    <script>

        // This example requires the Visualization library. Include the libraries=visualization
        // parameter when you first load the API. For example:
        // <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=visualization">

        var map, heatmap;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 7,
                center: {lat: 31.1704063, lng: 72.7097161},
                //center: {lat: 37.775, lng: -122.434},
                mapTypeId: 'roadmap'
            });

            heatmap = new google.maps.visualization.HeatmapLayer({
                //data: getPoints(),
                map: map
            });
        }

        function toggleHeatmap() {
            heatmap.setMap(heatmap.getMap() ? null : map);
        }

        function changeGradient() {
            var gradient = [
                'rgba(0, 255, 255, 0)',
                'rgba(0, 255, 255, 1)',
                'rgba(0, 191, 255, 1)',
                'rgba(0, 127, 255, 1)',
                'rgba(0, 63, 255, 1)',
                'rgba(0, 0, 255, 1)',
                'rgba(0, 0, 223, 1)',
                'rgba(0, 0, 191, 1)',
                'rgba(0, 0, 159, 1)',
                'rgba(0, 0, 127, 1)',
                'rgba(63, 0, 91, 1)',
                'rgba(127, 0, 63, 1)',
                'rgba(191, 0, 31, 1)',
                'rgba(255, 0, 0, 1)'
            ]
            heatmap.set('gradient', heatmap.get('gradient') ? null : gradient);
        }

        function changeRadius() {
            heatmap.set('radius', heatmap.get('radius') ? null : 20);
        }

        function changeOpacity() {
            heatmap.set('opacity', heatmap.get('opacity') ? null : 0.2);
        }

        // Heatmap data: 500 Points
        function getPoints() {
            return [
                new google.maps.LatLng(37.782551, -122.445368)
                ]
        }

        function reset_form(form_id) {

            $('#'+form_id)[0].reset();
            $('#'+form_id).find("select").val('').trigger('change');
        }

    </script>
    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC7_juj7Rm6SkmQhOVUJIWScX96NKL7rng&libraries=visualization&callback=initMap">
    </script>
@endsection