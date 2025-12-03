<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Faker\Provider\Image;
use Illuminate\Http\Request;
use App\Models\Resource;
use App\Models\Lead;
use App\Models\ResourceLocationLogs;
use App\Models\MobileNotifications;
use App\Models\CaseFieldDetail;
use App\Models\CaseDispatch;
use App\Models\DispatchFeedback;
use Validator;
use File;
use DB;

class MobileAppAPIsController extends Controller
{
    var $resource = null;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        #$this->middleware('auth');
        if( ! $this->auth() ) {
           echo json_encode(["success"=>false, "status" => 200, "message" => "Error! Authorization failed"]);
           exit;
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */

    public function auth()
    {
        $request = request();
        if(isset($request->imei) )
        {
            $resource = Resource::where("imei", $request->imei)->where("active",1)->first();
            if(isset($resource))
            {
                #$resource_objects = Resource::hydrate($resource->toArray());
                $this->resource = $resource;
                return true;
            }
        }
        return false;
    }

    public function login(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! Invalid credentials"];
        $resource = $this->resource; #Resource::where("imei", $request->imei)->where("active",1)->first();
        if(isset($resource))
        {
            if($request->filled('fcm_token')) {
                $resource->fcm_token = $request->fcm_token;
                $resource->save();
            }

            $return = $this->setResource($resource);
            $response = ["success"=>true, "status" => 200, "object" => $return ];
        }
        return $response;
    }

    public function update_fcm_token(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];
        $resource = $this->resource;
        if($request->filled('fcm_token')) {
            $resource->fcm_token = $request->fcm_token;
            if( $resource->save() ){
                $response = ["success"=>true, "status" => 200];
            }
        }
        return $response;
    }

    public function setResource($resource)
    {
        $resource->district_name = $resource->district->name;
        $resource->police_circle_name = $resource->policeCircle->name;
        $resource->police_station_name = $resource->policeStation->name;

        $return = [];

        $return['id'] =  $resource->id;
        $return['resource_id'] =  $resource->resource_id;
        $return['resource_name'] =  $resource->resource_name;
        $return['resource_type'] =  $resource->resource_type;
        $return['phone_number'] =  $resource->phone_number;
        $return['imei'] =  $resource->imei;
        $return['lat'] =  $resource->lat;
        $return['long'] =  $resource->long;
        $return['location_time'] =  (int)$resource->location_time > 0  ? date("Y-m-d H:i:s", $resource->location_time) : null;
        #$return['location_time'] =  $resource->location_time;
        $return['district'] =  $resource->district_name;
        $return['police_circle'] =  $resource->police_circle_name;
        $return['police_station'] =  $resource->police_station_name;
        $return['fcm_token'] =  $resource->fcm_token;

        return $return;
    }

    public function get_case(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "No case found"];

