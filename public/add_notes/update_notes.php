<?php
$message = "";
    $campaign = htmlentities($_REQUEST['campaign']);
    $lead_id = urldecode($_REQUEST['id']);
    $parent_lead_id = urldecode($_REQUEST['parent_lead_id']);
    $agent = urldecode($_REQUEST['agent']);
    $agent_name = urldecode($_REQUEST['agent_name']);
?>
<div class="container content-wrapper">
    <div id="message"><?php echo $message; ?></div>
    <div class="panel panel-default">
        <div class="panel-heading"><span class="heading">Add Case Information</span>
        </div>
        <div class="panel-body">
            <form id="add_notes_form" class="form" action="update_notes.php" method="post">
                <input type="hidden" id="lead_id" name="lead_id" value="<?php echo $lead_id; ?>">
                <input type="hidden" id="parent_lead_id" name="parent_lead_id" value="<?php echo $parent_lead_id; ?>">

                <div class="row">
                     <div class="form-group col-md-12">
                        <label for="name">Case Additional Information</label>
                         <textarea id="case_notes" name="case_notes" class="form-control"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button id="add_notes" type="button" class="btn btn-success"><i
                                    class="fa fa-save"></i> Add Information
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!--<script type="text/javascript"  src="../jassets/jquery/dist/jquery.min.js" >-->
</script>
<script type="text/javascript">
    $( document ).ready(function(){

        $('#add_notes').click( function () {

            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            if (validation() != 1) {
    console.log("add/notes");
                $.ajax({
                    url: "add/notes",
                    type: "post",
                    data: {
                        CSRF_TOKEN: CSRF_TOKEN,
                        // ACTION: "save_data",
                        case_notes: $('#case_notes').val(),
                        lead_id: '<?php echo $lead_id; ?>',
                        skill: '<?php echo $campaign; ?>',
                        parent_lead_id: '<?php echo $parent_lead_id; ?>',
                        agent: '<?php echo $agent; ?>',
                        agent_name: '<?php echo $agent_name; ?>'
                     },
                    success: function (result) {
                        alert(result);
                        $.colorbox.close();
                    }
                });
            }
        });
    });

    function validation() {
        var error_message = '';
        var message = '';
        var error_detail = '';
        var VALID = 0;
        var letters = /^[A-Za-z &!@#$%^*-+|?.,;:(){}]+$/;

        if ($('#case_notes').val() == "") {
            error_message = "Please enter Case Note";
            message += error_message + " \n";
            error_detail += "<li class='list-group-item'>" + error_message + "</li>";
            VALID = 1;
            var div = $('#case_notes').parents('.form-group');
            div.addClass("has-error");
            $("#case_notes").html(error_message);
        } else {
            var div = $('#case_notes').parents('.form-group');
            div.removeClass("has-error");
        }

        if (VALID == 1) {
            alert(message);
        }
        return VALID;

    }
</script>
