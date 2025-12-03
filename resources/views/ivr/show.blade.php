@extends('layouts.admin_template')

@section('top_form_buttons')
@endsection


@section('footer_scripts')
<!-- <link href="{{url('/')}}/css/jquery-ui.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" /> -->
<link href="{{url('/')}}/css/jquery-ui-chart.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" /> 
<link href="{{url('/')}}/css/chart-style.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" />
<link href="{{url('/')}}/css/jsplumbtoolkit-defaults.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" />
<link href="{{url('/')}}/css/loading.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css" />

<script src="{{url('/')}}/js/jquery-ui.min.js"></script>  
<script src="{{url('/')}}/js/jsplumb-2.7.9.js"></script>
<script src="{{url('/')}}/js/loading.js"></script>

<script type="text/javascript">
    currelement = 1;
</script>
<script src="{{url('/')}}/js/build_ivr.js?v=<?php echo time(); ?>"></script>
<script src="{{url('/')}}/js/bootbox.min.js"></script>

<style>
    .bootbox-body
    {
        font-size: 14px;
    }
</style>
@endsection


@section('content')
<div class="midContent">
<form method="post" class="form-inline" enctype="multipart/form-data">
        {{ csrf_field() }}
            <div class="form-group">
                    <select name="server_ip" id="server_ip">
                        <option value="10.109.5.231">10.109.5.231</option>
                    </select>
            </div>
<div  class="form-group">
                                    <span>
                                        <button onclick="syncDialplan();" type="button" class="btn btn-success"><i class="fa fa fa-life-saver"></i> Sync Dialplan</button>
                                    </span>
				    <span>
                                        <button onclick="dialplanReload();" type="button" class="btn btn-danger"><i class="fa fa-refresh"></i> Dialplan Reload</button>
                                    </span>

        </div>

<!--
                <select name="server_ip">
                    <option value="10.109.5.231">10.109.5.231</option>
                </select>
