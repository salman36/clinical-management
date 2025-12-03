<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\EscalationMatrix;
use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\ObCS;
use App\Models\TicketType;
use App\Models\Region;
use App\Models\Status;

use App\Models\TransferHistory;
use Auth;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\User;

class OBCSController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {

        $checkRole = $this->checkRole($request); //auditor
        $page_title = "OutBound CS Listing";
        if (isSuperAdmin() || $checkRole == 'auditor') {
        }
        
        $region         = Region::where('is_active','Y')->get();
        $status         = Status::where('active','Y')->get();
        return view('obcs.index', compact('page_title', 'checkRole','region','status'));
    }

    public function ajaxComplaintData(Request $request)
    {
        $status_arr = [];
        $status =  DB::table('ccm.campaign_show_disposition')->select('campaign_show_disposition.status', 'dispositions.status_name')
        ->join('ccm.dispositions','dispositions.status','=','campaign_show_disposition.status')
        ->where('Campaign_id','City-SchoolV2')->get();
        foreach ($status as $key => $stat) {
            $status_arr[$stat->status] = $stat->status_name;
        }

        $is_superadmin = User::find(Auth::id())->isSuperAdmin();
        $user_id = Auth::id();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];

        $id = $request['id'];
        $region = $request['region'];
        $campus = $request['campus'];
        // if (isSuperAdmin()) {
            ## admin listing all tickets
        if ($request->export == "1") {
            $complaints = ObCS::select('tickets_ob_cs.*', 'leads_in.status as lead_status')
            ->orderBy('tickets_ob_cs.time_id', 'desc');
        }else{
            $complaints = ObCS::select('tickets_ob_cs.*', 'leads_in.status as lead_status')
            ->orderBy('tickets_ob_cs.time_id', 'desc');
        }

        $complaints->where('leads_in.status','<>', 'INCALL');

        if (!empty($id)) {
            $complaints->where('tickets_ob_cs.id', $id);
        } else {


            if (!empty($date_from)) {
                $complaints->where('tickets_ob_cs.time_id', '>=', strtotime($date_from));
            }
            if (!empty($date_to)) {
                $complaints->where('tickets_ob_cs.time_id', '<=', strtotime($date_to));
            }
            if (!empty($phone_number)) {
                $complaints->where('tickets_ob_cs.contact_number', $phone_number);
            }

            if (!empty($region)) {
                $complaints->where('tickets_ob_cs.region_id', $region);
            }
            if (!empty($campus) && count($campus) > 0) {
                $complaints->whereIn('tickets_ob_cs.campus_id', $campus);
            }else{
                $assigned_campus_ids = [];
                foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
                    $assigned_campus_ids[] = $value->id;
                }
                $complaints->whereIn('tickets_ob_cs.campus_id', $assigned_campus_ids);

            }
        }


        $complaints->join('leads_in','leads_in.lead_id','=','tickets_ob_cs.lead_id');

        if ($request->export == "1") {
            $data =  $complaints->get();
            return $data;
        }
        // dd($complaints->get());
        return DataTables::of($complaints)

        ->editColumn('time_id', function ($complaints) {

            if ($complaints->time_id > 0)
                return date("Y-m-d H:i", $complaints->time_id);
            else
                return '-';
        })
        ->editColumn('parent_type', function ($complaints) {
            $parent_type = ($complaints->parent_type != '' ? $complaints->parent_type: "-");
            return $parent_type;
        })

        ->editColumn('email', function ($complaints) {
            $email = ($complaints->email != '' ? $complaints->email: "-");
            return $email;
        })
        ->editColumn('age', function ($complaints) {
            $age = ($complaints->age != '' ? $complaints->age: "-");
            return $age;
        })
        // ->editColumn('updated_at', function ($complaints) {
        //     if ($complaints->updated_at > 0)
        //         return date("Y-m-d H:i", $complaints->updated_at);
        //     else
        //         return '-';
        // })
        ->addColumn('status', function ($complaints) use($status_arr) {

            return ucfirst($status_arr[$complaints->lead_status]);
        })
        ->make(TRUE);
    }
    public function exportReport(Request $request)
    {
        $status_arr = [];
        $status =  DB::table('ccm.campaign_show_disposition')->select('campaign_show_disposition.status', 'dispositions.status_name')
        ->join('ccm.dispositions','dispositions.status','=','campaign_show_disposition.status')
        ->where('Campaign_id','City-SchoolV2')->get();
        foreach ($status as $key => $stat) {
            $status_arr[$stat->status] = $stat->status_name;
        }

        $date1_ts = strtotime($request->date_from);
        $date2_ts = strtotime($request->date_to);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);
        $MaxExportdays = 93;
        if ($exct_diff > $MaxExportdays) {
            flash('You cannot Export more than '.$MaxExportdays.' days data.', "danger", "error");
            return back();
        }
        $request->request->add(['export' => '1']);

        $colsNames = [
        
            'id' => 'ID#',
            'lead_id' => 'Lead ID#',
            'time_id' => 'Entry Date',
            'extension' => 'Extension',
            'agent' => 'Agent',
            'queue' => 'Queue',
            'lead_status' => 'Status',
            'first_name' => 'Student Name',
            'field2' => 'Student ID',
            'field3' => 'Parent CNIC',
            'contact_number' => 'Contact Number',
            'field5' => 'Parent Name',
            'parent_type' =>'Parent Type',
            'field1' => 'Class/Level/Age',
            'call_cate' => 'Category   ',
            'region' => 'Region ',
            'campus' => 'Campus Name',
            'city' => 'City ',
            'cro_comments' => 'Comments',
            'field6' => 'Residence Area',
            'field7' => 'How many siblings',
            'field8' => 'Any sibling with us',
            'field9' => 'Preference is school near residence, or a big campus',
            'field10' => 'Father’s occupation',
            'field11' => 'Have you joined any other school?',
            'field12' => 'What were the reasons for you leaving our school?',
            'field13' => 'Would you like to join back the school?',
            'field14' => 'Any suggestions for improvement'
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
                case "lead_status":
                $val = ($val != "" ? $status_arr[$val] : "-");
                break;
            }

            $data[] = $val;
        }

        fputcsv($fp, $data);
    }

    fclose($fp);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="OB_CS_Report.csv"');
    echo file_get_contents($tmpFile);

    unlink($tmpFile);
}

