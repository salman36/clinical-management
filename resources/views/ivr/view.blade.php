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
<script src="{{url('/')}}/js/build_ivr_readonly.js?v=<?php echo time(); ?>"></script>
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

  <div id="frame" class="drag-box jtk-surface jtk-surface-nopan">

    </div>

    {{-- FOOOTER ---- --}} 



    <input type="hidden" name="ivr_id" id="ivr_id" value="{{$ivr->id}}" />

    <div id="set_lang_popup_div" style="display:none;">
    </div>


    <div id="announce_info" style="display:none;">
        <div style="padding: 8px 0px" id="announce_info_file_name">
        </div>
        <div style="padding: 8px 0px">
            Language : <select id="announce_path_lang_dropdown">
            </select>
        </div>


        <div style="padding: 8px 0px">
            <audio id="anc_audio_player" controls style="width: 100%">
                <source id='announce_info_listener' src="" type="audio/mpeg">
            </audio>
        </div>
        <div id="anc_transc" style="padding-top: 10px">
        </div>
        <input type="hidden" id="announce_path"  style="width: 95%">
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

        <div style="padding: 4px 0px" id="user_input_prompt_file_name">
        </div>

        <div style="padding: 4px 0px">
            Language : <select id="user_input_prompt_lang_dropdown">
            </select>
        </div>
        <div style="padding: 4px 0px">Prompt File IVR</div>
        <div>

            <audio id="input_prompt_audio_player" controls style="width: 100%">
                <source id='input_prompt_listener' src="" type="audio/mpeg">
            </audio>

            <input type="hidden" id="prompt_path_user_input"  style="width: 95%">

        </div>



        <div id="input_prompt_trans" style="padding-top: 10px">

        </div>
        <br />
        <div style="padding: 4px 0px" id="wrong_entry_file_file_name">
        </div>

        <div style="padding: 4px 0px">
            Language : <select id="wrong_entry_file_lang_dropdown">
            </select>
        </div>
        <div style="padding: 4px 0px">Wrong Entry IVR</div>
        <input type="hidden" id="wrong_entry_file" style="width: 95%">
        <div>
            <audio id="input_wrong_audio_player" controls style="width: 100%">
                <source id='input_wrong_listener' src="" type="audio/mpeg">
            </audio>
        </div>

        <br />
        <div id="input_prompt_wrong_trans" style="padding-top: 10px">

        </div>
    </div>

    <div id="getdata_div_form" style="display:none;">
    </div>

    <div id="context_info" style="display:none;">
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
    </div>

    <script type="text/javascript">
        var selctionboxvalue = '<?php echo $var_slect_option; ?>';
        var baseURL = "{{url('/')}}";
        var csrfToken = '{{ csrf_token() }}';

        var ivr_language_files_obj = <?php echo  $ivr_language_files ; ?>;


    </script>


    <style>
        .jtk-endpoint svg
        {
            z-index: 1 !important;
        }

    </style>

    {{-- END FOOOTER ---- --}}

</div>

@endsection
