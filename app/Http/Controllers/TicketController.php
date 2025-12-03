<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\EscalationMatrix;
use App\Models\EscalationMatrixInternal;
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
use Illuminate\Support\Str;

class TicketController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:complaintListing');
    }

    public function index(Request $request)
    {
        $checkRole = $this->checkRole($request); //auditor
        $page_title = "Ticket Listing";
        if (isSuperAdmin() || $checkRole == 'auditor') {
        }
        $ticket_type    = TicketType::where('is_active', 'Y')->get();
        $region         = Region::where('is_active', 'Y')->get();
        $status         = Status::where('active', 'Y')->get();
        $cities                            = $this->getArrayData('city_school.cities','Associative',array('id','name'),array('active =' => 'Y' ));
        //$call_categories                   = $this->getArrayData('city_school.call_categories','Associative',array('id','name'),array('active =' => 'Y' ,'type =' => 'Ticket' ));
        $priorities                        = $this->getArrayData('city_school.priorities','Associative',array('id','name'),array('is_active =' => 'Y' ));
        return view('tickets.index', compact('page_title', 'checkRole', 'ticket_type', 'region', 'status','cities','priorities'));
    }

    public function ajaxComplaintData(Request $request)
    {
        // echo '<pre>';
        // print_r($request->all());
        // exit;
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
        $call_cate_id = $request['call_cate'];
        $sub_category = $request['sub_category'];
        $priority_id = $request['priority_name'];
        $city_id = $request['city'];
        // if (isSuperAdmin()) {
        ## admin listing all tickets
        if ($request->export == "1") {
            $complaints = Ticket::selectRAW('tickets.*, leads_in.cli')
                ->orderBy('tickets.time_id', 'desc');
        } else {
            $complaints = Ticket::selectRAW('tickets.*, leads_in.cli')
                ->orderBy('tickets.time_id', 'desc');
        }
        // } else {
        //     ## user assigned reasons ids
        //     $reasons_ids_assigned = getUserAssignedReasons($user_id);
        //     if ($request->export == "1") {
        //         $complaints = Ticket::select('tickets.*','leads_in.call_type as call_type')
        //             ->whereIn('tickets.reason_id', $reasons_ids_assigned)
        //             ->orderBy('tickets.time_id', 'desc');
        //     }else{
        //         $complaints = Ticket::select('*')
        //             ->whereIn('tickets.reason_id', $reasons_ids_assigned)
        //             ->orderBy('tickets.time_id', 'desc');
        //     }
        // }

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
                // $complaints->where('tickets.priority_name', '<>' ,  'Sensitive');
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
            if (!empty($call_cate_id)) {
                $complaints->where('tickets.call_cate_id', $call_cate_id);
            }
            if (!empty($call_cate_id)) {
                $complaints->where('tickets.call_cate_id', $call_cate_id);
            }
            if (!empty($sub_category)) {
                $complaints->where('tickets.sub_cat_id', $sub_category);
            }
            if (!empty($priority_id)) {
                $complaints->where('tickets.priority_id', $priority_id);
            }
            if (!empty($city_id)) {
                $complaints->where('tickets.city_id', $city_id);
            }
            if (!empty($ticket_flow) && $ticket_flow != 'all') {
                $complaints->where('tickets.ticket_flow', $ticket_flow);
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
        #hide Sensitive priority
        // $complaints->whereNotIn('tickets.priority_id', [7]);

        $complaints->join('leads_in', 'leads_in.lead_id', '=', 'tickets.lead_id');
        if ($request->export == "1") {

            $data =  $complaints->get();
            return $data;
        }
        //DB::enableQueryLog();
        //$complaints->get();
        //dd(DB::getQueryLog());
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
            ->editColumn('parent_type', function ($complaints) {
                $parent_type = ($complaints->parent_type != '' ?  $complaints->parent_type : '-');

                return $parent_type;
            })
            ->editColumn('email', function ($complaints) {
                $email = ($complaints->email != '' ?  $complaints->email : '-');

                return $email;
            })
            ->editColumn('age', function ($complaints) {
                $age = ($complaints->age != '' ?  $complaints->age : '-');

                return $age;
            })
            ->editColumn('ticket_flow', function ($complaints) {
                $ticket_flow = ($complaints->ticket_flow != '' ?  ucfirst($complaints->ticket_flow) : '-');

                return $ticket_flow;
            })
            ->editColumn('ro_departments', function ($complaints) {
                $ro_departments = ($complaints->ro_departments != '' ?  $complaints->ro_departments : '-');

                return $ro_departments;
            })
            ->addColumn('cro_comments', function ($complaints) {
                $cro_comments = ($complaints->cro_comments != '' ?  $complaints->cro_comments : '-');
                $cro_comments = trim(preg_replace('/[^\w\s]/', '', $cro_comments));
                $cro_comments = Str::words($cro_comments, 4);
                if(str_word_count($cro_comments) >= 4){
                    $cro = '<div class="first'.$complaints->id.'">'.$cro_comments.'</div>
                    <a href="#'.$complaints->id.'" class="btn btn-info read-more" data-id="'.$complaints->id.'" data-toggle="collapse">Read More...</a>
                    <div id="'.$complaints->id.'" class="collapse">
                        '.$complaints->cro_comments.'
                    </div>';
                    return $cro;
                }else{
                    return $cro_comments;
                }
            })

            ->addColumn('actions', function ($complaints) {
                if (Auth::user()->can('view_complaint'))
                    $btn = "<button class='btn btn-primary btn-xs edit_ticket' id='edit_ticket' data-route='" . route('complaints.view', ['id' => $complaints->id]) . "' ><i class='fa fa-edit' title='Edit'></i></button>";
                else
                    $btn = '';
                // $btn .= " <button class='btn btn-info btn-xs'><i class='fa fa-eye' title='View'></i></button>";
                return $btn;
            })
            ->addColumn('status', function ($complaints) {
                return ucfirst($complaints->status);
            })
            ->rawColumns(['actions', 'status', 'channel_type', 'call_type','cro_comments'])
            ->make(TRUE);
    }
    public function exportReport(Request $request)
    {
        // echo '<pre>';
        // print_r($request->all());
        // exit;

        $date1_ts = strtotime($request->date_from);
        $date2_ts = strtotime($request->date_to);
        $ticket_flow = $request['ticket_flow'];

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);
        $MaxExportdays = 93;
        if ($exct_diff > $MaxExportdays) {
            flash('You cannot Export more than ' . $MaxExportdays . ' days data.', "danger", "error");
            return back();
        }
        $request->request->add(['export' => '1']);

        $colsNames = $this->setColumns($ticket_flow);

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
                        $val = ($val != "" ? date("m-d-Y H:i:s", $val) : "-");
                        break;
                    case "updated_at":
                        $val = ($val != "" ? date("m-d-Y H:i:s", $val) : "-");
                        break;
                }

                $data[] = $val;
            }

            fputcsv($fp, $data);
        }

        fclose($fp);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="Ticket_Report.csv"');
        echo file_get_contents($tmpFile);

        unlink($tmpFile);
    }

    public function ComplaintData(Request $request, $id)
    {
        $ticket = Ticket::find($id);
        $page_title = 'Ticket#: ' . $ticket->id;
        $meta_title = 'Ticket#' . $ticket->id;
        $notes = '';
        $role_name = Auth::user()->roles()->pluck('title')[0];
        $region = [];

        if (!isSuperAdmin()) {
            $assig_region =  getUserAssignedRegion(Auth::id());


            if (!empty($assig_region)) {
                foreach ($assig_region as $key => $value) {
                    $region[] =  $value->id;
                }
            }
            if (!in_array($ticket->region_id, $region)) {
                return redirect()->back();
            }
        }
        return view('tickets.view', compact('page_title', 'ticket', 'notes', 'meta_title', 'role_name'));
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $user_emails = [];
        // DB::enableQueryLog(); // Enable query log
        $user = Auth::getUser();
        $user_id = $user->id;
        $username = $user->first_name . " " . $user->last_name;

        $complaint_id = $request->complaint_id;
        $created_at = time();
        $agent_notes = $request->agent_notes;
        $complaint_status = $request->complaint_status;
        $feedback_status = $request->feedback_status;
        $ticket_flow = $request->ticket_flow;

        # check if lead found or not
        $lead_data = Ticket::where('id', $complaint_id)->first();
        
        if ($lead_data) {
            $comments = $lead_data->resolution_comments;
            $comments .= "<br><b> Comments posted by</b> : " . $username . ", <b>Status</b> : " . $complaint_status . ", <b> Posted At </b>:" . date('Y-m-d h:i:s', $created_at) . " <br> Comments:" . $agent_notes;
            $time = time();
            ## update complaint data
            $ComplaintData = array(
                'status' => $complaint_status,
                'resolution_comments' => $comments,
                'updated_at' => $time,
                'updated_by_id' => $user_id,
                'updated_by_name' => $username,
            );
            if ($ComplaintData['status'] == 'Re-Open') {
                $ComplaintData['escalation_level'] = 0;
                $ComplaintData['assigned_date'] = $time;
            }
            
            if($lead_data->status == "Open" && $ComplaintData['status'] != $lead_data->status && $lead_data->openstatus_modified_at == null){
                
                $ComplaintData["openstatus_modified_at"]                = time();
                $ComplaintData["openstatus_modified_by_id"]             = $user_id;
                $ComplaintData["openstatus_modified_by_name"]           = $username;
            }

            if($ComplaintData['status'] == 'Re-Open' && $lead_data->reopened_status_modified_at == null){
                $ComplaintData["reopened_status_modified_at"]           = time();
                $ComplaintData["reopened_status_modified_by_id"]        = $user_id;
                $ComplaintData["reopened_status_modified_by_name"]      = $username;
            }
            if($ComplaintData['status'] == 'Resolved' && $lead_data->resolved_status_modified_at == null){
                $ComplaintData["resolved_status_modified_at"]           = time();
                $ComplaintData["resolved_status_modified_by_id"]        = $user_id;
                $ComplaintData["resolved_status_modified_by_name"]      = $username;
            }
            $re = Ticket::where('id', $complaint_id)->update($ComplaintData);

                        // SMS Notification //
            $log_data = DB::table('tickets_log')->where('id', $complaint_id)->pluck('status');
            $log_data_statuses = $log_data->toArray();
            if (!in_array('Closed', $log_data_statuses)) {
                if($ComplaintData['status'] == "Open"){
                    
                    $phoneNo = $lead_data->contact_number;
                    $ticket_id = $lead_data->id;
                    $ticket_type = $lead_data->type;
                    $clientName = "CITY_SCHOOL";
                    $mask = "CITY_SCHOOL";
                    $message = "Dear Customer, your " . $ticket_type .  ' #'  . $ticket_id . " is registered. Please call City School for any further assistance";
                    send_sms($phoneNo, $message, $clientName, $mask);
            
                }
                if($ComplaintData['status'] == "Closed"){
                    
                    $phoneNo = $lead_data->contact_number;
                    $ticket_id = $lead_data->id;
                    $ticket_type = $lead_data->type;
                    $clientName = "CITY_SCHOOL";
                    $mask = "CITY_SCHOOL";
                    $message = "Dear Customer, your " . $ticket_type .  ' #'  . $ticket_id . " has been closed. Thank you for reaching out to City School";
                    send_sms($phoneNo, $message, $clientName, $mask);
            
                }
                if($ComplaintData['status'] == "In Process"){
            
                    $phoneNo = $lead_data->contact_number;
                    $ticket_type = $lead_data->type;
                    $clientName = "CITY_SCHOOL";
                    $mask = "CITY_SCHOOL";
                    $message = "Dear Customer, your " . $ticket_type . " is in process OR forwarded to the concerned. Thank you for reaching out to City School";
                    send_sms($phoneNo, $message, $clientName, $mask);  
            
                }
            }
                        

            // dd($lead_data->escalation_level);
            // $lead_data->escalation_level;
            $lead_data->escalation_level = $lead_data->escalation_level;
            $lead_data->time_id = time();
            $lead_data->status = $request->complaint_status;
            $Complaint_log = InsertTicketLog('tickets', $lead_data, 'complaint_updated');
            $region_id = $lead_data->region_id;
            $campus_id = $lead_data->campus_id;
            $complaint_type = $lead_data->type;
            $complaint_type_id = $lead_data->type_id;
            
            if (isset($lead_data->priority_name) && $lead_data->priority_name == 'Sensitive') {
                
                $users  =  DB::table('city_school.role_sensitive_escalation')
                ->where('region_id',$region_id)
                ->first();
                if($users){
                   
                    $users  = explode(",", $users->user_ids);
                    foreach($users as $userid){
                        $email_user      = DB::table('city_school.users')
                        ->where("id", $userid)
                        ->first();
                        if($email_user){
                            $user_emails[] = $email_user->email;
                        }
                    
                    }
                }else{
                    $user_emails = [];

                }
                ## prepare html for sending emails
                $html_email = $this->prepareTicketEmail($ComplaintData, $lead_data, $agent_notes);
                ## send email entry
                $this->emailEntryTicket($html_email, $user_emails, $lead_data, $ComplaintData);
            } else {
               
                if($lead_data->ticket_flow == 'internal'){
                    ## check user escalation matrix and log emails
                    $escalation_found = EscalationMatrixInternal::where('level', $lead_data->escalation_level)
                        ->whereRaw("find_in_set(" . $region_id . ",region_ids)")
                        ->whereRaw("find_in_set(" . $campus_id . ",campus_ids)")
                        ->where("type_id", $complaint_type_id)
                        ->get();
                }else{
                    ## check user escalation matrix and log emails
                    $escalation_found = EscalationMatrix::where('level', $lead_data->escalation_level)
                        ->whereRaw("find_in_set(" . $region_id . ",region_ids)")
                        ->whereRaw("find_in_set(" . $campus_id . ",campus_ids)")
                        ->where("type_id", $complaint_type_id)
                        ->get();
                }


                    $user_ids="";
                if ($escalation_found->count() > 0) {

                    foreach ($escalation_found as $key => $value) {
                        $user_ids .= ',' . $value->user_ids;
                    }
                    $user_ids = ltrim($user_ids, ',');
                    $user_ids = explode(',', $user_ids);
                    $user_ids = array_unique($user_ids);
                    $users = User::whereIn('id', $user_ids)->get();


                    ## if users found
                    if ($users->count() > 0) {
                        foreach ($users as $user) {
                            $user_emails[] = $user->email;
                        }
                        if ($complaint_status == 'Open' || $complaint_status = 'Closed' || $complaint_status = 'Re-Open') {
                            ## prepare html for sending emails
                            $html_email = $this->prepareTicketEmail($ComplaintData, $lead_data, $agent_notes);
                            ## send email entry
                            $this->emailEntryTicket($html_email, $user_emails, $lead_data, $ComplaintData);
                        }
                    }
                } else {

                    $html_email  = 'No user found in EscalationMatrix';
                    $user_emails = '';
                    $this->EmptyemailEntryTicket($html_email, $user_emails, $lead_data, $ComplaintData);
                }
            }
            ## manage log data
            $tickets_notes = [
                'ticket_id' => $complaint_id,
                'ticket_status' => $complaint_status,
                'ticket_type' => $complaint_type,
                'note' => $agent_notes,
                'created_by' => $user_id,
                'created_by_name' => $username,
                'created_at' => $time,
            ];
            DB::table('ticket_notes')->insert($tickets_notes);

            if ($re) {
                echo json_encode("updated.");
            } else {
                echo json_encode("error.");
            }
        } else {
            echo json_encode("no data found.");
        }
        exit();
    }

    ## prepare email message v    ## save email log
    private function prepareTicketEmail($data, $ticket, $agent_notes)
    {
        if($ticket->ticket_flow == 'internal'){
        $email_message = '<table width="auto" cellpadding="5" cellspacing="0" border="1">
            <tr style="font-family:Verdana, Arial, Helvetica, sans-serif;  font-weight:bold; font-size:12px; color:#000000;">
            <td align="center" colspan="4" height="30" style="background-color: #d2d2d2">City School Ticket Resolution At:' . date('Y-m-d H:i
                :s
                ', time()) . '</td>
            </tr>
            <tr>
            <td><strong>Ticket ID</strong></td>
            <td>' . $ticket->id . '</td>
            <td><strong>Ticket Type</strong></td>
            <td>' . $ticket->type . '</td>
            </tr>
            <tr>
            <td><strong>Ticket Status</strong></td>
            <td>' . $ticket['status'] . '</td>
            <td><strong>Name</strong></td>
            <td>' . $ticket->first_name . '</td>
            </tr>
            <tr>
            <td><strong>Contact Number</strong></td>
            <td >' . $ticket->contact_number . '</td>
            <td><strong>RO Departments</strong></td>
            <td>' . ucfirst( $ticket->ro_departments ) . '</td>
            </tr>
            <tr>
            <td><strong>Category </strong></td>
            <td>' . $ticket->call_cate . '</td>
            <td><strong>Sub Category </strong></td>
            <td>' . $ticket->field7 . '</td>
            </tr>
            <tr>
            <td><strong>City</strong></td>
            <td>' . ucfirst($ticket->city). '</td>
            <td><strong>Region</strong></td>
            <td>' . ucfirst( $ticket->region ) . '</td>
            </tr>
            <tr>
            <td><strong>Campus Name</strong></td>
            <td>' . ucfirst( $ticket->campus ) . '</td>
            <td><strong>School Name</strong></td>
            <td>' . ucfirst( $ticket->field6 ) . '</td>
            </tr>
            <tr>
        
            <td><strong>Priority</strong></td>
            <td>' . ucfirst( $ticket->priority_name ) . '</td>

            </tr>
            <tr>
            <td><strong>Comments</strong></td>
            <td colspan="3">' . $ticket->cro_comments . '</td>
            </tr>
            </table>';
        }else{
        $email_message = '<table width="auto" cellpadding="5" cellspacing="0" border="1">
        <tr style="font-family:Verdana, Arial, Helvetica, sans-serif;  font-weight:bold; font-size:12px; color:#000000;">
        <td align="center" colspan="4" height="30" style="background-color: #d2d2d2">City School Ticket Resolution At:' . date('Y-m-d H:i:s', time()) . '</td>
        </tr>
        <tr>
        <td><strong>Ticket ID</strong></td>
        <td>' . $ticket->id . '</td>
        <td><strong>Creation Time</strong></td>
        <td>' . date('Y-m-d h:i', $ticket->time_id)  . '</td>
        </tr>
        <tr>
        <td><strong>Ticket Status</strong></td>
        <td>' . $ticket['status'] . '</td>
        <td><strong>Student Name</strong></td>
        <td>' . $ticket->first_name . '</td>
        </tr>
        <tr>
        <td><strong>Student ID</strong></td>
        <td>' . $ticket->field2 . '</td>
        <td><strong>Emp.ID</strong></td>
        <td>' . $ticket->emp_id . '</td>
        </tr>
        <tr>
        <td><strong>Contact Number</strong></td>
        <td >' . $ticket->contact_number . '</td>
        <td><strong>Other</strong></td>
        <td >' . $ticket->other . '</td>
        </tr>
        <tr>
        <td><strong>CNIC</strong></td>
        <td>' . $ticket->field3 . '</td>
        <td><strong>Parent Name</strong></td>
        <td>' . $ticket->field5 . '</td>
        </tr> 
        <tr>
        <td><strong>Teacher Name</strong></td>
        <td>' . $ticket->field4 . '</td>
        <td><strong>Class</strong></td>
        <td>' . $ticket->field1 . '</td>
        </tr>
        <tr>
        <td><strong>Type</strong></td>
        <td>' . $ticket->type . '</td>
        <td><strong>Category </strong></td>
        <td>' . $ticket->call_cate . '</td>
        </tr>
        <tr>
        <td><strong>City</strong></td>
        <td>' . ucfirst($ticket->city) . '</td>
        <td><strong>Region</strong></td>
        <td>' . ucfirst($ticket->region) . '</td>
        </tr>
        <tr>
        <td><strong>Campus Name</strong></td>
        <td>' . ucfirst($ticket->campus) . '</td>
        <td><strong>Priority</strong></td>
        <td>' . ucfirst($ticket->priority_name) . '</td>

        </tr>
        <tr>
        <td><strong>Comments</strong></td>
        <td colspan="3">' . $ticket->cro_comments . '</td>
        </tr>
        <tr>
        <td><strong>Notes History</strong></td>
        <td colspan="3">' . $ticket->resolution_comments . '</td>
        </tr>
        </table>';
    }
        return $email_message;
    }

    ## insert email log
    private function emailEntryTicket($body, $user_emails, $lead_data, $ComplaintData)
    {
        $email_data = [
            'time_id' => time(),
            'type_id' => $lead_data->id,
            'type'    => 'ticket',
            'to'      => implode(',', $user_emails),
            'cc'      => '',
            'from'    => 'IPT-CitySchool@ibex.co',
            'subject' => 'City School Ticket Resolution (Ticket - ' . $ComplaintData['status'] . ')',
            'message' => $body,
        ];
        DB::table('send_emails')->insert($email_data);
    }
    private function EmptyemailEntryTicket($body, $user_emails, $lead_data, $ComplaintData)
    {
        $email_data = [
            'time_id' => time(),
            'type_id' => $lead_data->id,
            'type'    => 'ticket',
            'to'      => 'Sajid.Ali7@Ibex.Co',
            'cc'      => 'Tiwana.Jehanzaib@Ibex.Co',
            'from'    => 'IPT-CitySchool@ibex.co',
            'subject' => 'No user found in EscalationMatrix',
            'is_sent' => '-1',
            'message' => $body,
        ];
        DB::table('send_emails')->insert($email_data);
    }
    public function updateTransfer(Request $request)
    {
        $user = Auth::getUser();
        $user_id = $user->id;
        $complaint_id = $request->complaint_id;

        $complaint_type_id = $request->complaint_type_id;
        $province_id = $request->province_id;
        if ($complaint_type_id && $province_id) {
            $complaint_get = ComplaintType::find($complaint_type_id);
            $complaint_type_name = $complaint_get->name;

            $province_get = Province::find($province_id);
            $province_name = $province_get->name;
        }

        $lead_data = Lead::find($complaint_id);
        $Complaint_log = InsertLog('leads_in', $lead_data, $user_id, 'transfer_update');
        if ($lead_data) {

            if ($complaint_type_id && $province_id) {
                ## manage transfer history
                $transfer_history = [
                    'lead_id' => $complaint_id,
                    'complaint_type' => $complaint_type_id,
                    'complaint_type_name' => $complaint_type_name,
                    'province_id' => $province_id,
                    'province_name' => $province_name,
                    'old_complaint_type' => ($lead_data->complaint_type_id) ? $lead_data->complaint_type_id : 0,
                    'old_complaint_type_name' => ($lead_data->complaint_type) ? $lead_data->complaint_type : 0,
                    'old_province_id' => ($lead_data->province_id) ? $lead_data->province_id : 0,
                    'old_province_name' => ($lead_data->province) ? $lead_data->province : 0,
                    'created_by' => $user_id,
                    'created_at' => date('Y-m-d H:i:s', time()),
                ];
                TransferHistory::insert($transfer_history);
            }
            $ComplaintData = array(
                'updated_at' => date('Y-m-d H:i:s', time()),
                'updated_by' => $user_id,
                'complaint_type_id' => $complaint_type_id,
                'complaint_type' => $complaint_type_name,
                'province_id' => $province_id,
                'province' => $province_name,
            );
            $re = Lead::where('lead_id', $complaint_id)->update($ComplaintData);

            if ($re) {
                echo json_encode("Updated.");
            } else {
                echo json_encode("error.");
            }
        } else {
            echo json_encode("no data found.");
        }
        exit();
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
    public function fetchSubCategory(Request $request)
    {
        $data['category'] = DB::table('sub_categories')->where(['category_id' => $request->categoryId, "active" => 'Y'])->get();                 
        return response()->json($data);
    }
    public function fetchCampus(Request $request)
    {
        $data['campus'] = DB::table('campus')->where(['region_id' => $request->regionId, "is_active" => 'Y'])->get();                 
        return response()->json($data);
    }
    public function readMoreHelper($story_desc, $chars = 100) {
        $story_desc = substr($story_desc,0,$chars);  
        $story_desc = substr($story_desc,0,strrpos($story_desc,' '));  
        $story_desc = $story_desc." <a href='#'>Read More...</a>";  
        return $story_desc;  
    }
    public function setColumns($ticket_flow)
    {
        
        $colsNames = "";
        if($ticket_flow == 'external' || $ticket_flow == 'all'){
            $colsNames = [

                'id' => "Ticket ID#",
                'lead_id' => "Lead ID#",
                'time_id' => "Entry Date",
                'updated_at' => "Modify Time",
                'cli' => 'CLI',
                'extension' => "Extension",
                'agent' => "Agent",
                'queue' => "Queue",
                'status' => "Status",
                'first_name' => "Name",
                'field2' => "Student ID",
                'field3' => "CNIC",
                'contact_number' => "Contact Number",
                'other' => "Other",
                'field5' => "Parent Name",
                'parent_type' => 'Parent Type',
                'field4' => "Teacher Name",
                'field1' => "Class",
                'type' => "Type",
                'call_cate' => "Category",
                'field7' => "Sub Category",
                'region' => "Region",
                'campus' => "Campus Name",
                'city' => "City",
                'emp_id' => "Emp. ID",
                'field6' => "School Name",
                'priority_name' => "Priority",
                'ticket_flow' => "Ticket Flow",
                'cro_comments' => "Comments"
            ];
        }
        if($ticket_flow == 'internal'){
            $colsNames = [

                'id' => "Ticket ID#",
                'lead_id' => "Lead ID#",
                'time_id' => "Entry Date",
                'updated_at' => "Modify Time",
                'cli' => 'CLI',
                'extension' => "Extension",
                'agent' => "Agent",
                'queue' => "Queue",
                'status' => "Status",
                'first_name' => "Name",
                'contact_number' => "Contact Number",
                'other' => "Other",
                'type' => "Type",
                'call_cate' => "Category",
                'field7' => "Sub Category",
                'region' => "Region",
                'campus' => "Campus Name",
                'city' => "City",
                'field6' => "School Name",
                'priority_name' => "Priority",
                'ticket_flow' => "Ticket Flow",
                'ro_departments' => "RO Departments",
                'cro_comments' => "Comments"
            ];
        }
        if($ticket_flow == 'all'){
            $colsNames['ro_departments'] = "RO Departments";
        }

        return $colsNames;
    }
    public function getArrayData($table,$mode,$selects,$conditions = array(),$joins = array(),$groupBy = array(),$orderBy = array(),$limit = array(),$sql = false)
    {
        $query                   =   DB::table($table);

        if(!empty($conditions))
        {
            foreach($conditions as $column => $value)
            {
                $query->whereRaw($column . ' ?', array($value));
            }
        }

        if(!empty($joins))
        {
            foreach($joins as $table => $joinConditions)
            {
                $query->join($table,$joinConditions[0],$joinConditions[1],$joinConditions[2]);
            }
        }

        if(is_array($selects))
        {
            foreach($selects as $select)
            {
                $query->addSelect($select);
            }
        }
        else
        {
            $query->addSelect($selects);
        }

        if(!empty($groupBy))
        {
            foreach($groupBy as $groupValue)
            {
                $query->groupByRaw($groupValue);
            }
        }

        if(!empty($orderBy))
        {
            foreach($orderBy as $orderValue)
            {
                $query->orderByRaw($orderValue);
            }
        }

        if($sql)
        {
            $addSlashes = str_replace('?', "'?'", $query->toSql());
            $to_sql = vsprintf(str_replace('?', '%s', $addSlashes), $query->getBindings());
            return $to_sql;
        }
        else
        {
            $qData                           =   $query->get();
        }

        $dispositions                        =   array();

        if(is_array($selects))
        {
            $arrKey                          =   (strpos($selects[0],'.')) ? explode('.',$selects[0])[1] : $selects[0];
            $arrVal                          =   (strpos($selects[1],'.')) ? explode('.',$selects[1])[1] : $selects[1];
        }
        else
        {
            $arrKey                          =  (strpos($selects,'.')) ? explode('.',$selects)[1] : $selects;
            $arrVal                          =  (strpos($selects,'.')) ? explode('.',$selects)[1] : $selects;
        }

        if($mode === 'Associative')
        {
            $qData->map(function($item,$key) use (&$dispositions,$arrKey,$arrVal) {
                $dispositions[$item->{$arrKey}]  =   $item->{$arrVal};
            });
        }
        else
        {
            $qData->map(function($item,$key) use (&$dispositions,$arrKey,$arrVal) {
                array_push($dispositions,$item->{$arrVal});
            });
        }

        return  $dispositions;
    }
    public function getsubCategory(Request $request)
    {
        $categoryId =  $request->categoryId;
        $HTML = "<option value=''> Select Sub Category </option>";
        $sub_categories =  DB::table('city_school.sub_categories')->where(['category_id' => $categoryId , 'active' => 'Y'])->get();
        if (!empty($sub_categories)) {

            foreach ($sub_categories as $key => $sub_cat) {
             $HTML .= "<option value='".$sub_cat->id."' >".$sub_cat->name."</option>";
         }
     }
     return $HTML;

    }
}
