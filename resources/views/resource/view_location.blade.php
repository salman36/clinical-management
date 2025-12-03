
@extends('layouts.admin_popup')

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
		.sidebar-mini.sidebar-collapse .content-wrapper, .sidebar-mini.sidebar-collapse .right-side, .sidebar-mini.sidebar-collapse .main-footer{
			margin-left: 0px !important;
		}
		/*
		.box.box-primary{
			border-top:0px;
		}
		*/

    </style>
    <form class="form-horizontal" method="post" id="reportForm" action="">

        <div id="div_report_filter" >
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
            <button type="submit"   class="btn btn-success pull-right" onsubmit="get_report"><i class="fa fa-save"></i> Submit</button>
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

        $(function () {
            $('#datetimepicker1').datetimepicker({format: 'YYYY-MM-DD HH:mm' });
            $('#datetimepicker2').datetimepicker({format: 'YYYY-MM-DD HH:mm'});

            $('#datetimepicker1 ,#datetimepicker2').datetimepicker().on('dp.change', function(e){
                $(this).data('DateTimePicker').hide();
            });

        });
        $('#reportForm').on('submit', function(e) {
//            table.draw();
			// Adds a marker at the center of the map.
			//deleteMarkers()
            $.ajax({
                url:"{!! route('resource.get_location') !!}",
                dataType: 'json',
                type: 'GET',
                data :  $("#reportForm").serializeArray(),
                success: function(result){
                    if(result!='' && result.length > 0){
                        $.each(result, function(i, item) {
							//console.log(item);
							// Adds a marker at the center of the map.
							if(item.lat && mapMarkersLatLng[item.id]){
								if(item.lat != mapMarkersLatLng[item.id].lat || item.long != mapMarkersLatLng[item.id].lng){
									deleteMarker(item);
									addMarker(item);
								}
							}
							else{
								addMarker(item);
							}
                            if(item.location_time)
                                mapMarkersTime[item.id] 	= item.location_time;
                        });
                    }
					else{
						deleteMarkers();
					}
                    //map.set('data',mapLatLong);
                },
                error:function(error){

                }
            });

            e.preventDefault();
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formSubmit = setTimeout(function formSubmit() {
            //alert('tick');
            $('#reportForm').submit();
            formSubmit = setTimeout(formSubmit, 60000); // (*)
        }, 60000);

        let updateMap = setTimeout(function updateMap() {
            for(var time in mapMarkersTime ){
                if(mapMarkersTime[time] && Math.floor(Date.now()/1000)-mapMarkersTime[time] > 180){
                    mapMarkersInfo[time].setIcon('{{'images/red-dot.png'}}');
                }
                else{
                    mapMarkersInfo[time].setIcon('{{'images/green-dot.png'}}');
                }
            }

            updateMap = setTimeout(updateMap, 10000); // (*)
        }, 10000);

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
        function getDateByTime(time) {
            var dateTime = '';
            if(time && time>0){
                var now     = new Date(time*1000);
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
                dateTime = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;
            }

            return dateTime;
        }

        $('.buttons-excel, .buttons-csv,.buttons-pdf, .buttons-colvis').each(function() {
            $(this).removeClass('btn-default').addClass('btn btn-primary');
        });

        $(document).ready(function () {
            $("#map").css("position","fixed !important");

            $('#district_id').change(function() {
                $.ajax({
                    url:"{!! route('resource.get_circles') !!}",
                    dataType: 'html',
                    type: 'GET',
                    data :  {district_id: $('#district_id').val()},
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
                    url:"{!! route('resource.get_stations') !!}",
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

		var map, mapMarkersLatLng = [], mapMarkersInfo = [], mapMarkersTime = [], mapIcon;
		function myMap(val) {
			//var sLatLng = {lat: {{ $resource->lat }}, lng: {{ $resource->long }}};
			var sLatLng = {lat: 31.1704063, lng: 72.7097161};
			mapIcon = { // car icon
				path: google.maps.SymbolPath.CIRCLE,
				scale: 10,
				//fillColor: "#427af4", //<-- Car Color, you can change it 
				fillOpacity: 1,
				strokeWeight: 1,
				//anchor: new google.maps.Point(0, 5),
				//rotation: data.val().angle //<-- Car angle
			};
			map = new google.maps.Map(document.getElementById('map'), {
				zoom: 7,
				center: sLatLng
			});
			/*
			var marker = new google.maps.Marker({
				position: sLatLng,
				map: map,
				//title: 'ABC',
				title: '{{ $resource->address }}',
				icon:icon
			});
			var sinfowindow = new google.maps.InfoWindow({
				content: 'ABC'
			});
			/*
			marker.addListener('click', function() {
				sinfowindow.open(map, marker);
			});*/
		}
		
		// Adds a marker to the map and push to the array.
		function addMarker(item) {
            var iconPath = '{{'images/green-dot.png'}}';
            if(item.location_time && Math.floor(Date.now()/1000)-item.location_time > 180){
                iconPath = '{{'images/red-dot.png'}}';
            }
			var sLatLng = {lat: parseFloat(item.lat), lng: parseFloat(item.long)};
			var marker = new google.maps.Marker({
				id: item.id,
				position: sLatLng,
				map: map,
				//title: 'ABC',
				title: item.resource_name+' ['+getDateByTime(item.location_time)+']' ,
                icon: {
                    url: iconPath
                }
			});
			//console.log(marker);
            if(!mapMarkersInfo[item.id])
			    mapMarkersInfo[item.id]		= marker;
            if(!mapMarkersLatLng[item.id])
			    mapMarkersLatLng[item.id] 	= sLatLng;

		}

		// Sets the map on specific marker in the array.
		function setMapOnSpecific(map, marker) {
			if(marker){
				marker.setMap(map);
			}
		}
		// Sets the map on all markers in the array.
		function setMapOnAll(map) {
			if(mapMarkersInfo){
				for (var key in mapMarkersInfo) {
					mapMarkersInfo[key].setMap(map);
				}
			}
		}

		// Removes the markers from the map, but keeps them in the array.
		function clearMarker(item) {
			setMapOnSpecific(null, item);
		}
		// Removes the markers from the map, but keeps them in the array.
		function clearMarkers() {
			setMapOnAll(null);
		}

		// Shows any markers currently in the array.
		function showMarkers() {
			setMapOnAll(map);
		}

		// Deletes all markers in the array by removing references to them.
		function deleteMarker(item) {
			clearMarker(mapMarkersInfo[item.id]);
			delete mapMarkersInfo[item.id];
			delete mapMarkersLatLng[item.id];
		}
		// Deletes all markers in the array by removing references to them.
		function deleteMarkers() {
			clearMarkers();
			mapMarkersInfo = [];
			mapMarkersLatLng = [];
		}
        function reset_form(form_id) {

            $('#'+form_id)[0].reset();
            $('#'+form_id).find("select").val('').trigger('change');
        }
    </script>
    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC7_juj7Rm6SkmQhOVUJIWScX96NKL7rng&callback=myMap">
    </script>
@endsection