public function ComplaintData(Request $request, $id)
{
    $ticket = ObCS::find($id);
    $page_title = 'Ticket#: ' . $ticket->id;
    $meta_title = 'Ticket#' . $ticket->id;
    $notes = '';

    $region = [];

    if (!isSuperAdmin()) {
        $assig_region =  getUserAssignedRegion(Auth::id());


        if (!empty($assig_region)) {
            foreach ($assig_region as $key => $value) {
                $region[] =  $value->id;
            }
        }
        if ( !in_array($ticket->region_id, $region)) {
            return redirect()->back(); 
        }
    }
    return view('tickets.view', compact('page_title', 'ticket', 'notes', 'meta_title'));
}

public function update(Request $request)
{
 $user_emails = [];
        DB::enableQueryLog(); // Enable query log
        $user = Auth::getUser();
        $user_id = $user->id;
        $username = $user->first_name . " " . $user->last_name;

        $complaint_id = $request->complaint_id;
        $created_at = time();
        $agent_notes = $request->agent_notes;
        $complaint_status = $request->complaint_status;
        $feedback_status = $request->feedback_status;

        # check if lead found or not
        $lead_data = ObCS::where('id', $complaint_id)->first();
        if ($lead_data) {
            $comments = $lead_data->resolution_comments;
            $comments .= "<br><b> Comments posted by</b> : " . $username . ", <b>Status</b> : " . $complaint_status . ", <b> Posted At </b>:" . date('Y-m-d h:i:s',$created_at) . " <br> Comments:" . $agent_notes;
            $time = time();
            ## update complaint data
            $ComplaintData = array(
                'status' => $complaint_status,
                'resolution_comments' => $comments,
                'updated_at' => $time,
                'updated_by_id' => $user_id,
                'updated_by_name' => $username,
            );
            $re = ObCS::where('id', $complaint_id)->update($ComplaintData);
            
            $region_id = $lead_data->region_id;
            $campus_id = $lead_data->campus_id;
            $complaint_type = $lead_data->type;
            $complaint_type_id = $lead_data->type_id;
            if (isset($lead_data->priority_name) && $lead_data->priority_name == 'Sensitive') {
                // $users  =  DB::table('city_school.role_sensitive_escalation')
                // ->where('region_id',$region_id)
                // ->first();
                // if($users){
                   
                //     $users  = explode(",", $users->user_ids);
                //     foreach($users as $userid){
                //         $email_user      = DB::table('city_school.users')
                //         ->where("id", $userid)
                //         ->first();
                //         if($email_user){
                //             $user_emails[] = $email_user->email;
                //         }
                    
                //     }
                // }else{
                //     $user_emails = [];

                // }
                $user_emails = [];
            ## prepare html for sending emails
            $html_email = $this->prepareTicketEmail($ComplaintData, $lead_data, $agent_notes);
            ## send email entry
            $this->emailEntryTicket($html_email, $user_emails,$lead_data,$ComplaintData);

        }else{
                ## check user escalation matrix and log emails
            $escalation_found = EscalationMatrix::where('level', $lead_data->escalation_level)
            ->whereRaw("find_in_set(".$region_id.",region_ids)")
            ->whereRaw("find_in_set(".$campus_id.",campus_ids)")
            ->where("type_id",$complaint_type_id)
            ->get();

            if ($escalation_found->count() > 0) {
                foreach ($escalation_found as $key => $value) {
                   $user_ids .= ','.$value->user_ids;

               }
               $user_ids = ltrim($user_ids, ',');
               $user_ids = explode(',', $user_ids);
               $user_ids = array_unique($user_ids);
               $users = User::whereIn('id',$user_ids )->get();


                        ## if users found
               if ($users->count() > 0) {
                foreach ($users as $user) {
                    $user_emails[] = $user->email;
                }

                    ## prepare html for sending emails
                $html_email = $this->prepareTicketEmail($ComplaintData, $lead_data, $agent_notes);
                    ## send email entry
                $this->emailEntryTicket($html_email, $user_emails,$lead_data,$ComplaintData);
            }

        }else{

            $html_email  = 'No user found in EscalationMatrix';
            $user_emails = '';
            $this->EmptyemailEntryTicket($html_email, $user_emails,$lead_data,$ComplaintData);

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
    <td>' . ucfirst($ticket->city). '</td>
    <td><strong>Region</strong></td>
    <td>' . ucfirst( $ticket->region ) . '</td>
    </tr>
    <tr>
    <td><strong>Campus Name</strong></td>
    <td>' . ucfirst( $ticket->campus ) . '</td>
    <td><strong>Priority</strong></td>
    <td>' . ucfirst( $ticket->priority_name ) . '</td>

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
    return $email_message;
}

    ## insert email log
private function emailEntryTicket($body, $user_emails,$lead_data,$ComplaintData)
{
    $email_data = [
        'time_id' => time(),
        'type_id' => $lead_data->id,
        'type'    => 'ticket',
        'to'      => implode(',', $user_emails),
        'cc'      => '',
        'from'    => 'IPT-CitySchool@ibex.co',
        'subject' => 'City School Ticket Resolution (Ticket - '.$ComplaintData['status'].')',
        'message' => $body,
    ];
    DB::table('send_emails')->insert($email_data);
}
private function EmptyemailEntryTicket($body, $user_emails,$lead_data,$ComplaintData)
{
    $email_data = [
        'time_id' => time(),
        'type_id' => $lead_data->id,
        'type'    => 'ticket',
        'to'      => 'Rehan.Asghar@Ibex.Co',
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


}
