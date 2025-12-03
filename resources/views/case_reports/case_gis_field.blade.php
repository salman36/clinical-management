@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
<style>
    /* Always set the map height explicitly to define the size of the div
     * element that contains the map. */
    #map {
        height: 100%;
    }
    /* Optional: Makes the sample page fill the window. */
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }
    #floating-panel {
        position: absolute;
        top: 10px;
        left: 25%;
        z-index: 5;
        background-color: #fff;
        padding: 5px;
        border: 1px solid #999;
        text-align: center;
        font-family: 'Roboto','sans-serif';
        line-height: 30px;
        padding-left: 10px;
    }
    #floating-panel {
        position: absolute;
        top: 5px;
        left: 50%;
        margin-left: -180px;
        width: 350px;
        z-index: 5;
        background-color: #fff;
        padding: 5px;
        border: 1px solid #999;
    }
    #latlng {
        width: 225px;
    }
</style>
@endsection
@section('content')
<div class="row">
  <div class="col-md-12 col-lg-12 col-sm-12">
    <div class="table-responsive">
      <table class="table table-striped">
        <tbody>
          <tr>
            <th>Case Number</th>
            <td>{{$case_fields->case_number}}</td>
              <th>Field Time</th>
              <td>{{date("Y-m-d H:i:s",$case_fields->time_id_device)}}</td>
            <th>Resource Contact</th>
            <td>{{ucfirst($case_fields->resource_phone_number)}}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div id="map" style="width:100%;height:450px;"></div>
  </div>
</div>
<hr>
@endsection
@section('footer_scripts')

    <script>
        var sLatLng = {lat: {{ $case_fields->lat }}, lng: {{ $case_fields->long }}};
        function initMap() {

            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 10,
                center: sLatLng
            });
            var geocoder = new google.maps.Geocoder;
            var infowindow = new google.maps.InfoWindow;

//            document.getElementById('submit').addEventListener('click', function() {
            geocodeLatLng(geocoder, map, infowindow);
            //});
        }

        function geocodeLatLng(geocoder, map, infowindow) {
            var input = "{{$case_fields->lat}}},{{$case_fields->long}}}";
            var latlngStr = input.split(',', 2);
            var latlng = {lat: parseFloat(latlngStr[0]), lng: parseFloat(latlngStr[1])};
            geocoder.geocode({'location': latlng}, function(results, status) {
                var marker = new google.maps.Marker({
                    position: latlng,
                    map: map
                });
                if (status === 'OK') {
                    if (results[0]) {
                        map.setZoom(15);
//                        var marker = new google.maps.Marker({
//                            position: latlng,
//                            map: map
//                        });
                        infowindow.setContent(results[0].formatted_address);
                        infowindow.open(map, marker);
                    } else {
                        window.alert('No results found');
                    }
                } else {
                    window.alert('Geocoder failed due to: ' + status);
                }
            });
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.6/dist/jquery.fancybox.min.css" />
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.6/dist/jquery.fancybox.min.js"></script>

    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAAA5IeA9wpoqfoUqn6H-16Z8Q85yfRyLA&callback=initMap">
    </script>



@endsection