-->
</form>

    <div>
        <div id="start_div" method="get_start" class="ivr-icons-wrap-tb drag" >
            <div id="test" class="ivr-icon"><img src="{{url('/')}}/images/start-icon.png" class="abc" width="38" height="32" alt="" title="Start"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Start</div>
        </div>
        <div id="answer_div" method="get_answer" class="ivr-icons-wrap-tb drag" >
            <div id="test" class="ivr-icon"><img src="{{url('/')}}/images/answer-icon.png" class="abc" width="38" height="32" alt="" title="Answer"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Answer</div>
        </div>
        <div id="hangup_div" method="get_hangup" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/hangup-icon.png" width="38" height="32" alt="" title="Hang Up"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Hang Up</div>
        </div>
        <div  id="announce" method="get_announce" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/announce-icon.png" width="38" height="32" alt="" title="Annouce"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Announce</div>
        </div>
        <div id="userinput_div" method="user_input" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/user-input-icon.png" width="38" height="32" alt=""  title="User Input"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">User Input</div>
        </div>
        <div id="context_div" method="get_context" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/context-icon.png" width="38" height="32" alt=""  title="Context"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Context</div>
        </div>

        <?php
        if ((int) $sqlivr_row['parent_id'] == 0)
        {
            ?>
            <div id="get_local_context" method="get_local_context" class="ivr-icons-wrap-tb drag">
                <div class="ivr-icon"><img src="{{url('/')}}/images/jump-icon.png" width="38" height="32" alt="" title="Local Context"></div>
                <div class="ivr-icon-lable no-ivr-icon-lable">Local Context</div>
            </div>
            <?php
        }
        ?>

        <div id="watch_div" method="get_watch" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/watch-icon.png" width="38" height="32" alt=""  title="Watch"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Watch</div>
        </div>


        <div id="ifelse_div" method="get_ifelse" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/if-else-icon.png" width="38" height="32" alt="" title="If / Else"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">If / Else</div>
        </div>

        <div id="set_header_div" method="set_header" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/set-header-icon.png" width="38" height="32" alt="" title="Set Header"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Set Header</div>
        </div>

        <div id="set_var_div" method="set_var" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/set-varibale-icon.png" width="38" height="32" alt="" title="Set Variable"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Set Variable</div>
        </div>
        <div id="set_queue_div" method="set_queue" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/que-icon.png" width="38" height="32" alt="" title="Set Queue"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Queue</div>
        </div>
        <div id="hangup_agi_div" method="get_hangup_agi" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/hangup-icon.png" width="38" height="32" alt="" title="Hang Up Agi"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Hang Up Agi</div>
        </div>
        <div id="agi_div" method="get_agi" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/agi-icon.png" width="38" height="32" alt="" title="Agi"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Agi</div>
        </div>
        <div id="voicemail_div" method="get_voicemail" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/voice-mail-icon.png" width="38" height="32" alt="" title="Voicemail"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Voicemail</div>
        </div>
        <div id="saydigit_div" method="get_saydigit" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/say-digit-icon.png" width="38" height="32" alt="" title="SayDigit"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">SayDigit</div>
        </div>
        <div id="getdata_div" method="get_getdata" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/get-data-icon.png" width="38" height="32" alt="" title="GetData"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">GetData</div>
        </div>

        <div id="lang_div" method="set_lang" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/language-icon.png" width="38" height="32" alt="" title="Set Language"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Set Language</div>
        </div>
        <div id="getdial_div" method="get_dial" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon"><img src="{{url('/')}}/images/dial-icon.png" width="38" height="32" alt=""  title="Dial"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Dial</div>
        </div>

        <div id="group_div" method="make_group" class="ivr-icons-wrap-tb drag">
            <div class="ivr-icon">
                <img src="{{url('/')}}/images/dial-icon.png" width="38" height="32" alt=""  title="Group">
            </div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Group</div>
        </div>


        <div id="save_div" class="ivr-icons-wrap-tb" onClick="SaveChart();">
            <div class="ivr-icon"><img src="{{url('/')}}/images/save-icon.png" width="38" height="32" alt="" title="Save"></div>
            <div class="ivr-icon-lable no-ivr-icon-lable">Save</div>
        </div>

        <div class="divFix"></div>
    </div>



    <div style="padding:5px 6px; color:#fff; background:#000; width:150px; margin:0 auto; margin-top:15px; text-align:center;clear:both">
        <?php
        if ($sqlivr_row['parent_id'] > 0)
        {
            echo $sqlivr_row['ivr_name'];
        }
        else
        {
            ?>
            <a href="{{url('/')}}/ivr_files/<?php echo $ivr_filename; ?>" style="color:#fff;" target="_blank"><?php echo $ivr_filename; ?></a>
            <?php
        }
        ?>
    </div>


    <div id="frame" class="drag-box jtk-surface jtk-surface-nopan">

    </div>

    {{-- FOOOTER ---- --}} 



    <input type="hidden" name="ivr_id" id="ivr_id" value="{{$ivr->id}}" />

    <div id="set_lang_popup_div" style="display:none;">
        <div>Set Language</div>
        <div>

            <select id="set_lang" name="set_lang" style="width: 160px;">
                <option value="">Select Language</option>
                {!! $langOpts !!}
            </select>
        </div>
        <div>

        </div>
    </div>
    <div id="announce_info" style="display:none;">
        <div>Prompt File Path</div>
        <div>

            <select id="announce_info_path" name="announce_info_path" style="width: 480px;">
                <option value="">Select File</option>
                <?php echo $var_slect_option_file; ?>
            </select>
        </div>
        <div>Param</div>
        <div><input type="text" name="prompt_param" id="prompt_param" /></div>

        <div>

        </div>
    </div>
    <div id="watch_info" style="display:none;">
        <div>Param</div>
        <div><input type="text" name="watch_prompt_param" id="watch_prompt_param" /></div>

        <div>

        </div>
    </div>

    <div id="assign_varibale_div" style="display:none;">
        <div></div>
        <div>

            <table id="myTable" class="order-list">
                <thead>
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </thead>

                <tfoot>
                    <tr>
                        <td colspan="5" style="text-align: left;">
                            <input type="button" id="addrow" value="Add Row" onClick="addMore('', '');" />
                        </td>
                    </tr>

                </tfoot>
            </table>
        </div>
        <div>

        </div>
    </div>

    <div id="assign_label_div" style="display:none;">
        <div></div>
        <div>
            <table>
                <tr>
                    <td>Label</td>
                    <td><input type="text" name="assign_label" id="assign_label"></td>
                </tr>
            </table>


        </div>
        <div>

        </div>
    </div>

    <div id="ifelse_popup_div" style="display:none;">
        <div></div>
        <div>
            <table>
                <tr class="assign_label_tr">
                    <td>Variable Name</td>
                    <td>Operator</td>
                    <td>Value</td>
                </tr>
                <tr class="assign_label_tr">
                    <td><input type="text" name="ifelse_assign_label" id="ifelse_assign_label"></td>
                    <td><select id="assign_label_operator">
                            <?php
                            $ifelse_operator_arr = array('=', '>', '>=', '<', '<=', '!=');
                            foreach ($ifelse_operator_arr as $oper)
                            {
                                echo "<option value='{$oper}'>{$oper}</option>";
                            }
                            ?>
                        </select></td>
                    <td><input type="text" name="assign_label_value" id="assign_label_value"></td>
                </tr>
                <tr>
                    <td colspan='3'>
                        <label><input type="checkbox" id="assign_label_else_checkbox" onclick="if (this.checked)
                                {
                                    $('.assign_label_tr').hide();
                                }
                                else
                                {
                                    $('.assign_label_tr').show();
                                }"> Else </label></td>
                </tr>
            </table>


        </div>
        <div>

        </div>
    </div>
    <div id="getdial_popup" style="display:none;">
        <div>Dial String</div>
        <div><input type="text" name="dial_dial_string" id="dial_dial_string" /></div>
        <div>
        </div>
    </div>

    <div id="user_input_div" style="display:none;">
        <div>Prompt File Path (optional)</div>
        <div>
            <select name="prompt_path" id="prompt_path_user_input" style="width: 465px">
                <option value=''>Select File </option>
                <?php echo $var_slect_option_file; ?>
            </select>
        </div>
        <br />
        <div>Wrong Entry</div>
        <div>
            <select name="wrong_entry_file" id="wrong_entry_file" style="width: 465px">
                <option value=''>Select File </option>
                <?php echo $var_slect_option_file; ?>
            </select>
        </div>
        <br>
        <div>Min no of digits expected</div>
        <div><input type="text" name="min_digits" id="min_digits" /></div>
        <br>
        <div>Max no of digits expected</div>
        <div><input type="text" name="max_digits" id="max_digits" /></div>
        <br>
        <div>Expected Digits</div>
        <div><input type="text" name="expected_digits" id="expected_digits" /></div>
        <br>
        <div>Retries</div>
        <div><input type="text" name="retries" id="retries" /></div>
        <br>
        <div>Retry timeout (in seconds)</div>
        <div><input type="text" name="retry_timeout" id="retry_timeout" /></div>
        <br>
        <div>Input Var</div>
        <div>
            <select name="input_var" id="input_var" style="width: 465px">
                <?php echo $var_slect_option; ?>
            </select>
        </div>



    </div>

    <div id="getdata_div_form" style="display:none;">
        <div>Prompt File Path (optional)</div>
        <div>
            <select name="getdata_prompt_path" id="getdata_prompt_path" style="width: 465px">
                <option value="">Select File</option>
                <?php echo $var_slect_option_file; ?>
            </select>
        </div>
        <br />

        <div>Wrong Entry</div>
        <div>
            <select name="getdata_wrong_entry_file" id="getdata_wrong_entry_file" style="width: 465px">
                <option value=''>Select File </option>
                <?php echo $var_slect_option_file; ?>
            </select>
        </div>
        <br>
        <div>Min no of digits expected</div>
        <div><input type="text" name="getdata_min_digits" id="getdata_min_digits" /></div>
        <br>
        <div>Max no of digits expected</div>
        <div><input type="text" name="getdata_max_digits" id="getdata_max_digits" /></div>
        <br>
        <div>Expected Digits</div>
        <div><input type="text" name="getdata_expected_digits" id="getdata_expected_digits" /></div>
        <br>
        <div>Retries</div>
        <div><input type="text" name="getdata_retries" id="getdata_retries" /></div>
        <br>
        <div>Retry timeout (in seconds)</div>
        <div><input type="text" name="getdata_retry_timeout" id="getdata_retry_timeout" /></div>
        <br>
        <div>Input Var</div>
        <div>
            <select name="getdata_input_var" id="getdata_input_var" style="width: 465px">
                <?php echo $var_slect_option; ?>
            </select>
        </div>



    </div>

    <div id="context_info" style="display:none;">
        <div>
            Context
        </div>
        <div>

            <select id="context_path" name="context_path" style="width: 480px;">
                <option value="">Select File</option>
                {!! $ivrNamesOpts !!}
            </select>
        </div>
        <div>

        </div>
        
        <div>Exten</div>
        <div>
            <input type="text" name="context_exten" id="context_exten"> &nbsp; default value is <strong>s</strong>
        </div>
     
        <div>Priority</div>
        <div>
            <input type="text" name="context_priority" id="context_priority"> &nbsp; default value is <strong>1</strong>
        </div>

    </div>

    <div id="set_header_popup_div" style="display:none;">
        <div></div>
        <div>
            <table>
                <tr>
                    <td>Header Var</td>
                    <td><input type="text" name="set_header_var" id="set_header_var"></td>
                    <td>Header Var Value</td>
                    <td><input type="text" name="set_header_var_val" id="set_header_var_val"></td>
                </tr>
            </table>


        </div>
        <div>

        </div>
    </div>

    <div id="set_agi_popup_div" style="display:none;" >
        <div></div>
        <div>
            <table>
                <tr>
                    <td>Agis</td>
                    <td>

                        <select name="agi_files" id="agi_files" onChange="getAgiParam(this.value);">

                            <option value="">Select</option>
                            {!! $agiFilesOpts !!}
                        </select>
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </table>
            <div id="agi_param_div">
            </div>


        </div>
        <div>

        </div>
    </div>
    <div id="set_voicemail_popup_div" style="display:none;" >
        <div></div>
        <div>
            <table>
                <tr>
                    <td>Path</td>
                    <td>

                        <select name="voicemail_path" id="voicemail_path">
                            <?php echo $var_slect_option; ?>
                        </select>
                    </td>

                </tr>
                <tr>
                    <td>Field</td>
                    <td>
                        <select name="voicemail_field" id="voicemail_field">
                            <?php echo $var_slect_option; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>File</td>
                    <td>
                        <select name="voicemail_files" id="voicemail_files">
                            <option value="">Select File</option>
                            <?php echo $var_slect_option_file; ?>
                        </select>
                    </td>
                </tr>
            </table>


        </div>
        <div>

        </div>
    </div>
    <div id="saydigits_popup_div" style="display:none;" >
        <div></div>
        <div>
            <table>
                <tr>
                    <td>Language</td>
                    <td>
                        <select name="saydigits_lang" id="saydigits_lang">
                            <?php echo $var_slect_option; ?>
                        </select>
                    </td>

                </tr>
                <tr>
                    <td>Digit</td>
                    <td>
                        <select name="saydigits_digit" id="saydigits_digit">
                            <?php echo $var_slect_option; ?>
                        </select>
                    </td>
                </tr>

            </table>


        </div>
        <div>

        </div>
    </div>

    <div id="get_local_context_div" style="display:none;" >
        <div></div>
        <div>
            <table>
                <tr>
                    <td style="width:20%">Local Context</td>
                    <td>
                        <select name="local_context_name" id="local_context_name" style="width: 80%">
                            <option value="">Select</option>
                            <?php
                            foreach ($child_context as $child_context_name)
                            {
                                ?>
                                <option value="<?php echo $child_context_name; ?>"><?php echo $child_context_name; ?></option>
                            <?php }
                            ?>
                        </select>
                    </td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </table>
        </div>
        <div>

        </div>
    </div>

    <script type="text/javascript">
        var selctionboxvalue = '<?php echo $var_slect_option; ?>';
        var baseURL = "{{url('/')}}";
        var csrfToken = '{{ csrf_token() }}';

    </script>


    <style>
        .jtk-endpoint svg
        {
            z-index: 1 !important;
        }

    </style>


    







    {{-- END FOOOTER ---- --}} 



</div>
<script>
function setUpAjax()
        {
                $.ajaxSetup({
                        headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                });
        }
function syncDialplan(){
        setUpAjax();
	var server_ip = $("#server_ip").val();
        params  = "server_ip=" +server_ip;
        $.ajax({
		type:           "POST",
		url:            '{{ url('/') }}/ivrs/sync_flow/{{$ivr->id}}',
		data:           params,

		success: function (resp) {
			alert(resp);
		}
	});
}

function dialplanReload(){
        setUpAjax();
	var server_ip = $("#server_ip").val();
        params  = "server_ip=" +server_ip;
        $.ajax({
                type:           "POST",
                url:            '{{ url('/') }}/ivrs/dialplan_reload/{{$ivr->id}}',
                data:           params,

                success: function (resp) {
                        alert(resp);
                }
        });
}


</script>



{{--http://localhost:8091/admin_lhr_cloud_v3/public1/    --}}

<?php
$URL = url('/') . '/ivr_builder/build_ivr.php?ivr_id=' . $ivr -> id;
?>


<!-- <iframe src="{{ $URL }}" frameborder="0" height="880" width="100%"></iframe>
-->
@endsection
