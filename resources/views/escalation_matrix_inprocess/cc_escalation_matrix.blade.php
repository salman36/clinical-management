<div class="tab-content">
    <?php
    $i = 0;
    foreach($forms as $key=>$val)
    {
        $activeClass = "";
        if ($i == 0) {
            $activeClass = "active";
        }
        $i++;
        ?>
        <div role="tabpanel" class="tab-pane <?php echo $activeClass;?>" id="<?php echo $key;?>">
            <?php
            foreach($val as $k=>$v)
            {
                $form_id = strtolower($key . "_" . $k);

        // $form_id= strtolower($type);
                if(isset($data[$form_id]) && count($data[$form_id]) > 0)
                {
                    ?>
                    <form class="form-repeat form- inline" id="<?php echo $form_id;?>" method="post">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                        <input type="hidden" name="type_id" value="{{$ticket_types->id}}">

                        <div class="row">
                            <div class="col-md-12 font-es-top">
                                <legend><?php echo $v;?>
                                    <?php if($k != "init")
                                    {
                                        ?>
                                        {{--                        <input type="number" class="tab-hours" min="1" max="999"--}}
                                        {{--                               value=" echo($data[$form_id][0]['hours'] != '' ? $data[$form_id][0]['hours'] : "1"); ?>"--}}
                                        {{--                               name="hours" aria-label="Hours"/>--}}
                                        {{--                        <span class="tab-hours">Hrs</span>--}}
                                        <?php
                                    }
                                    ?>
                                </legend>
                            </div>
                        </div>
                        <div class="diff-form">
                            <div data-repeater-list="<?php echo $form_id;?>">
                                <?php
                                foreach($data[$form_id] as $row)

                                {
                        //dd( $row);
                                    $savedToValue = explode(",", $row->user_ids);
                                    $savedCampusValue = explode(",", $row->campus_ids);
                                    $savedRegionValue = explode(",", $row->region_ids);

                                    ?>
                                    <div data-repeater-item>
                                        <div class="row">
                                            <div class="col-md-12 sub-form-group font-es-top">

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="region" class="font_cases_datatable">Region</label>
                                                        <?php

                                                        $campus = 'campus_id_' . $row->id;
                                                        
                                                        ?>
                                                        <select id="region" name="region" multiple="multiple" class="form-control  multiselect-bs3 "
                                                        onchange="ajaxgetCampus(this ,'{{$campus}}' );return false;">';
                                                        @foreach ($regions as $region) {
                                                        <?php
                                                            $to_selected = "";
                                                            if (in_array($region->id, $savedRegionValue)) {
                                                                $to_selected = "selected=selected";
                                                            }
                                                        ?>
                                                        <option value="{{$region->id}}" {{$to_selected }}>{{$region->name}}</option>
                                                        
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group campus_append_label">
                                                    <label for="campus" class="font_cases_datatable">Campus Name</label>
                                                    <?php
                                                    $CampusSelect = '<select id="campus_id_' . $row->id . '" name="campus" class="form-control  multiselect-bs3 campus_append" multiple="multiple">';
                                                    $CampusSelect .= getCampusSelected($row->region_ids, $row->campus_ids);
                                                    echo $CampusSelect .= '</select>';
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="user_ids" class="font_cases_datatable">Users</label>
                                                    <?php
                                                    $userToSelect = '<select id="user_ids' . $row->id . '" class="form-control  multiselect-bs3" name="user_ids"   multiple="multiple">';
                                                    foreach ($users as $user) {
                                                        $to_selected = "";
                                                        $cc_selected = "";
                                                        if (in_array($user['id'], $savedToValue)) {
                                                            $to_selected = "selected=selected";
                                                        }

                                                        $userToSelect .= '<option value="' . $user['id'] . '" ' . $to_selected . '>' . $user['username'] . '</option>';
                                                    }
                                                    echo $userToSelect .= '</select>';
                                                    ?>
                                                </div>
                                            </div>
                                            <?php if($k != "init")
                                            {
                                                ?>
                                                 {{-- <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="hours" class="font_cases_datatable">Hours</label>
                                                        <input type="number" class="tab-hours form-control" min="1" max="999"
                                                        value=""
                                                        name="hours" aria-label="Hours"/>
                                                    </div>
                                                </div> --}}
                                                <?php } ?>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <div class="col-md-1 col-sm-1">
                                                            <a href="#" id="delete" class="btn btn-danger font-margin-top"
                                                            data-repeater-delete><i
                                                            class="fa fa-trash"></i> </a>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" id="<?php echo $form_id . "_messages";?>"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 escalation-padding">
                                <div class="form-actions">
                                    <input type="button" data-repeater-create class="btn btn-primary btn-sm"
                                    value="Add Record"/>
                                    <input type="button" class="btn btn-primary btn-sm saveEscalation" value="Save Escalation"
                                    data-saveEscalation="<?php echo $form_id?>"/>
                                </div>
                            </div>
                        </div>
                    </form>

                    <?php
                }
                else
                {
                    ?>
                    <form class="form-repeat form- inline" id="<?php echo $form_id;?>" method="post">
                        <input type="hidden" name="_token" value="{{csrf_token()}}">
                        <input type="hidden" name="type_id" value="{{$ticket_types->id}}">
                        <div class="row">
                            <div class="col-md-12">
                                <legend><?php echo $v;?>
                                    <?php if($k != "init")
                                    {
                                        ?>
                                        {{--                        <input type="number" value="1" class="tab-hours" min="1" max="999" name="hours"--}}
                                        {{--                               aria-label="Hours">--}}
                                        {{--                        <span class="tab-hours">Hrs</span>--}}
                                        <?php
                                    }
                                    ?>
                                </legend>
                            </div>
                        </div>
                        <div class="diff-form">
                            <div data-repeater-list="<?php echo $form_id;?>">
                                <div data-repeater-item>
                                    <div class="row">
                                        <div class="col-md-12 sub-form-group">

                                            <div class="col-md-3">
                                                <div class="form-group campus_append_label">
                                                    <label for="region" class="font_cases_datatable">Region</label>
                                                    <?php
                                                    $campus = 'campus_id_' . $i;
                                                    ?>
                                                    <select id="region" name="region" multiple="multiple" class="form-control  multiselect-bs3 "
                                                    onchange="ajaxgetCampus(this ,'{{$campus}}' );return false;">';
                                                    {{-- <option value="">Select Region</option> --}}
                                                    @foreach ($regions as $region) {
                                                    <option value="{{$region->id}}">{{$region->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="campus" class="font_cases_datatable">Campus Name</label>
                                                <?php
                                                $CampusSelect = '<select id="campus_id_' . $i . '" name="campus" class="form-control  multiselect-bs3 campus_append" multiple="multiple">';

                                                echo $CampusSelect .= '</select>';
                                                ?>
                                            </div>

                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="user_ids" class="font_cases_datatable">Users</label>
                                                <?php
                                                $userToSelect = '<select id="user_ids' . $i . '" class="form-control  multiselect-bs3" name="user_ids" multiple="multiple">';
                                                foreach ($users as $user) {
                                                    $userToSelect .= '<option value="' . $user['id'] . '">' . $user['username'] . '</option>';
                                                }
                                                echo $userToSelect .= '</select>';
                                                ?>
                                            </div>
                                        </div>
                                        <?php if($k != "init")
                                        {
                                            ?>
                                            {{-- <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="hours" class="font_cases_datatable">Hours</label>
                                                    <input type="number" value="1" class="tab-hours form-control" min="1" max="999"
                                                    name="hours"
                                                    id="hours"
                                                    aria-label="Hours">
                                                </div>
                                            </div> --}}
                                            <?php
                                        }
                                        ?>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-1 col-sm-1">
                                                    <a href="#" id="delete" class="btn btn-danger font-margin-top"
                                                    data-repeater-delete><i
                                                    class="fa fa-trash"></i> </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" id="<?php echo $form_id . "_messages";?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-actions">
                                <input type="button" data-repeater-create class="btn btn-primary btn-sm"
                                value="Add Record"/>
                                <input type="button" class="btn btn-primary btn-sm saveEscalation" value="Save Escalation"
                                    data-saveEscalation="<?php echo $form_id?>"/>
                            </div>
                        </div>
                    </div>
                </form>
                <?php
            }
        }
        ?>
    </div>
    <?php
}
?>
</div>