        if(isset($request->lead_id) && intval($request->lead_id) > 0)
        {

            $lead = DB::table('leads_in')
                ->join('case_dispatch', function($join)
                {
                    $join->on('leads_in.lead_id', '=', 'case_dispatch.lead_id');
                    $join->on('leads_in.reopen_count', '=', 'case_dispatch.reopen_count');
                })
                ->leftJoin("dispatch_feedback", function($join){
                    $join->on("case_dispatch.id","=", "dispatch_feedback.case_dispatch_id" );
                    $join->where('dispatch_feedback.source', 'app');
                })


                ->select('leads_in.*', 'case_dispatch.app_received', 'case_dispatch.app_read', 'case_dispatch.app_accepted','case_dispatch.resource_id', DB::raw('count(dispatch_feedback.id) as number_of_feedback' ),  DB::raw('case_dispatch.id as dispatch_id' ))
            ;

            $lead->where('leads_in.lead_id',$request->lead_id);
            $lead->where('case_dispatch.resource_id', $this->resource->id);
            $lead->groupBy('leads_in.lead_id');
            $lead->limit(1);

            $lead =  $lead->get();

            if(isset($lead) && count($lead) > 0) {
                $leads_objects = Lead::hydrate($lead->toArray());

                $dispatchFeedback = DispatchFeedback::select('id','feedback', DB::Raw('IFNULL(feedback_type, "" ) as feedback_type'))->where("case_dispatch_id",$leads_objects[0]['dispatch_id'])->where("source","app")->get();
                $caseFieldDetail  = CaseFieldDetail::select('file_name as attachment','file_type as attachment_type',DB::Raw('FROM_UNIXTIME(time_id_device) as attachment_time'))->where("resource_id",$leads_objects[0]['resource_id'])->where("lead_id",$leads_objects[0]['lead_id'])->get();

                $lead = $this->setLead($leads_objects[0]);

                $response = ["success" => true, "status" => 200, "data" => $lead];
            }
        }
        return $response;
    }

    public function setLead($lead,$feedbackData=[],$caseFieldDetail=[])
    {
         /*
         1- Case #.
         2- Reporting Time
         3- Citizen Name
         4- Citizen Number
         5- Location
         6- Case Nature.
         7- Case Level 2
         8- Case Level 3 ( only if applicable.)
         7- Description
         */

        $return_arr = [];
        $return_arr['dispatch_fid'] = $lead->did;
        $return_arr['lead_id'] = $lead->lead_id;
        $return_arr['case_number'] = $lead->case_number;
        $return_arr['time_id'] = date("Y-m-d H:i:s", $lead->time_id);
        $return_arr['caller_name'] = $lead->caller_name;
        $return_arr['phone_number'] = $lead->cli;
        $return_arr['near_by_location'] = $lead->near_by_location;

        $return_arr['district'] = $lead->district;
        $return_arr['police_circle'] = $lead->police_circle;
        $return_arr['police_station'] = $lead->police_station;

        $return_arr['level1_case_nature'] = $lead->level1_case_nature ?? $lead->l1_case_nature_relation->level1_case_nature;
        $return_arr['level2_case_nature'] = $lead->level2_case_nature ?? $lead->l2_case_nature_relation->level1_case_nature;
        $return_arr['level3_case_nature'] = $lead->level3_case_nature ?? $lead->l1_case_nature_relation->level1_case_nature;

        $return_arr['case_status'] = $lead->case_status;
        $return_arr['cro_comments'] = $lead->cro_comments;

        $return_arr['resource_name'] = $this->resource->resource_name;

        $return_arr['dispatch_id'] = $lead->dispatch_id;

        $return_arr['received'] = (int)$lead->app_received;
        $return_arr['read']     = (int)$lead->app_read;
        $return_arr['accepted'] = (int)$lead->app_accepted;

        $return_arr['arrival_feedback'] = 0;
        if($lead->number_of_feedback > 0 ) {
            $return_arr['arrival_feedback'] = 1;
        }

        $return_arr['final_feedback'] = 0;
        if($lead->number_of_feedback > 1) {
            $return_arr['final_feedback'] = 1;
        }
        $return_arr['feedback_data'] = $feedbackData;
        $return_arr['attachment_detail'] = $caseFieldDetail;




        # if resource required, set below code
        /*$resources = [];
        if(isset($lead->resource_assignments_relation) && count($lead->resource_assignments_relation) > 0)
        {
            foreach ($lead->resource_assignments_relation as $resource) {
                $resources[] = $this->setResource($resource);
                ## add pivot table column here if required
            }
        } */

        return $return_arr;
    }


    public function update_resource_status(Request $request){

        $response = array("success"=>false, "status" => 200, "message" => "Error! some thing went wrong");

        $valid_status_arr = ['offline', 'online', 'onbreak', 'offbreak','busy'];


        if( ! $request->filled('status') )
        {
            return ["success" => false, "status" => 200, "message" => "Status field is required"];
        }

        if( ! in_array($request->status, $valid_status_arr) )
        {
            return ["success" => false, "status" => 200, "message" => "Invalid status given"];
        }

        # here we are sure that resource is valid, as it is authenticated
        $status = $request->status;
        if($status == 'offbreak')
        {
            $status = 'online';
        }

        $resource = Resource::find($this->resource->id);
        $resource->resource_status              = $status;
        $resource->resource_status_change_at    = time();

        if( $resource->save() )
        {
            $data = [
                'status' => $resource->status,
                'resource_status' => $resource->resource_status
            ];

            $response = ["success"=>true, "status" => 200, "message" => "Status updated successfully.", "data" => $data];
        }

        return $response;
    }

    public function update_resource_location(Request $request){
        $response = array("success"=>false, "status" => 200, "message" => "Error! some thing went wrong");

        if(empty($request->lat) || empty($request->long) ) {
            return ["success" => false, "status" => 200, "message" => "Latitude/Longitude are required"];
        } else {
            # here we are sure that resource is valid, as it is authenticated
            $resource = Resource::find($this->resource->id);

            $resource->lat =  '"'. $request->lat . '"';
            $resource->long = '"' . $request->long . '"';
            $resource->location_time = time();
          /*  DB::table('resources')->update(
                    [
                        'lat' => $request->lat,
                        'long'=> $request->long 
                    ])
                    ->where('id', $this->resource->id);*/
            if( $resource->save() )
            {
                $resourceLocationLog = new ResourceLocationLogs();
                $resourceLocationLog->time_id = time();
                $resourceLocationLog->lat = '"' . $request->lat . '"';
                $resourceLocationLog->long = '"' . $request->long . '"' ;

                $resourceLocationLog->resource_id = $resource->id;
                $resourceLocationLog->resource_phone_number = $resource->phone_number;
                $resourceLocationLog->resource_imei = $resource->imei;

                $data = [
                            'status' => $resource->status,
                            'resource_status' => $resource->resource_status
                ];

                if($resourceLocationLog->save())
                {
                    $response = ["success"=>true, "status" => 200, "message" => "Location updated successfully.", "data" => $data];
                }
            }
        }

        return $response;
    }

    function update_notification(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];
        $valid_status_arr = ['received', 'read'];

        if( isset($request->data) && is_array($request->data) && count($request->data) > 0 )
        {
            $data = $request->data;
            foreach ( $data as $row) # validation
            {
                if(!empty($row['dispatch_id']) && !empty($row['status']) && !empty($row['device_datetime']) &&  in_array($row['status'], $valid_status_arr))
                {

                }
                else
                {
                    return ["success"=>false, "status" => 200, "message" => "Error! parameter missing"];
                }
            }

            $total_success = 0;
            foreach ( $data as $row) # validation
            {
                $case_dispatch = CaseDispatch::find($row['dispatch_id']);

                if(isset($case_dispatch)) {
                    if ($row['status'] == 'received' && $case_dispatch->app_received == 0) { // skip if already received
                        $case_dispatch->app_received = 1;
                        $case_dispatch->app_received_at = time();
                        $case_dispatch->app_received_at_device = strtotime($row['device_datetime']);
                        if($case_dispatch->save() ) {
                            $total_success++;
                        }
                    } elseif ($row['status'] == 'read' && $case_dispatch->app_read == 0) { // skip if already read
                        $case_dispatch->app_read = 1;
                        $case_dispatch->app_read_at = time();
                        $case_dispatch->app_read_at_device = strtotime($row['device_datetime']);
                        if($case_dispatch->save() ) {
                            $total_success++;
                        }
                    }
                }
            }
            $response = ["success" => true, "status" => 200, "data" => "Message status updated successfully.", "total_records" => count($data), "updated_records" => $total_success];
        }
        return $response;
    }

    function get_cases(Request $request)
    {
        $response = array("success"=>false, "status" => 200, "message" => "No case found");
        $valid_status_arr = ['dispatched', 'feedback', 'closed'];

        $resource_id = $this->resource->id;

        $limit = 200;
        $period = $request->period;

        if($period == 1) # today
        {
            $end_date = date('Y-m-d');
            $start_date   = date('Y-m-d 23:59:59');
        }
        elseif($period == 2) # yesterday
        {
            $end_date = date('Y-m-d', strtotime("-1 days"));
            $start_date = date('Y-m-d 23:59:59', strtotime("-1 days"));
        }
        elseif($period == 3) # older exclude today and yesterday
        {
            $end_date = date('Y-m-d', strtotime("-3 month"));
            $start_date = date('Y-m-d 23:59:59', strtotime("-2 days"));
        }
        else # last 48 hours
        {
            $end_date   = date('Y-m-d H:i:s', time());
            $start_date = date('Y-m-d H:i:s', strtotime("-90 days"));
        }

        $sort_by = "leads_in.lead_id";
        $sort_order = 'DESC';


        $leads = DB::table('leads_in')
            ->join('case_dispatch', function($join)
            {
                $join->on('leads_in.lead_id', '=', 'case_dispatch.lead_id');
                $join->on('leads_in.reopen_count', '=', 'case_dispatch.reopen_count');
            })
            ->leftJoin("dispatch_feedback", function($join){
                $join->on("case_dispatch.id","=", "dispatch_feedback.case_dispatch_id" );
                $join->where('dispatch_feedback.source', 'app');
            })
            ->select('leads_in.*', 'case_dispatch.app_received', 'case_dispatch.app_read','case_dispatch.resource_id', 'case_dispatch.app_accepted',  DB::raw('count(dispatch_feedback.id) as number_of_feedback' ),  DB::raw('case_dispatch.id as dispatch_id' ))
        ;

        $leads->where('case_dispatch.resource_id', $this->resource->id);
        $leads->where('leads_in.time_id', '>=', strtotime($start_date));
        $leads->where('leads_in.time_id', '<=', strtotime($end_date));
        $leads->whereIn('leads_in.case_status', $valid_status_arr)

        ->limit($limit)
        ->groupBy('leads_in.lead_id')
        ->orderBy($sort_by, $sort_order);



//        $leads = DB::table('leads_in')
//            ->join('resource_assignments', 'leads_in.lead_id', '=', 'resource_assignments.lead_id')
//            ->join('resources', 'resources.id', '=', 'resource_assignments.resource_id')
//            ->join('mobile_notifications', function($join)
//                {
//                    $join->on('mobile_notifications.resource_id', '=', 'resource_assignments.resource_id');
//                    $join->on('mobile_notifications.lead_id', '=', 'resource_assignments.lead_id');
//
//                })
//            ->select('leads_in.*', 'resources.resource_name', 'mobile_notifications.received', 'mobile_notifications.read' )
//            ->limit($limit)
//            ->orderBy($sort_by, $sort_order)
//        ;
//
//        $leads->where('resources.id', $resource_id);
//        $leads->where('leads_in.time_id', '>=', strtotime($start_date));
//        $leads->where('leads_in.time_id', '<=', strtotime($end_date));
//        $leads->whereIn('leads_in.case_status', $valid_status_arr);

        $leads =  $leads->get();

        if(isset($leads) && $leads->count() > 0)
        {
            $leads_objects = Lead::hydrate($leads->toArray());
            foreach ($leads_objects as $lead)
            {
                $dispatchFeedback = DispatchFeedback::select('id','feedback', DB::Raw('IFNULL(feedback_type, "" ) as feedback_type'))->where("case_dispatch_id",$lead->dispatch_id)->where("source","app")->get();
                $caseFieldDetail  = CaseFieldDetail::select('file_name as attachment','file_type as attachment_type',DB::Raw('FROM_UNIXTIME(time_id_device) as attachment_time'))->where("resource_id",$lead->resource_id)->where("lead_id",$lead->lead_id)->get();
                $return_arr[] = $this->setLead($lead,$dispatchFeedback,$caseFieldDetail);
            }
//            return $caseFieldDetail;

            return $response = array("success"=>true, "status" => 200, "cases" => $return_arr, "total" => $leads->count());
        }
        return $response;
    }

    function update_ticket_notes(Request $request)
    {
        if( ! $request->filled('lead_id') )
        {
            return ["success" => false, "status" => 200, "message" => "provide lead_id parameter"];
        }

        if( ! $request->filled('dispatch_id') )
        {
            return ["success" => false, "status" => 200, "message" => "provide dispatch_id parameter"];
        }

        if( ! $request->filled('device_datetime') )
        {
            return ["success" => false, "status" => 200, "message" => "provide device_datetime parameter"];
        }

        if( ! $request->file('file') )
        {
            return ["success" => false, "status" => 200, "message" => "Please upload file."];
        }

        $lead = Lead::find($request->lead_id);

        if( ! $lead )
        {
            return ["success" => false, "status" => 200, "message" => "Invalid case given"];
        }

        if($lead->lat=="" &&  $lead->long=="")
        {
            $lead->lat = $request->lat;
            $lead->long = $request->long;
            $lead->save();

        }

        # after all validation pass
        $lead_id = $lead->case_number;
        $dispatch_id = $request->dispatch_id;


        $ext = $request->file('file')->getClientOriginalExtension();
        $ext = strtolower($ext);

        $size = $request->file('file')->getSize();
        $size_kb = ($size/1024);

        $max_size = 100; # 100MB
        if($size_kb > $max_size * 1024)
        {
            return ["success" => false, "status" => 200, "message" => "Max {$max_size}MB file allowed."];
        }

        $file_type = '';

        if(in_array($ext, ['amr', 'mp3', 'm4a', '3gp'] ) )
        {
            $file_type =  'audio';
        }

        if(in_array($ext, ['3gp', 'mp4'] ) )
        {
            $file_type = 'video';
        }

        if(in_array($ext,['jpg', 'png', 'jpeg', 'gif','svg']))
        {
            $file_type = 'image';
        }

        if( $file_type == '' )
        {
            return ["success" => false, "status" => 200, "message" => "Invalid file provided, only image, audio, video allowed"];
        }

        $new_file_name = $lead_id."-".$dispatch_id."-".time()."-".rand(100, 1000).".".$ext;
        $file_name = $request->file('file')->storeAs(
            'case_files', $new_file_name
        );

        if(! $file_name){
            $response = ["success"=>false, "status" => 200, "message" => "Unable to upload file. Error! some thing went wrong"];
        }

        #$file_name = $request->file('file')->store('case_files/images/1.'.$ext);

        $resource = $this->resource;

        $case_field_detail = new CaseFieldDetail();
        $case_field_detail->time_id = time();
        $case_field_detail->time_id_device = strtotime($request->device_datetime);
        $case_field_detail->lead_id = $lead->lead_id;
        $case_field_detail->dispatch_id = $dispatch_id;

        $case_field_detail->case_number = $lead->case_number;
        $case_field_detail->resource_id = $resource->id;
        $case_field_detail->resource_phone_number = $resource->phone_number;
        $case_field_detail->resource_imei = $resource->imei;


        $case_field_detail->lat = $request->lat;
        $case_field_detail->long = $request->long;

        $case_field_detail->file_name  = $new_file_name;
        $case_field_detail->file_type = $file_type;
        $case_field_detail->save();


        $data = [
                     'attachment_id' => $case_field_detail->id,
                    'datetime' => date('Y-m-d H:i:s', $case_field_detail->time_id),
                    'file_type' => $case_field_detail->file_type
               ];

        if($case_field_detail->save())
        {
            $response = ["success"=>true, "status" => 200, "message" => "Attachment upload successfully.", "data" => $data];
        } else {
            $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];
        }

        return $response;
    }

    function get_attachments(Request $request)
    {
        if( ! $request->filled('lead_id') )
        {
            #return ["success" => false, "status" => 200, "message" => "provide lead_id parameter"];
        }

        if( ! $request->filled('dispatch_id') )
        {
            return ["success" => false, "status" => 200, "message" => "provide dispatch_id parameter"];
        }

        $dispatch_id = $request->dispatch_id;
        $attachments = CaseFieldDetail::where('dispatch_id', $dispatch_id)->get();

        if( isset($attachments) && count($attachments) > 0 )
        {
            $data = array();

            foreach ($attachments as $attachment)
            {
                $data[] = [
                            'attachment_id' => $attachment->id,
                            'datetime' => date('Y-m-d H:i:s', $attachment->time_id),
                            'file_type' => $attachment->file_type

                          ];
            }
            $response = array("success"=>true, "status" => 200, "data" => $data, "total" => count($attachments));
        }
        else
        {
            $response = array("success"=>false, "status" => 200, "message" => "No attachment found");
        }


        return $response;
    }

    function delete_attachment(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];

        if( ! $request->filled('attachment_id') )
        {
            return ["success" => false, "status" => 200, "message" => "provide attachment_id parameter"];
        }

        if( ! $request->filled('dispatch_id') )
        {
            #return ["success" => false, "status" => 200, "message" => "provide dispatch_id parameter"];
        }

        $attachment = CaseFieldDetail::find($request->attachment_id);
        if(isset($attachment) && $attachment->file_name != '')
        {
            $path = storage_path( "app/case_files/".$attachment->file_name);
            if (File::exists($path))
            {
                if( File::delete($path) )
                {
                    $attachment->delete();
                    return ["success" => false, "status" => 200, "message" => "Attachment delete successfully."];
                }
                else
                {
                    return ["success" => false, "status" => 200, "message" => "Unable to delete attachment"];
                }
            }
            else
            {
                $attachment->delete();
                return ["success" => false, "status" => 200, "message" => "Attachment delete successfully."];
            }
        }

        return $response;

    }

    function accept_case(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];

        if( isset($request->data) && is_array($request->data) && count($request->data) > 0 )
        {
            $data = $request->data;
            foreach ( $data as $row) # validation
            {
                if(empty($row['dispatch_id']) || empty($row['device_datetime']) )
                {
                    return ["success"=>false, "status" => 200, "message" => "Error! parameter missing"];
                }
            }

            $total_success = 0;
            foreach ( $data as $row)
            {
                $caseDispatch = CaseDispatch::find($row['dispatch_id']);

                if($caseDispatch->app_accepted == 1 ) // if already accepted skip
                {
                    $total_success++;
                }
                elseif(isset($caseDispatch) && $caseDispatch->resource_id == $this->resource->id) // validate if case belong to correct user
                {
                    $caseDispatch->app_accepted = 1;
                    $caseDispatch->app_accepted_time = time();
                    $caseDispatch->app_accepted_time_device = strtotime($row['device_datetime']);
                    if( $caseDispatch->save() ){
                        $total_success++;
                    }
                }
            }
            if($total_success == 0) {
                $response = ["success" => false, "status" => 200, "data" => "Invalid case or case already accepted.", "total_records" => count($data), "updated_records" => $total_success];
            } else {
                $response = ["success" => true, "status" => 200, "data" => "Case Accepted successfully.", "total_records" => count($data), "updated_records" => $total_success];
            }
        }
        return $response;
    }

    /*
    function arrival_feedbacks(Request $request)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];

        if( ! $request->filled('dispatch_id') ){
            return ["success" => false, "status" => 200, "message" => "provide lead_id parameter"];
        }

        if( ! $request->filled('device_datetime') ) {
            return ["success" => false, "status" => 200, "message" => "provide device_datetime parameter"];
        }

        $caseDispatch = CaseDispatch::find($request->dispatch_id);

        if(isset($caseDispatch))
        {
            if( (int)$caseDispatch->arrival_time > 0 )
            {
                return  ["success" => false, "status" => 200, "data" => "Arrival Feedback already given"];
            }

            $lead = Lead::find($caseDispatch->lead_id);

            $caseDispatch->arrival_time           = time();
            $caseDispatch->arrival_time_device    = strtotime($request->device_datetime);
            $caseDispatch->feedback_source        = 'app';

            if($caseDispatch->feedback == '') {
                $feedbackData = json_decode($caseDispatch->feedback, true);
            }

            $feedbackData[] = [
                "feedback" =>$request->message,
                "reopen_count"=>$lead->reopen_count,
                "feedback_time" =>time(),
                "feedback_by" => $this->resource->id,
                "feedback_source" => 'app'

            ];

            $caseDispatch->feedback = json_encode($feedbackData);
            $caseDispatch->feedback_time = time();
            $caseDispatch->feedback_by = $this->resource->id;
            $caseDispatch->save();

            $caseDispatch->id;
            $dispatchFeedback = new DispatchFeedback();

            $dispatchFeedback->lead_id              = $lead->lead_id;
            $dispatchFeedback->case_dispatch_id     = $caseDispatch->id;
            $dispatchFeedback->arrival_time         = time();
            $dispatchFeedback->arrival_time_device  = strtotime($request->device_datetime);
            $dispatchFeedback->feedback             = $request->message;
            $dispatchFeedback->created_at           = time();
            $dispatchFeedback->created_by           = $this->resource->id;
            $dispatchFeedback->created_by_name      = $this->resource->resource_name;
            $dispatchFeedback->source               = 'app';


            if(empty($lead->first_arrival_time))
            {
                $lead->first_arrival_time = time();
            }
            $lead->feedback_comment = json_encode($feedbackData);
            $lead->update();


            $table = "{$this->db}.leads_in";
            $this->InsertLeadsLog($table,$lead,$this->resource->id,"Feedback");
            $this->updateCases($table,$lead);


            if( $dispatchFeedback->save() ){
                $response = ["success" => true, "status" => 200, "data" => "Feedback added successfully."];
            }
        }

        return $response;
    }
    */


    function arrival_feedback(Request $request)
    {
        return $this->add_feedback($request, 'arrival');
    }

    function final_feedback(Request $request)
    {
        return $this->add_feedback($request, "final");
    }

    function add_feedback($request, $feedback_type)
    {
        $response = ["success"=>false, "status" => 200, "message" => "Error! some thing went wrong"];

        if( ! $request->filled('dispatch_id') ){
            return ["success" => false, "status" => 200, "message" => "provide lead_id parameter"];
        }

        if( ! $request->filled('device_datetime') ) {
            return ["success" => false, "status" => 200, "message" => "provide device_datetime parameter"];
        }

        $caseDispatch = CaseDispatch::find($request->dispatch_id);

        if(isset($caseDispatch))
        {
            if($feedback_type == 'arrival')
            {
                if ((int)$caseDispatch->arrival_time > 0) {
                    return ["success" => false, "status" => 200, "data" => "Arrival Feedback already given"];
                }
            }

            $DispatchFeedback_counts = DispatchFeedback::where('case_dispatch_id', $request->dispatch_id)->where('source', 'app')->count();
            if($feedback_type == 'arrival' && $DispatchFeedback_counts == 1) {
                return ["success" => false, "status" => 200, "data" => "Arrival Feedback already given"];
            }
            if($feedback_type == 'final' && $DispatchFeedback_counts > 1) {
                return ["success" => false, "status" => 200, "data" => "Final Feedback already given"];
            }

            $lead = Lead::find($caseDispatch->lead_id);

            if($feedback_type == 'arrival') {
                $caseDispatch->arrival_time = time();
                $caseDispatch->arrival_time = time();
                $caseDispatch->arrival_time_device = strtotime($request->device_datetime);
                $caseDispatch->feedback_source = 'app';
            }

            if($caseDispatch->feedback != '') {
                $feedbackData = json_decode($caseDispatch->feedback, true);
            }

            $feedbackData[] = [
                "feedback" =>$request->message,
                "reopen_count"=>$lead->reopen_count,
                "feedback_time" =>time(),
                "feedback_by" => $this->resource->id,
                "feedback_type" => ucfirst($feedback_type),
                "lat" => $request->lat,
                "long" => $request->long,
                "feedback_source" => 'app'

            ];

            $caseDispatch->feedback = json_encode($feedbackData);
            $caseDispatch->feedback_time = time();
            $caseDispatch->feedback_by = $this->resource->id;
            $caseDispatch->save();

            $caseDispatch->id;
            $dispatchFeedback = new DispatchFeedback();

            $dispatchFeedback->lead_id              = $lead->lead_id;
            $dispatchFeedback->case_dispatch_id     = $caseDispatch->id;
            $dispatchFeedback->arrival_time         = time();
            $dispatchFeedback->arrival_time_device  = strtotime($request->device_datetime);
            $dispatchFeedback->feedback             = $request->message;
            $dispatchFeedback->created_at           = time();
            $dispatchFeedback->created_by           = $this->resource->id;
            $dispatchFeedback->created_by_name      = $this->resource->resource_name;
            $dispatchFeedback->source               = 'app';
            $dispatchFeedback->feedback_type        =  ucfirst($feedback_type);
            $dispatchFeedback->lat                  =  $request->lat;
            $dispatchFeedback->long                 =  $request->long;

            if(empty($lead->first_arrival_time))
            {
                $lead->first_arrival_time = time();
            }
            $lead->feedback_comment = json_encode($feedbackData);
            $lead->case_status = 'feedback';
	        $lead->update();


            $table = "{$this->db}.leads_in";
            $this->InsertLeadsLog($table,$lead,$this->resource->id,"Feedback");
            $this->updateCases($table,$lead);


            if( $dispatchFeedback->save() ){
                $response = ["success" => true, "status" => 200, "data" => "Feedback added successfully."];
            }
        }

        return $response;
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
                              log_source = 'mobile_app',
                              log_action = '".$type."',
                              log_time_id = ".time().",
                              log_created_by = '".$user_id."'";
//            echo $final_query;exit;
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

}
