<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\EscalationMatrix;
use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\Region;
use App\Models\Status;

use App\Models\TransferHistory;
use Auth;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\User;
use DateTime;

class TicketResolutionController  extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:complaintListing');
    }

    public function index(Request $request)
    {
        $checkRole = $this->checkRole($request); //auditor
        $page_title = "Ticket Resolution Report";
        if (isSuperAdmin() || $checkRole == 'auditor') {
        }
        $ticket_type    = TicketType::where('is_active', 'Y')->get();
        $region         = Region::where('is_active', 'Y')->get();
        $status         = Status::where('active', 'Y')->get();
        return view('ticket_resolution.index', compact('page_title', 'checkRole', 'ticket_type', 'region', 'status'));
    }

    public function ajaxComplaintData(Request $request)
    {
        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $complaint_status = $request['complaint_status'];
        $complaint_type = $request['complaint_type'];
        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        $levelType = $request['levelType'];
        $ticket_flow = $request['ticket_flow'];
        $escalation_level   = -1;
        $status             = "";
        $call_cate          = "";
        $breached           = "";
        $un_breached        = "";

        if($levelType == "escalation_level_0"){

            $escalation_level   = 0;

        }elseif($levelType == "escalation_level_1"){

            $escalation_level   = 1;

        }elseif($levelType == "escalation_level_2"){

            $escalation_level   = 2;

        }elseif($levelType == "reopen"){

            $status     = "Re-Open";

        }elseif($levelType == "complaint_against_poc"){

            $call_cate  = "Complaint Against POC";

        }elseif($levelType == "tat_breached_counts"){

            $breached  = 1814400;

        }elseif($levelType == "tat_unbreached_counts"){

            $un_breached  = 1814400;

        }
        
        
        
        if ($request->export == "1") {
            $complaints = Ticket::selectRAW('tickets.*, leads_in.cli')
                ->orderBy('tickets.time_id', 'desc');
        } else {
            $complaints = Ticket::selectRAW('tickets.*, leads_in.cli')
                ->orderBy('tickets.time_id', 'desc');
        }

        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if ($is_superadmin == 1) {
            // do nothing
        } else {
            if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
                // do nothing
            }else if (in_array('Sensitive', $roles)) {
                $assigned_regions = [];
                $complaints->where('tickets.priority_name', 'Sensitive');
                $role_sensitive_data  = DB::table('city_school.role_sensitive_escalation')->whereRaw("find_in_set(".Auth::user()->id.",user_ids)")->get();  
                if($role_sensitive_data){
                    foreach($role_sensitive_data as $row){
                        $assigned_regions[] =  $row->region_id;
                    }
                }
                
                $complaints->whereIn('tickets.region_id',$assigned_regions);
                
            } else {
                $complaints->where(function ($q) {
                    return $q->where('tickets.priority_name', '<>',  'Sensitive')
                        ->orWhereNull('tickets.priority_name');
                });
            }
        }

        if (!empty($id)) {
            $complaints->where('tickets.id', $id);

            // user is not super admin, in case of search by ID role based ticket will be searched
            if ($is_superadmin == 1) {
                // do nothing
            } else { 
                if (!empty($campus) && count($campus) > 0) {
                    $complaints->whereIn('tickets.campus_id', $campus);
                } else {
                    $assigned_campus_ids = [];
                    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                        $assigned_campus_ids[] = $value->id;
                    }
                    $complaints->whereIn('tickets.campus_id', $assigned_campus_ids);
                }
            }
                
        } else {


            if (!empty($date_from)) {
                
                $complaints->where('tickets.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $complaints->where('tickets.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $complaints->where('tickets.contact_number', $phone_number);
            }
            if (!empty($complaint_status)) {
                $complaints->where('tickets.status', $complaint_status);
            }
            if (!empty($complaint_type)) {
                $complaints->where('tickets.type_id', $complaint_type);
            }
            if (!empty($region)) {
                $complaints->where('tickets.region_id', $region);
            }
            if($escalation_level >= 0){
                
                $complaints->where('tickets.escalation_level', $escalation_level);
            }
            if(!empty($status)){
                $complaints->where("tickets.reopened_status_modified_at", "<>", "");
            }
            if($call_cate != ""){
                
                $complaints->where('tickets.call_cate', $call_cate);
            }
            if($breached != ""){
                
                $complaints->where('tickets.resolved_duration', ">", $breached);
            }
            if($un_breached != ""){
                
                $complaints->where('tickets.resolved_duration', "<=", $un_breached);
            }
            if(!empty($ticket_flow) && $ticket_flow != 'all'){
                $complaints->where('ticket_flow', $ticket_flow);
            }
            if (!empty($campus) && count($campus) > 0) {
                $complaints->whereIn('tickets.campus_id', $campus);
            } else {
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $complaints->whereIn('tickets.campus_id', $assigned_campus_ids);
            }
        }
        $complaints->where("tickets.channel_type", "CRM");
        $complaints->where("tickets.openstatus_modified_at", "<>", "");
        $complaints->join('leads_in', 'leads_in.lead_id', '=', 'tickets.lead_id');
        if ($request->export == "1") {

            $data =  $complaints->get();
            return $data;
        }
        // dd($complaints->get());
        // DB::enableQueryLog();
        // $complaints->get();
        // dd(DB::getQueryLog());
    
        return DataTables::of($complaints)

            ->editColumn('time_id', function ($complaints) {
                if ($complaints->time_id > 0)
                    return date("Y-m-d H:i", $complaints->time_id);
                else
                    return '-';
            })
            ->editColumn('updated_at', function ($complaints) {
                if ($complaints->updated_at > 0)
                    return date("Y-m-d H:i", $complaints->updated_at);
                else
                    return '-';
            })
            ->editColumn('created_by_name', function ($complaints) {
                
                $created_by_name    = ($complaints->created_by_name!="")? $complaints->created_by_name: "-";

                return $created_by_name;
            })
            ->editColumn('openstatus_modified_at', function ($complaints) {
                if ($complaints->openstatus_modified_at > 0)
                    return date("Y-m-d H:i", $complaints->openstatus_modified_at);
                else
                    return '-';
                
            })
            ->addColumn('action_time_difference', function ($complaints) { 
                if ($complaints->first_status_change_duration > 0){

                    $init = $complaints->first_status_change_duration;
                    $hours = floor($init / 3600);
                    $minutes = floor(($init / 60) % 60);
                    $seconds = $init % 60;
                    return $hours.":".$minutes.":".$seconds;
                  
                }
                else{

                    return '-';
                }
            })
            ->editColumn('resolved_status_modified_at', function ($complaints) {
                if ($complaints->resolved_status_modified_at > 0)
                    return date("Y-m-d H:i", $complaints->resolved_status_modified_at);
                else
                    return '-';
            })
            ->editColumn('city', function ($complaints) {
                if ($complaints->city != "")
                    return  $complaints->city;
                else
                    return '-';
            })
            ->addColumn('open_resolved_time_difference', function ($complaints) {

                if ($complaints->resolved_duration > 0 and $complaints->resolved_status_modified_at > 0){

                    $init = $complaints->resolved_duration;
                    $hours = floor($init / 3600);
                    $minutes = floor(($init / 60) % 60);
                    $seconds = $init % 60;
                    return $hours.":".$minutes.":".$seconds;
                }
                else{

                    return '-';
                }
                
            })
            ->addColumn('status', function ($complaints) {
                return ucfirst($complaints->status);
            })
            ->rawColumns(['status', 'action_time_difference', 'open_resolved_time_difference'])
            ->make(TRUE);
    }
    public function exportReport(Request $request)
    {
        $date1_ts = strtotime($request->date_from);
        $date2_ts = strtotime($request->date_to);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);
        $MaxExportdays = 93;
        if ($exct_diff > $MaxExportdays) {
            flash('You cannot Export more than ' . $MaxExportdays . ' days data.', "danger", "error");
            return back();
        }
        $request->request->add(['export' => '1']);

        $colsNames = [

            'id' => "Ticket ID#",
            'lead_id' => "Lead ID#",
            'time_id' => "Entry Date",
            'updated_at' => "Updated At",
            'updated_by_name' => 'Updated By',
            'created_by_name' => "Created By",
            'status' => "Status",
            'openstatus_modified_at' => "Date of Status Changed From Open State",
            'action_time_difference' => "Total Time it Took to Change the Status (Hrs)",
            'resolved_status_modified_at' => "Date of Status Changed To Resolved Open State",
            'open_resolved_time_difference' => "Total Time it Took to Change the Status to Resolve Statis (Hrs)",
            'escalation_level' => "Escalation Level",
        ];

        $rows = $this->ajaxComplaintData($request);
        $tmpFile = storage_path() . '/download-' . microtime() . '.csv';
        $fp = fopen($tmpFile, 'w');

        $headers = [];

        foreach ($colsNames as $key => $val) {
            $headers[] = $val;
        }
        fputcsv($fp, $headers);

        foreach ($rows as $row) {
            $data = [];

            foreach ($colsNames as $colKey => $colVal) {
                $val = $row->$colKey;
                switch ($colKey) {
                    case "time_id":
                        $val = ($val != "" ? date("d-m-Y H:i:s", $val) : "-");
                        break;

                    case "updated_at":
                        $val = ($val != "" ? date("d-m-Y H:i:s", $val) : "-");
                        break;

                    case "openstatus_modified_at":
                        $val = ($val != "" ? date("d-m-Y H:i:s", $val) : "-");
                        break;
                    case "resolved_status_modified_at":
                        $val = ($val != "" ? date("d-m-Y H:i:s", $val) : "-");
                        break;

                    case "action_time_difference":
                        if($row->openstatus_modified_at > 0 && $row->time_id > 0){
                            $val = round(($row->openstatus_modified_at - $row->time_id)/3600, 1);
                        }else{
                            $val   = "-";
                        }
                        
                        break; 
                    case "open_resolved_time_difference":
                        if($row->resolved_status_modified_at > 0 && $row->time_id > 0){
                            $val = round(($row->resolved_status_modified_at - $row->time_id)/3600, 1);
                        }else{
                            $val   = "-";
                        }
                        
                        break; 
                }

                $data[] = $val;
            }

            fputcsv($fp, $data);
        }

        fclose($fp);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="Ticket_Resolution_Report.csv"');
        echo file_get_contents($tmpFile);

        unlink($tmpFile);
    }

    private function checkRole($request)
    {
        $user_roles = $request->user()->roles;
        return $user_roles[0]->slug;
    }

    public function GetTime()
    {
        return json_encode(date('d-m-Y h:i a', time()));
    }

    public function getCounts(Request $request)
    {
        
        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $complaint_status = $request['complaint_status'];
        $complaint_type = $request['complaint_type'];
        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        $ticket_flow = $request['ticket_flow'];


        $counts = DB::table('tickets')
            ->select(DB::raw('sum(if(escalation_level = 0, 1, 0)) as level_zero_counts, sum(if(escalation_level = 1, 1, 0)) as level_one_counts, sum(if(escalation_level = 2, 1, 0)) as level_two_counts, sum(if(reopened_status_modified_at != "", 1, 0)) as reopen_counts, sum(if(channel_type = "CRM", 1, 0)) as agents_counts, sum(if(call_cate = "Complaint Against POC", 1, 0)) as complaint_against_poc, sum(if(resolved_duration > 1814400, 1, 0)) as tat_breached_counts, sum(if(resolved_duration <= 1814400, 1, 0)) as tat_unbreached_counts'));
        

        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if ($is_superadmin == 1) {
            // do nothing
        } else {
            if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
                // do nothing
            }else if (in_array('Sensitive', $roles)) {
                $assigned_regions = [];
                $counts->where('tickets.priority_name', 'Sensitive');
                $role_sensitive_data  = DB::table('city_school.role_sensitive_escalation')->whereRaw("find_in_set(".Auth::user()->id.",user_ids)")->get();  
                if($role_sensitive_data){
                    foreach($role_sensitive_data as $row){
                        $assigned_regions[] =  $row->region_id;
                    }
                }
                
                $counts->whereIn('tickets.region_id',$assigned_regions);
                
            } else {
                $counts->where(function ($q) {
                    return $q->where('tickets.priority_name', '<>',  'Sensitive')
                        ->orWhereNull('tickets.priority_name');
                });
            }
        }

        if (!empty($id)) {
            $counts->where('tickets.id', $id);

            // user is not super admin, in case of search by ID role based ticket will be searched
            if ($is_superadmin == 1) {
                // do nothing
            } else { 
                if (!empty($campus) && count($campus) > 0) {
                    $counts->whereIn('tickets.campus_id', $campus);
                } else {
                    $assigned_campus_ids = [];
                    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                        $assigned_campus_ids[] = $value->id;
                    }
                    $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
                }
            }
                
        } else {

            if (!empty($date_from)) {
                $counts->where('tickets.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $counts->where('tickets.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $counts->where('tickets.contact_number', $phone_number);
            }
            if (!empty($complaint_status)) {
                $counts->where('tickets.status', $complaint_status);
            }
            if (!empty($complaint_type)) {
                $counts->where('tickets.type_id', $complaint_type);
            }
            if (!empty($region)) {
                $counts->where('tickets.region_id', $region);
            }
            if (!empty($campus) && count($campus) > 0) {
                $counts->whereIn('tickets.campus_id', $campus);
            } else {
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
            }
            if(!empty($ticket_flow) && $ticket_flow != 'all'){
                $counts->where('ticket_flow', $ticket_flow);
            }
        }
        $counts->where("tickets.openstatus_modified_at", "<>", "");
        $counts->where("tickets.channel_type", "CRM");
        $cData      = $counts->get();
        // DB::enableQueryLog();
        // $counts->get();
        // dd(DB::getQueryLog());
        // dd($counts->get());
        ## prepare html for all status wise count
        $escalation_wise_count = $this->prepareHtmlForStatusCount($cData);
        
        return ['escalation_wise_count' => $escalation_wise_count];
    }

    private function prepareHtmlForStatusCount($data)
    {
        
        $bg_array = [
            'rgb(83, 129, 59);',
            'rgb(0, 176, 80);',
            'rgb(255, 204, 204);',
            'rgb(255, 255, 0);',
            'rgb(46, 116, 181);',
            'rgb(255, 0, 0);',
            'rgb(174, 170, 170);',
            '#64E572',
            '#FF9655',
            '#6AF9C4',
            '#50B432',
            '#ED561B',
            '#75df60',
            '#b24ee5',
        ];

        $prepare_loop = [];
        if (count($data) > 0) {
            
            foreach ($data as $key => $d) {
                $prepare_loop["escalation_level_0"]     = ($d->level_zero_counts > 0)? $d->level_zero_counts: 0;
                $prepare_loop["escalation_level_1"]     = ($d->level_one_counts > 0)? $d->level_one_counts:0;
                $prepare_loop["escalation_level_2"]     = ($d->level_two_counts > 0)?$d->level_two_counts:0;
                $prepare_loop["total_counts"]           = ($d->level_zero_counts)+($d->level_one_counts)+($d->level_two_counts);
                $prepare_loop["reopen"]                 = ($d->reopen_counts > 0)?$d->reopen_counts:0;
                $prepare_loop["created_by_agents"]      = ($d->agents_counts > 0)?$d->agents_counts:0;
                $prepare_loop["complaint_against_poc"]  = ($d->complaint_against_poc > 0)?$d->complaint_against_poc:0;
                $prepare_loop["tat_breached_counts"]  = ($d->tat_breached_counts > 0)?$d->tat_breached_counts:0;
                $prepare_loop["tat_unbreached_counts"]  = ($d->tat_unbreached_counts > 0)?$d->tat_unbreached_counts:0;
            }
        }
        
        $html = '';
        $bg_color_key   = 0;
        foreach ($prepare_loop as $key => $counts) {
            
            $html .= '<div class="col-lg-2 col-xs-6 d-t-tickets-w2 count-widget" data-leveType="'.$key.'">
            <div class="small-box bg-aqua">
            <div class="inner loeader-align background-color' . $bg_color_key++ . '">
            <h3 id="closed" class="dashboard_boxes"> ' . $counts . ' </h3>
            <p class="d-t-font-size">' . ucwords(str_replace("_", " ",$key)) . '</p>
            </div>
            </div>
            </div>';

        }
        
        return $html;
    }

    public function escalationLevelCounts(Request $request){
        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $complaint_status = $request['complaint_status'];
        $complaint_type = $request['complaint_type'];
        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        $ticket_flow = $request['ticket_flow'];


        $counts = DB::table('tickets')
            ->select(DB::raw('sum(if(escalation_level = 0, 1, 0)) as escalation_level_0, sum(if(escalation_level = 1, 1, 0)) as escalation_level_1, sum(if(escalation_level = 2, 1, 0)) as escalation_level_2'));
        

        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if ($is_superadmin == 1) {
            // do nothing
        } else {
            if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
                // do nothing
            }else if (in_array('Sensitive', $roles)) {
                $assigned_regions = [];
                $counts->where('tickets.priority_name', 'Sensitive');
                $role_sensitive_data  = DB::table('city_school.role_sensitive_escalation')->whereRaw("find_in_set(".Auth::user()->id.",user_ids)")->get();  
                if($role_sensitive_data){
                    foreach($role_sensitive_data as $row){
                        $assigned_regions[] =  $row->region_id;
                    }
                }
                
                $counts->whereIn('tickets.region_id',$assigned_regions);
                
            } else {
                $counts->where(function ($q) {
                    return $q->where('tickets.priority_name', '<>',  'Sensitive')
                        ->orWhereNull('tickets.priority_name');
                });
            }
        }

        if (!empty($id)) {
            $counts->where('tickets.id', $id);

            // user is not super admin, in case of search by ID role based ticket will be searched
            if ($is_superadmin == 1) {
                // do nothing
            } else { 
                if (!empty($campus) && count($campus) > 0) {
                    $counts->whereIn('tickets.campus_id', $campus);
                } else {
                    $assigned_campus_ids = [];
                    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                        $assigned_campus_ids[] = $value->id;
                    }
                    $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
                }
            }
                
        } else {

            if (!empty($date_from)) {
                $counts->where('tickets.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $counts->where('tickets.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $counts->where('tickets.contact_number', $phone_number);
            }
            if (!empty($complaint_status)) {
                $counts->where('tickets.status', $complaint_status);
            }
            if (!empty($complaint_type)) {
                $counts->where('tickets.type_id', $complaint_type);
            }
            if (!empty($region)) {
                $counts->where('tickets.region_id', $region);
            }
            if (!empty($campus) && count($campus) > 0) {
                $counts->whereIn('tickets.campus_id', $campus);
            } else {
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
            }
            if(!empty($ticket_flow) && $ticket_flow != 'all'){
                $counts->where('ticket_flow', $ticket_flow);
            }
        }
        $counts->where("tickets.openstatus_modified_at", "<>", "");
        $counts->where("tickets.channel_type", "CRM");
        $cData      = $counts->get();
      
        // DB::enableQueryLog();
        // $counts->get();
        // dd(DB::getQueryLog());
        // dd($counts->get());
        ## prepare html for all status wise count
        $colors =  [
            '#00ff00',
            '#ffff00',
            '#ff0000',
       ];
        $data = array();
        $count = 0;
        foreach ($cData as $row) {
            foreach($row as $escalation_type=>$escalation_count){
            
                $name = $escalation_type;
                if ($name == "") {
                    $name = 'Empty';
                }
                $data[] = array('name' =>ucwords(str_replace("_", " ",$name)), 'y' => intval($escalation_count), 'color' => $colors[$count]);
                $count++;
            } 
        }
        
        return json_encode($data);
    }

    public function breachUnbreachCounts(Request $request){

        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $complaint_status = $request['complaint_status'];
        $complaint_type = $request['complaint_type'];
        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        $ticket_flow = $request['ticket_flow'];

        $counts = DB::table('tickets')
            ->select(DB::raw('sum(if(resolved_duration > 1814400, 1, 0)) as tat_breached, sum(if(resolved_duration <= 1814400, 1, 0)) as tat_unbreached'));
        

        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if ($is_superadmin == 1) {
            // do nothing
        } else {
            if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
                // do nothing
            }else if (in_array('Sensitive', $roles)) {
                $assigned_regions = [];
                $counts->where('tickets.priority_name', 'Sensitive');
                $role_sensitive_data  = DB::table('city_school.role_sensitive_escalation')->whereRaw("find_in_set(".Auth::user()->id.",user_ids)")->get();  
                if($role_sensitive_data){
                    foreach($role_sensitive_data as $row){
                        $assigned_regions[] =  $row->region_id;
                    }
                }
                
                $counts->whereIn('tickets.region_id',$assigned_regions);
                
            } else {
                $counts->where(function ($q) {
                    return $q->where('tickets.priority_name', '<>',  'Sensitive')
                        ->orWhereNull('tickets.priority_name');
                });
            }
        }

        if (!empty($id)) {
            $counts->where('tickets.id', $id);

            // user is not super admin, in case of search by ID role based ticket will be searched
            if ($is_superadmin == 1) {
                // do nothing
            } else { 
                if (!empty($campus) && count($campus) > 0) {
                    $counts->whereIn('tickets.campus_id', $campus);
                } else {
                    $assigned_campus_ids = [];
                    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                        $assigned_campus_ids[] = $value->id;
                    }
                    $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
                }
            }
                
        } else {

            if (!empty($date_from)) {
                $counts->where('tickets.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $counts->where('tickets.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $counts->where('tickets.contact_number', $phone_number);
            }
            if (!empty($complaint_status)) {
                $counts->where('tickets.status', $complaint_status);
            }
            if (!empty($complaint_type)) {
                $counts->where('tickets.type_id', $complaint_type);
            }
            if (!empty($region)) {
                $counts->where('tickets.region_id', $region);
            }
            if (!empty($campus) && count($campus) > 0) {
                $counts->whereIn('tickets.campus_id', $campus);
            } else {
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
            }
            if(!empty($ticket_flow) && $ticket_flow != 'all'){
                $counts->where('ticket_flow', $ticket_flow);
            }
        }
        $counts->where("tickets.resolved_duration", "<>", "");
        $counts->where("tickets.channel_type", "CRM");
        $cData      = $counts->get();
        // DB::enableQueryLog();
        // $counts->get();
        // dd(DB::getQueryLog());
        // dd($counts->get());
        ## prepare html for all status wise count
       $colors =  [
            '#ff0000',
            '#00ff00'
       ];
        $data = array();
        $count =0;
        foreach ($cData as $key=> $row) {
            foreach($row as $escalation_type=>$escalation_count){
                $name = $escalation_type;
                if ($name == "") {
                    $name = 'Empty';
                }
                
                $data[] = array('name' =>ucwords(str_replace("_", " ",$name)), 'y' => intval($escalation_count) , 'color' => $colors[$count]);
                $count++;
            } 
            
        }
        
        return json_encode($data);

    }

    public function getPocRegionCounts(Request $request){

        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $complaint_status = $request['complaint_status'];
        $complaint_type = $request['complaint_type'];
        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        $ticket_flow = $request['ticket_flow'];

        $counts = DB::table('tickets')
            ->select(DB::raw('sum(if(tickets.call_cate = "Complaint Against POC", 1, 0)) as complaint_against_poc, sum(if(tickets.call_cate != "Complaint Against POC", 1, 0)) as other_tickets, region'));
        
        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if ($is_superadmin == 1) {
            // do nothing
        } else {
            if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
                // do nothing
            }else if (in_array('Sensitive', $roles)) {
                $assigned_regions = [];
                $counts->where('tickets.priority_name', 'Sensitive');
                $role_sensitive_data  = DB::table('city_school.role_sensitive_escalation')->whereRaw("find_in_set(".Auth::user()->id.",user_ids)")->get();  
                if($role_sensitive_data){
                    foreach($role_sensitive_data as $row){
                        $assigned_regions[] =  $row->region_id;
                    }
                }
                
                $counts->whereIn('tickets.region_id',$assigned_regions);
                
            } else {
                $counts->where(function ($q) {
                    return $q->where('tickets.priority_name', '<>',  'Sensitive')
                        ->orWhereNull('tickets.priority_name');
                });
            }
        }

        if (!empty($id)) {
            $counts->where('tickets.id', $id);

            // user is not super admin, in case of search by ID role based ticket will be searched
            if ($is_superadmin == 1) {
                // do nothing
            } else { 
                if (!empty($campus) && count($campus) > 0) {
                    $counts->whereIn('tickets.campus_id', $campus);
                } else {
                    $assigned_campus_ids = [];
                    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                        $assigned_campus_ids[] = $value->id;
                    }
                    $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
                }
            }
                
        } else {

            if (!empty($date_from)) {
                $counts->where('tickets.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $counts->where('tickets.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $counts->where('tickets.contact_number', $phone_number);
            }
            if (!empty($complaint_status)) {
                $counts->where('tickets.status', $complaint_status);
            }
            if (!empty($complaint_type)) {
                $counts->where('tickets.type_id', $complaint_type);
            }
            if (!empty($region)) {
                $counts->where('tickets.region_id', $region);
            }
            if (!empty($campus) && count($campus) > 0) {
                $counts->whereIn('tickets.campus_id', $campus);
            } else {
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $counts->whereIn('tickets.campus_id', $assigned_campus_ids);
            }
            if(!empty($ticket_flow) && $ticket_flow != 'all'){
                $counts->where('ticket_flow', $ticket_flow);
            }
        }
        $counts->where("tickets.resolved_duration", "<>", "");
        $counts->where("tickets.channel_type", "CRM");
        $cData = $counts->groupBy('tickets.region')->get();

        // DB::enableQueryLog();
        // $counts->get();
        // dd(DB::getQueryLog());
        // dd($counts->get());
      
        $regions                = array();
        $complaint_agaisnt_poc  = array();
        $other_tickets          = array();

        foreach ($cData as $key=>$row) {

            $regions[] = array(ucwords($row->region));
            $complaint_agaisnt_poc[]    = intval($row->complaint_against_poc);
            $other_tickets[]            = intval($row->other_tickets);
            

        }
        $data[] = array('name' => 'Complaint Against POC', 'data'=>$complaint_agaisnt_poc);
        $data[] = array('name' => 'Other Tickets', 'data'=>$other_tickets);
      
        echo json_encode([
            'regions' => $regions,
            'data' => $data,
        ]);
        die();
    }
    
}
