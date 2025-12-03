@extends('layouts.simple2')
<style>

.content{
width: 800px !important;
height: 500px !important;
}
</style>

@section('content')
    <form id="feedbackform" name="feedbackform">
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <label  > Dispatch Time  {{ date("Y-m-d H:i:s",$resource_dispatch_time)}}</label>
            </div>
        </div>
        <br>
            <div class="form-group">
                <label for="arrival_time" class="col-md-3 control-label">Arrival Time</label>
                <div class='input-group col-md-8 date' id='datetimepicker1'>
                    <input id="arrival_time" type="text" class="form-control" <?php echo (isset($arrivaltime) && $arrivaltime!=""? "disabled=disabled":"name='arrival_time'")?> value="<?=(isset($arrivaltime) && $arrivaltime!="" ?  date("Y-m-d H:i",$arrivaltime) : date("Y-m-d H:i") ) ?>" required/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>
            </div>
        </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="arrival_time" class="col-md-3 control-label">Feedback</label>
                <div class="col-md-9 input-group">
                    <textarea class="form-control" name="feedback" id="feedback"></textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-3"></div>
            <div class="col-md-9 input-group">
                <button type="button" id="openFeedbackForm" class="btn btn-success pull-left"><i class="fa fa-save"></i> Save</button>
            </div>
        </div>
    </div>
    </form>
@endsection



@section('footer_scripts')
    <script type="text/javascript">
        $(document).ready(function () {
//            $("#police_station_id").chosen();
//            $("#police_circle").chosen();
//             $('.date').datetimepicker({format: 'YYYY-MM-DD HH:mm'});
            $('#datetimepicker1').datetimepicker({
                format: 'YYYY-MM-DD HH:mm',
                allowInputToggle: true,
            });

            $('a.lightbox').colorbox({
                onClosed:function(){ location.reload(true);}
            });

        });

     $("#openFeedbackForm").click(function(e){
            e.preventDefault();
            var validationResult = feedback_form_validation();
            var data = $("#feedbackform").serialize();
            if (validationResult ==0) {
                var confirmValue = confirm("Are you sure to save feedback");
                if(confirmValue)
                {
                    $('#openFeedbackForm').attr("disabled", "disabled");
                    $.ajax({
                        url: '{{url('lead_report/save_feedback_form')}}',
                        type: 'get',
                        data: data+"&lead_id={{$lead_id}}&dispatch_id={{$dispatch_id}}",
                        success: function (result) {
                            if (result == 1){
                                var message = '';
                                var error_detail = '';
                                var error_message = "";
                                error_message = "Arrival Time should be greater than Dispatched Time.";
                                message += error_message + " \n";
                                error_detail += "<li>" + error_message + "</li>";
                                var div = $('#arrival_time').parents('.form-group');
                                div.addClass("has-error");

                                if (message != "") {
                                    alert(message);
                                    $('#errors_panel').show();
                                    $('#errors').html(error_detail);
                                }
                                return false;
                            }
                            // $('#saveFeedback').removeAttr("disabled");
                            alert(result);
                            location.reload();

                        }
                    });
                }

            }
            else
            {

            }
        });
        function feedback_form_validation()
        {
            $('#errors_panel').hide();
            $('#errors').html("");

            $(".form-group").each(function (i, e) {
                var hasError = $(this).hasClass("has-error");
                if (hasError) {
                    $(this).removeClass("has-error");
                }
            });

            var VALID = 0;
            var message = '';
            var error_detail = '';
            var error_message = "";
            var feedback = $("#feedback").val();
            if (feedback == "") {
                error_message = "Please enter Feedback";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#feedback').parents('.form-group');
                div.addClass("has-error");

            }
            var arrival_time = $("#arrival_time").val();
            if (arrival_time == "") {
                error_message = "Please select Arrival Time";
                message += error_message + " \n";
                error_detail += "<li>" + error_message + "</li>";
                VALID = 1;
                var div = $('#arrival_time').parents('.form-group');
                div.addClass("has-error");

            }
            {{--else if (arrival_time != ""){--}}
                {{--arrival_time = Date.parse(arrival_time);--}}
                {{--arrival_time = arrival_time/1000 ;--}}

                {{--if (arrival_time < '{{$resource_dispatch_time_limit}}' ){--}}
                    {{--error_message = "Arrival Time should be greater than Dispatched Time.";--}}
                    {{--message += error_message + " \n";--}}
                    {{--error_detail += "<li>" + error_message + "</li>";--}}
                    {{--VALID = 1;--}}
                    {{--var div = $('#arrival_time').parents('.form-group');--}}
                    {{--div.addClass("has-error");--}}
                {{--}--}}
            {{--}--}}




            if (message != "") {
                alert(message);
                $('#errors_panel').show();
                $('#errors').html(error_detail);
            }
            return VALID;
        }
    </script>

@endsection