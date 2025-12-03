@extends('layouts.simple2')
@section('header_scripts')
<link rel="stylesheet" type="text/css" href="{{ asset('multiselect-two-sides/css/style.css') }}"/>
<style type="text/css" media="screen">
.message-hiring-manager {
  border-radius: 10px;
  background: rgb(242, 242, 242);
  padding: 20px;
  /*max-width: 600px;*/
  margin-bottom: 10px;
}
.messaging {
  max-width: 600px;
  margin-top: 20px;
}
.message-text {
  margin-left: 10px;
}
.message-photo {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
  object-position: center center;
  display: inline-block;
}

.message-name {
  /*margin-left: 10px;*/
  line-height: 1.42857143;
  vertical-align: top;
  color: #333;
  display: inline-block;
}
.ms-container{
  display: table !important;
  margin: 0 auto;
}
.heading-style{
  background-color: #e1e1e1;
  padding: 5px 5px;
  text-align: center;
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
            <td>{{$lead->case_number}}</td>
            <th>Reporting Time</th>
            <td>{{date("Y-m-d H:i:s",$lead->time_id)}}</td>
            <th>Case Status</th>
            <td>{{ucfirst($lead->case_status)}}</td>
            <th>Dispatcher Name</th>
            <td>{{ucfirst($lead->dispatch_by)}}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div id="map" style="width:100%;height:400px;"></div>
  </div>
</div>
<hr>
<div class="row">
  <div class="col-md-12 col-lg-12 col-sm-12">
    <p class="text-center" style="font-size: 24px;"><b>Case Notes</b></p>
    @if(count($case_details) > 0)
    @php  $x=0; @endphp
    @foreach($case_details as $case_detail )
    <div class="message-hiring-manager center-block">openPopPup
      <div class="row">
        <div class="col-xs-10 col-md-11 pull-left">
          <label class="message-name text-right">{{ $case_detail->resource->resource_name }} | {{ date('Y-m-d H:i:s',$case_detail->time_id) }} | <span onclick="openPopPup('Case Field GIS', '{{ url("case_report/field") }}/{{$case_detail->id}}' , '950', '600');"><i class="fa fa-map-marker"></i></span></label>
        </div>
        <div class="col-md-1 col-sm-1 col-xs-2 text-right message-date pull-right">
          <div class="img-wrapper">
            @if($case_detail['file_name'] != '')
              <a class="fancybox" rel="gallery1" href="{{ asset('storage/app/case_files/images/'.$case_detail['file_name']) }}" title="{{$case_detail->resource->resource_name  }}">
              <img src="{{ asset('storage/app/case_files/images/'.$case_detail['file_name']) }}" class="img-responsive img-thumbnail " alt="{{$case_detail->resource->resource_name  }}" />
            </a>
           @endif
          </div>
        </div>
      </div>
      <div class="row message-text">
       <p>{{ $case_detail->notes }}</p>
     </div>
   </div>
   @php  $x++; @endphp
   @endforeach
   @else
     <div class="message-hiring-manager center-block">
      <div class="row message-text">
            <p class="text-center">Case Notes Not Found </p>
     </div>
   </div>
   @endif
 </div>
</div>
@endsection
@section('footer_scripts')
<script>
  function myMap() {
   var sLatLng = {lat: {{ $lead->lat }}, lng: {{ $lead->long }}};
   var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: sLatLng
  });
   var smarker = new google.maps.Marker({
    position: sLatLng,
    map: map,
    title: '{{ 'Address :'.$lead->address }}',
  });
   var sinfowindow = new google.maps.InfoWindow({
    content: '{{ 'Address :'.$lead->address }}'
  });
   smarker.addListener('click', function() {
    sinfowindow.open(map, smarker);
  });
 }
</script>
<script type="text/javascript">
 $(document).ready(function() {
  $(".fancybox").fancybox({
    openEffect  : 'none',
    closeEffect : 'none'
  });
});
function openPopPup(title, url, w, h){
 // Fixes dual-screen position Most browsers Firefox
 var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : window.screenX;
 var dualScreenTop = window.screenTop != undefined ? window.screenTop : window.screenY;

 var width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
 var height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;
 var systemZoom = width / window.screen.availWidth;
 var left = (width - w) / 2 / systemZoom + dualScreenLeft;
 var top = (height - h) / 2 / systemZoom + dualScreenTop;
 var newWindow = window.open(url, title, 'toolbar=no,scrollbars=yes, resizable=yes,, width=' + w / systemZoom + ', height=' + h / systemZoom + ', top=' + top + ', left=' + left);

 // Puts focus on the newWindow
 if (window.focus) newWindow.focus();
}
</script>

{{-- <script src="//code.jquery.com/jquery-3.3.1.min.js"></script> --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.6/dist/jquery.fancybox.min.css" />
<script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.6/dist/jquery.fancybox.min.js"></script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAAA5IeA9wpoqfoUqn6H-16Z8Q85yfRyLA&callback=myMap"></script>
@endsection