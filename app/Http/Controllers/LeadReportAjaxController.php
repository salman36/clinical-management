<?php

namespace App\Http\Controllers;

use App\Models\CaseDispatch;
use App\Models\DispatchFeedback;
use App\Models\Lead;
use App\Models\Resource;
use App\Models\MobileNotifications;
use Auth;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use View;


class LeadReportAjaxController extends Controller
{
    function __construct(Request $request)
    {
        $this->middleware('auth');
        $this->db = "psca_15";
    }

    public function getPoliceCircle(Request $request)
    {
        $html = "<option value=''>Select Police Circle </option>";
        $sql  = "SELECT * FROM {$this->db}.police_circles WHERE active=1 AND district_id =".$request->input('district_id');
        $policeCircle = DB::select($sql);
        if(count($policeCircle)>0)
        {
            foreach($policeCircle as $circle)
            {
                  $html .= "<option value='" . $circle->id . "'>" . $circle->name . "</option>";
            }
        }
        return $html;
    }
    public function getPoliceStation(Request $request)
    {
        $parts = explode("_",$request->input('police_circle'));
        $html = "<option value=''>Select Police Station </option>";
        $sql  = "SELECT * FROM {$this->db}.police_stations WHERE active=1 AND police_circle_id =".intval($parts[0]);
        $policeStation = DB::select($sql);
        if(count($policeStation)>0)
        {
            foreach($policeStation as $station)
            {
                  $html .= "<option value='" . $station->id.'_'.$station->name . "'>" . $station->name . "</option>";
            }
        }
        return $html;
    }
    public function getSubCase(Request $request)
    {
        $parts = explode("_",$request->input('main_case_id'));
        $html = "<option value=''>Select Sub Case Nature </option>";
        $sql  = "SELECT * FROM {$this->db}.level2_case_natures WHERE level1_case_nature_id =".intval($parts[0])." AND active = 1";
        $data = DB::select($sql);
        if(count($data)>0)
        {
            foreach($data as $row)
            {
                  $html .= "<option value='" . $row->id.'_'.$row->level2_case_nature . "'>" . $row->level2_case_nature . "</option>";
            }
        }
        return $html;
    }
    public function getTertiaryCase(Request $request)
    {
        $parts = explode("_",$request->input('sub_case_id'));
        $html = "<option value=''>Select Tertiary Case Nature </option>";
        $sql  = "SELECT * FROM {$this->db}.level3_case_natures WHERE level2_case_nature_id =".intval($parts[0])." AND active = 1";
        $data = DB::select($sql);
        if(count($data)>0)
        {
            foreach($data as $row)
            {
                  $html .= "<option value='" . $row->id .'_'. $row->level3_case_nature."'>" . $row->level3_case_nature . "</option>";
            }
        }
        return $html;
    }
    public function getResource(Request $request)
    {
        $parts = explode("_",$request->input('police_station'));
        $html = "<option value=''></option>";
        $sql  = "SELECT * FROM {$this->db}.resources WHERE police_station_id =".intval($parts[0])." AND active = 1";
        $data = DB::select($sql);
        if(count($data)>0)
        {
            foreach($data as $row)
            {
                  $html .= "<option value='" . $row->id ."'>" . $row->resource_name." [".$row->resource_type."] [".ucfirst($row->status). "]</option>";
            }
        }
        return $html;
    }
    public function saveDispatchForm(Request $request)
    {
        $police_station_id = intval ( strtok($request->police_station_id,"_"));
        $police_circel_id = intval ( strtok($request->police_circle,"_"));

        $lead_id = $request->input('lead_id');
        $resources = $request->input('resource_id');
        $lead = Lead::findOrFail($lead_id);

        if($lead->case_status=="dispatching")
        {
            $police_circle_parts = explode("_",$request->input('police_circle'));
            $police_station_parts = explode("_",$request->input('police_station_id'));
            $leve1_case_parts = explode("_",$request->input('level1_case_nature'));
            $leve2_case_parts = explode("_",$request->input('level2_case_nature'));
            $leve3_case_parts = explode("_",$request->input('level3_case_nature'));


            $lead->police_circle_id = $police_circle_parts[0];
            $lead->police_circle = $police_circle_parts[1];

            $lead->police_station = $police_station_parts[1];
            $lead->police_station_id = $police_station_parts[0];

            $lead->level1_case_nature = $leve1_case_parts[1];
            $lead->level1_case_nature_id = $leve1_case_parts[0];

            $lead->level2_case_nature = $leve2_case_parts[1];
            $lead->level2_case_nature_id = $leve2_case_parts[0];

            $lead->level3_case_nature = $leve3_case_parts[1];
            $lead->level3_case_nature_id = $leve3_case_parts[0];

            if(isset($lead->level3_case_nature_id) && $lead->level3_case_nature_id > 0)
            {
                $sql = "SELECT * FROM psca_15.level3_case_natures WHERE id =".$lead->level3_case_nature_id;
                $levelTwoCaseNatureData = DB::select($sql);

                $lead->response_level      = $levelTwoCaseNatureData[0]->response_level;
                $lead->response_level_time = $levelTwoCaseNatureData[0]->response_level_time;
            }
            if(empty($lead->first_dispatch_time))
            {
                $lead->first_dispatch_time = date("U");
            }

        }

        $police_station_id_old = $lead->police_station_id;

        $police_circle_id_old = $lead->police_station_id;
        if ($police_circle_id_old != $police_circel_id ){
            $police_circle_parts = explode("_",$request->input('police_circle'));
            $lead->police_circle_id = $police_circle_parts[0];
            $lead->police_circle = $police_circle_parts[1];
        }

        $sql= "SELECT police_station_id FROM {$this->db}.resource_assignments WHERE lead_id='".$lead->lead_id."' Order by resource_assignments.id DESC";
        $resourcStation = DB::selectOne($sql);

        if ($police_station_id_old != $police_station_id){

            $sql= "SELECT resource_id FROM {$this->db}.resource_assignments WHERE lead_id='".$lead->lead_id."'";
            $resourcAss = DB::select($sql);
            foreach ($resourcAss as $resourc){
                $CaseDispatch = CaseDispatch::where(['lead_id'=>$lead->lead_id ,'resource_id' => $resourc->resource_id])->first();
                $CaseDispatch->resource_status = '0';
                $police_station_parts = explode("_",$request->input('police_station_id'));
                $lead->police_station = $police_station_parts[1];
                $lead->police_station_id = $police_station_parts[0];

                $CaseDispatch->update();
            }

        }
        $lead->case_status = "dispatched";
        $user_id = Auth::user()->id;
        $createTime = date("U");
        $lead->dispatched_time = $createTime;
        if($lead->update())
        {

             $table = "{$this->db}.leads_in";
             $this->InsertLeadsLog($table,$lead,$user_id,"Dispatch");
             $this->updateCases($table,$lead);


             $count =0;
             foreach($resources as $res)
             {
                 $sql = "SELECT id,phone_number, imei,resource_name FROM {$this->db}.resources WHERE id = ".$res;
                 $resourcResult = DB::selectOne($sql);

                 $sql = "UPDATE {$this->db}.resources SET status = 'busy' WHERE id =".$res;
                 $resultUpdate  = DB::update($sql);
                 $sql = "DELETE FROM {$this->db}.busy_resources WHERE resource_id='".$res."' AND lead_id='".$lead->lead_id."' AND reopen_count='".$lead->reopen_count."'";
                 $resultDelBusy  = DB::delete($sql);
                 $sql = "INSERT INTO {$this->db}.busy_resources SET time_id='".$createTime."',resource_id='".$res."',lead_id='".$lead->lead_id."',resource_imei='".$resourcResult->imei."',resource_phone_number='".$resourcResult->phone_number."',reopen_count='".$lead->reopen_count."'";
                 $resultInsertBusy = DB::insert($sql);
//                 $sql = "DELETE FROM {$this->db}.resource_assignments WHERE resource_id='".$res."' AND lead_id='".$lead->lead_id."'";
//                 $resultDelAssignment  = DB::delete($sql);
                 $sql = "INSERT INTO {$this->db}.resource_assignments SET resource_imei='".$resourcResult->imei."',resource_phone_number='".$resourcResult->phone_number."',lead_id='".$lead->lead_id."',resource_id='".$res."',assign_date='".$createTime."',reopen_count='".$lead->reopen_count."',assign_by='".$user_id."', police_station_id='".$police_station_id."' ";
                 $resInsertAssignment = DB::insert($sql);

                $caseDispatch = new CaseDispatch();
                $caseDispatch->lead_id = $lead->lead_id;
                $caseDispatch->resource_id = $resourcResult->id;
                $caseDispatch->reopen_count = $lead->reopen_count;
                $caseDispatch->resource_name = $resourcResult->resource_name;
                $caseDispatch->resource_phone_number = $resourcResult->phone_number;
                $caseDispatch->resource_imei = $resourcResult->imei;
                $caseDispatch->created_at = $createTime;
                $caseDispatch->created_by = $user_id;
                $caseDispatch->save();
                $caseDispatchId = $caseDispatch->id;


                 if($resultInsertBusy && $resInsertAssignment)
                 {
                    $count++;
                 }

                 $resource  = Resource::find($res);
                 if($resource)
                 {
                     $notification_title = 'New case has been assigned';
                     $notification_body = $lead->case_number. ", ". $lead->level1_case_nature;

                     $mobile_notifications = new MobileNotifications;

                     $mobile_notifications->time_id = time();
                     $mobile_notifications->lead_id = $lead->lead_id;
                     $mobile_notifications->dispatch_id = $caseDispatchId;
                     $mobile_notifications->resource_id = $resource->id;
                     $mobile_notifications->resource_phone_number  = $resource->phone_number;
                     $mobile_notifications->resource_imei           = $resource->imei;
                     $mobile_notifications->title = $notification_title;
                     $mobile_notifications->body = $notification_body;
                     #$mobile_notifications->sent_at = time();
                     #$mobile_notifications->is_sent = 0;
                     #$mobile_notifications->attempts = 0;
                     $mobile_notifications->type = "case_assign";
                     $mobile_notifications->save();

//                     if( $mobile_notifications->save() )
//                     {
//                        $rtn = send_fcm_notification($resource->fcm_token, $notification_title, $notification_body, ['lead_id' => $lead->lead_id]);
//                        if($rtn['error'] == 0){
//                            $mobile_notifications->success = 1;
//                        }elseif($rtn['error'] == 1){
//                            $mobile_notifications->success          = 0;
//                            $mobile_notifications->error_message    = $rtn['message'];
//                        }
//                        $mobile_notifications->save();
//                     }
                 }

             }
             if($count==count($resources))
             {
                 return  "Lead dispatched successfully";
             }
             else
             {
                 return "Error! Something went wrong please contact your administrator";
             }

        }
        else
        {
           return "Error! Something went wrong please contact your administrator";
        }






    }
    public function loadFeedbackForm($dispatch_id,$lead_id)
    {

        $page_title = "Feedback Form";
        $caseDispatch = CaseDispatch::findorFail($dispatch_id);
        $arrivaltime = "";
        if($caseDispatch->feedback!="")
        {
            $arrivaltime = $caseDispatch->arrival_time;
        }
        $resource_dispatch_time =  $caseDispatch->created_at;

        return View('lead.loadfeedbackform',compact('page_title','lead_id','dispatch_id','arrivaltime','resource_dispatch_time'));
    }
    public function saveFeedbackForm(Request $request)
    {

        $dispatch_id = $request->input('dispatch_id');
        $arrival_time = $request->input('arrival_time');
        $lead_id = $request->input('lead_id');
        $feedback = $request->input('feedback');

        $caseDispatch = CaseDispatch::findorFail($dispatch_id);
        $resource_dispatch_time =  $caseDispatch->created_at;

        $lead = Lead::findOrFail($lead_id);

        if (isset($arrival_time ) && strtotime($arrival_time ) < $resource_dispatch_time){
            $arrival_time = $resource_dispatch_time+60;
            $arrival_time = date('Y-m-d H:i:s', $arrival_time);
        }

        $user_id = Auth::user()->id;
        $user_first_name = Auth::user()->first_name;
        $createTime = date("U");
        $lead->feedback_time = $createTime;
        $lead->case_status = "feedback";

        if(empty($lead->first_arrival_time))
        {
            $lead->first_arrival_time = strtotime($arrival_time);
        }

        if($lead->update())
        {
            $caseDispatch = CaseDispatch::find($dispatch_id);

            if($caseDispatch->feedback=="")
            {

                $caseDispatch->arrival_time = strtotime($arrival_time);
            }
            else
            {
                $feedbackData =  json_decode($caseDispatch->feedback,true);
            }
            $feedbackData[] = [
                                        "feedback" =>$feedback,
                                        "reopen_count"=>$lead->reopen_count,
                                        "feedback_time" =>$createTime,
                                        "feedback_by" => $user_id
                                    ];

////            dd($feedbackDataArray);
//            dd(($feedbackData));


            $caseDispatch->feedback = json_encode($feedbackData);
            $caseDispatch->feedback_time = $createTime;
            $caseDispatch->feedback_by = $user_id;
            $caseDispatch->update();

            $dispatchFeedback = new DispatchFeedback();
            $dispatchFeedback->lead_id =$caseDispatch->lead_id;
            $dispatchFeedback->case_dispatch_id = $dispatch_id;
            $dispatchFeedback->feedback = $feedback;
            $dispatchFeedback->arrival_time = $caseDispatch->arrival_time;
            $dispatchFeedback->created_at =$createTime;
            $dispatchFeedback->created_by =$user_id;
            $dispatchFeedback->created_by_name = $user_first_name;
            $dispatchFeedback->save();


            $lead->feedback_comment = json_encode($feedbackData);
            $lead->update();

            $table = "{$this->db}.leads_in";
            $this->InsertLeadsLog($table,$lead,$user_id,"Feedback");
            $this->updateCases($table,$lead);

            return  "Feedback saved successfully";
        }
        else
        {
            return "Error! Something went wrong please contact your administrator";
        }



    }
    public function saveCloseForm(Request $request)
    {
        $lead_id = $request->input('lead_id');
        $lead = Lead::findOrFail($lead_id);
        $user_id = Auth::user()->id;
        $createTime = date("U");
        $lead->case_status = "closed";
        $lead->close_time = $createTime;
        if($lead->update())
        {
            $table = "{$this->db}.leads_in";
            $this->InsertLeadsLog($table,$lead,$user_id,"Close");
            $this->updateCases($table,$lead);

            $sql = "SELECT * FROM {$this->db}.`resource_assignments` WHERE lead_id =".$lead->lead_id;
            $resAssignmentData = DB::select($sql);
            if(count($resAssignmentData)>0)
            {
                foreach($resAssignmentData as $row)
                {
                    $sql = "UPDATE  {$this->db}.resource_assignments SET unassign_date = '".$createTime."', unassign_by = '".$user_id."' WHERE resource_id = '".$row->resource_id."' AND lead_id = '".$lead->lead_id."' AND reopen_count='".$lead->reopen_count."'";
                    $resAssignUpdate = DB::update($sql);
                    $sql = "DELETE FROM {$this->db}.busy_resources WHERE resource_id = '".$row->resource_id."' AND lead_id = '".$lead->lead_id."'";
                    $resDelBusyRes = DB::delete($sql);
                    $sql = "SELECT * FROM {$this->db}.busy_resources WHERE resource_id = '".$row->resource_id."' AND lead_id <> '".$lead->lead_id."'";
                    $busyResData = DB::select($sql);

                    if(count($busyResData)>0)
                    {
                        //don't change status of resource to available
                    }
                    else
                    {
                       $sql = "UPDATE {$this->db}.resources set `status`='available' where id='".$row->resource_id."'";
                       $resUpdate = DB::update($sql);
                    }

                    ## send mobile notification
                    $resource  = Resource::find($row->resource_id);

                    $notification_title = 'Case has been closed';
                    $notification_body = $lead->case_number. ", ". $lead->level1_case_nature;

                    $mobile_notifications = new MobileNotifications;

                    $mobile_notifications->time_id = time();
                    $mobile_notifications->lead_id = $lead->lead_id;
                    $mobile_notifications->resource_id = $resource->id;
                    $mobile_notifications->resource_phone_number  = $resource->phone_number;
                    $mobile_notifications->resource_imei           = $resource->imei;
                    $mobile_notifications->title = $notification_title;
                    $mobile_notifications->body = $notification_body;
                    $mobile_notifications->type = "case_closed";
                    $mobile_notifications->save();

                    ## send mobile notification



                }
            }
            return "Case closed successfully";

        }
        else
        {
            return "Error! Something went wrong please contact your administrator";
        }
    }
     private function InsertLeadsLog($table,$leadData,$user_id, $type = '')
    {

        try{
            $lead_field_arr = array();
            $lead_log_field_arr = array();

            $query  = "DESC {$table}";
            $result = DB::select($query);
            foreach ($result as $row)
            {
                $lead_field_arr[] = $row->Field;
            }

            $query  = "DESC {$table}_log";
            $result = DB::select($query);
            foreach ($result as $row)
            {
                $lead_log_field_arr[] = $row->Field;
            }

            $fields_arr = array_intersect($lead_field_arr, $lead_log_field_arr);

            $final_query = "INSERT INTO {$table}_log SET ";
            foreach ($fields_arr as $field)
            {
                $fieldV = DB::connection()->getPdo()->quote(trim($leadData->{$field}));
                $final_query .= "`".$field . "` = " . $fieldV . ", ";

            }

            $save = 1;
            $final_query .= "
                              log_source = 'cms',
                              log_action = '".$type."',
                              log_time_id = ".time().",
                              log_created_by = '".$user_id."'";
           // echo $final_query;exit;
            if($save == 1)
                $result = DB::insert($final_query);
                return $result;
        } catch(Exception $e) {
            //echo 'Message: ' .$e->getMessage();
        }
    }
    private function updateCases($table,$leadData)
    {
        try{
            $lead_field_arr = array();
            $lead_log_field_arr = array();

            $query  = "DESC {$table}";
            $result = DB::select($query);
            foreach ($result as $row)
            {
                $lead_field_arr[] = $row->Field;
            }

            $query  = "DESC {$table}_cases";
            $result = DB::select($query);
            foreach ($result as $row)
            {
                $lead_log_field_arr[] = $row->Field;
            }

            $fields_arr = array_intersect($lead_field_arr, $lead_log_field_arr);
            //checking where case exist or not if exist then update other insert
            $sql = "SELECT * FROM {$table}_cases WHERE lead_id =".$leadData->lead_id;
            $caseData = DB::select($sql);
            $updateFlag =0;
            if(is_array($caseData) && count($caseData))
            {
                $final_query = "UPDATE {$table}_cases SET ";
                $updateFlag = 1;
            }
            else
            {
                $final_query = "INSERT INTO {$table}_cases SET ";
            }
            foreach ($fields_arr as $field)
            {
                $fieldV = DB::connection()->getPdo()->quote(trim($leadData->{$field}));
                $final_query .= "`".$field . "` = " . $fieldV . ", ";

            }
            $final_query = substr($final_query,0,-2);
            if($updateFlag==1)
            {
                $final_query .= " WHERE lead_id=".$leadData->lead_id;
            }
            $save = 1;

            if($save == 1)
                $result = DB::insert($final_query);
                return $result;
        } catch(Exception $e) {
            //echo 'Message: ' .$e->getMessage();
        }

    }
    public function save_change_district(Request $request)
    {
        try{
            $lead_id = $request->lead_id;
            $district_id = $request->district_id;
            $district_name = $request->district_name;
            $police_circle_id = $request->police_circle_id;
            $police_circle_name = $request->police_circle_name;

            $police_station_parts = explode("_", $request->input('police_station_id'));

            $police_station_id = $police_station_parts[0];
            $police_station_name = $police_station_parts[1];

            $lead = Lead::findOrFail($lead_id);
            $district_id_old =  $lead->district_id;
            $police_circle_id_old = $lead->police_station_id;
            $police_station_id_old = $lead->police_station_id;

            if ( $district_id != $district_id_old){
                if ((Auth::user()->can('change_district') || isSuperAdmin()) && in_array($lead->case_status, ['accepted', 'dispatching', 'dispatched', 'feedback'])) {



                    $lead->case_status = 'accepted';
                    $lead->district_id = $district_id;
                    $lead->district = $district_name;

                    if ($police_circle_id_old != $police_circle_id) {

                        $lead->police_circle_id = $police_circle_id;
                        $lead->police_circle = $police_circle_name;
                    }
                    if ($police_station_id_old != $police_station_id) {

                        $sql = "SELECT resource_id FROM {$this->db}.resource_assignments WHERE lead_id='" . $lead->lead_id . "'";
                        $resourcAss = DB::select($sql);
                        foreach ($resourcAss as $resourc) {
                            $CaseDispatch = CaseDispatch::where(['lead_id' => $lead->lead_id, 'resource_id' => $resourc->resource_id])->first();
                            $CaseDispatch->resource_status = '0';
                            $CaseDispatch->update();

                        }
                        $lead->police_station_id = $police_station_id;
                        $lead->police_station = $police_station_name;
                    }
                    $lead->dispatch_by_id = '';
                    $lead->dispatch_by = '';
                    $lead->update();
                    $user = Auth::user();
                    $table = "psca_15.leads_in";
                    InsertLeadsLog($table, $lead, $user->id, "Change-District");
                }
            }
        }
        catch(Exception $e) {
            //echo 'Message: ' .$e->getMessage();
        }
    }

}