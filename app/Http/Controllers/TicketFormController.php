<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\EscalationMatrix;
use App\Models\LeadForm;
use App\Models\LeadComments;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\TicketType;
use App\Models\Region;
use App\Models\Status;
use App\Models\SendEmail;
use Auth;
use Validator;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\User;

class TicketFormController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:create_ticket');
    }
    protected function create_validator(array $data, $id = 0)
    {
        $messages = [
            'skill.required'            => 'Skill is Required',
            'contact_number.required'   => 'Contact Number is Required',
            'type.required'             => 'Type is Required',
            'region.required'           => 'Region is Required',
            'campus.required'           => 'Campus is Required',
        ];
        return Validator::make($data, [
            'skill' => 'required',
            'contact_number' => 'required',
            'type' => 'required',
            'region' => 'required',
            'campus' => 'required',
        ], $messages);
        
    }
    public function index(Request $request)
    {
        $checkRole          = $this->checkRole($request); //auditor
        $user               = Auth::getUser();
        $user_id            = $user->id;
        $regions            = getUserAssignedRegion($user_id);
        $queues             = DB::table('ccm.ccm_campaigns')->where(['active' => 'Y', 'client_id' => 1253])->get();
        $cities             = DB::table("city_school.cities")->where("active", "Y")->get();
        // $call_categories    =  DB::table("city_school.call_categories")->where("active", "Y")->where("type", "Ticket")->get();
        $priorities         = DB::table("city_school.priorities")->where("is_active", "Y")->get(); 
        $ticket_types       = DB::table("city_school.ticket_type")->where("is_active", "Y")->get(); 

        $page_title = "Ticket Form";

        return view('tickets.create', compact('page_title', 'ticket_types', 'regions', 'cities', 'priorities', 'queues'));
    }
    public function saveform(Request $request)
    {
        $validator = $this->create_validator($request->all());
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try { 

        $rData                                          = $request->all();
        $user                                           = Auth::getUser();
        $user_id                                        = $user->id;
        $username                                       = $user->first_name . " " . $user->last_name;

        $lead                   = new LeadForm;
        $lead->time_id          = time();
        $lead->queue            = $rData['skill'];
        $lead->modify_time      = time();
        $lead->cli              = $rData['contact_number'];
        $lead->call_type        = 'manual';
        $lead->cro_comments     = 'Manual Lead Created Form CMS';
     
        $lead->save();
        $ticket                                 = new Ticket;
        $ticket->time_id                        = time();
        $ticket->lead_id                        = $lead->lead_id;
            
        if(isset($rData['region']) && !empty($rData['region'])){

            $region_id = $rData['region'];
            $regions  = DB::Table('city_school.region')->where(['is_active' => 'Y','id' => $region_id])->first();

            $ticket->region_id                 = $region_id;
            $ticket->region                    = $regions->name;

        }
        if( isset($rData['city_id']) && !empty($rData['city_id'])){

            $city_id = $rData['city_id'];
            $cities  =  DB::Table('city_school.cities')->where(['active' => 'Y','id' => $city_id])->first();

            $ticket->city_id                   = $city_id;
            $ticket->city                      = $cities->name;
        }
        if(isset($rData['call_cate']) && !empty($rData['call_cate'])){

            $call_cate_id       = $rData['call_cate'];
            $call_categories    = DB::Table('city_school.call_categories')->where(['active' => 'Y','id' => $call_cate_id, 'type' => 'Ticket'])->first();
            $ticket->call_cate_id              = $call_cate_id;
            $ticket->call_cate                 = $call_categories->name;
        }
        if(isset($rData['subcategory']) && !empty($rData['subcategory'])){

            $sub_cate_id       = $rData['subcategory'];
            $sub_categories    = DB::Table('sub_categories')->where(['active' => 'Y','id' => $sub_cate_id])->first();
            $ticket->sub_cat_id              = $sub_cate_id;
            $ticket->sub_cat_name                 = $sub_categories->name;
            $ticket->field7                 = $sub_categories->name;
        }
        if(isset($rData['school_id']) && !empty($rData['school_id'])){

            $school_id       = $rData['school_id'];
            $school_obj     = DB::Table('campus')->where(['is_active' => 'Y','id' => $school_id])->first();
            $ticket->school_id     = $school_id;
            $ticket->school_name   = $school_obj->name;
            $ticket->field6        = $school_obj->name;
        }
        if(isset($rData['type']) && !empty($rData['type'])){

            $type_id                            = $rData['type'];
            $ticket_types                       = DB::Table('city_school.ticket_type')->where(['is_active' => 'Y','id' => $type_id])->first();
            $ticket->type_id                    = $type_id;
            $ticket->type                       = $ticket_types->name;
        }
        if(isset($rData['priority_name']) && !empty($rData['priority_name'])){

            $priority_id                        = $rData['priority_name'];
            $priorities                         = DB::Table('city_school.priorities')->where(['is_active' => 'Y','id' => $priority_id])->first();

            $ticket->priority_id               = $priority_id;
            $ticket->priority_name             = $priorities->name;
        }
        if(isset($rData['campus']) && !empty($rData['campus'])){

            $campus_id                          = $rData['campus'];
            $campuses                           = DB::Table('city_school.campus')->where(['is_active' => 'Y','id' => $campus_id])->first();
            $ticket->campus_id                 = $campus_id;
            $ticket->campus                    = $campuses->name;

        }

        $ticket->first_name                 = $rData['first_name'];
        $ticket->contact_number             = $rData['contact_number'];
        $ticket->field1                     = $rData['field1'];
        $ticket->field2                     = $rData['field2'];
        $ticket->field3                     = $rData['field3'];
        $ticket->field4                     = $rData['field4'];
        $ticket->other                      = $rData['other'];
        $ticket->field5                     = $rData['field5'];
        $ticket->emp_id                     = $rData['emp_id'];
        $ticket->cro_comments               = $rData['cro_comments'];
        $ticket->parent_type                = $rData['parent_type'];
        $ticket->email                      = $rData['email'];
        $ticket->age                        = $rData['age'];
        $ticket->ticket_flow                =$rData['ticket_flow'];
            
        $ticket->created_at                 = time();
        $ticket->assigned_date              = time();
        $ticket->created_by_id              = $user_id;
        $ticket->agent                      = $user_id;
        $ticket->extension                  = $user_id;
        $ticket->created_by_id              = $user_id;
        $ticket->created_by_name            = $username;
        $ticket->queue                      = $rData['skill'];
        $ticket->channel_type               = 'CMS';
        $ticket->status                     = 'Open';
        $result                             = $ticket->save();

        if ($result && $ticket->id > 0) {

            $ticket_email_sent   = $this->sendEmail($ticket, 'generate_ticket');

        }
        ## log entry
        $ticket_data_log                    = $ticket->toArray();
        $ticket_data_log['log_action']      = $rData['type'].' create';
        $ticket_data_log['log_time_id']     = time();
        $ticket_data_log['log_source']      = 'CMS';
        $ticket_data_log['channel_type']    = 'CMS';
        $ticket_data_log['log_created_by']  = $user_id;
        unset($ticket_data_log['school_id'], $ticket_data_log['school_name'], $ticket_data_log['sub_cat_id'],$ticket_data_log['sub_cat_name'],$ticket_data_log['ticket_flow']);
        TicketLog::create($ticket_data_log);

        DB::commit();
            flash("Ticket has been created successfully", "success", "success");
            return back();
        } catch (Exception $e) {
            DB::rollback();
            flash("Ticket Creation Failed", "danger", "error");
            return back();
        }
    }

    public function sendEmail($ticket, $email_type)
    {
        $region_id                  = $ticket->region_id;
        $campus_id                  = $ticket->campus_id;
        $ticket_type_id             = $ticket->type_id;
        $user_ids                   = '';
        $user_ids_admin                   = '';
        $user_ids_a                   = '';
        $user_emails = [];

        if (isset($ticket->priority_name) && $ticket->priority_name == 'Sensitive') {

            $escalation_found = EscalationMatrix::whereRaw("find_in_set(".$region_id.",region_ids)")
                    ->get();
                    if ($escalation_found->count() > 0){
                        foreach ($escalation_found as $key => $value) {
                                   $user_ids_a .= ','.$value->user_ids;
        
                        }
                        $user_ids_a = ltrim($user_ids_a, ',');
                        $user_ids_a = explode(',', $user_ids_a);
                        $user_ids_a = array_unique($user_ids_a);
                        $users_admin = User::with('roles')->select("id","email")->whereIn('id',$user_ids_a )->get();
                        // $users    = DB::table('city_school.users')->select("id","email")->whereIn('id',$user_ids )->get();
                    }
        
                    foreach ($users_admin as $key => $value) {
                       
                        foreach ($value->roles as $key => $value1) {
                        if($value1->title == 'Sensitive'){
                            $user_ids_admin .= ','.$value->id;
                        }
                        
                    }

             }

             $user_ids_admin = ltrim($user_ids_admin, ',');
                $user_ids_admin = explode(',', $user_ids_admin);
                $user_ids_admin = array_unique($user_ids_admin);
                $users_admin    = DB::table('city_school.users')->select('id')->whereIn('id',$user_ids_admin )->get();
                $users_admin = json_decode(json_encode($users_admin), true);
                $users_admin_ids = array_column($users_admin, 'id');

            $users  =  DB::table('city_school.role_sensitive_escalation')
                ->where('region_id',$region_id)
                ->first();
                if($users){
                   
                    $users  = explode(",", $users->user_ids);
                    $total_users = array_merge($users_admin_ids,$users);
                    foreach($total_users as $userid){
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
                
                $user_emails = array_unique($user_emails);
            ## prepare html for sending emails
            $html_email = $this->prepareTicketEmail($ticket);
            ## send email entry
            $this->emailEntryTicket($html_email, $user_emails,$ticket->id);

        }else{ 

            $escalation_found = EscalationMatrix::where('level', 0)
                    ->whereRaw("find_in_set(".$region_id.",region_ids)")
                    ->whereRaw("find_in_set(".$campus_id.",campus_ids)")
                    ->where("type_id",$ticket_type_id)
                    ->get();

            if ($escalation_found->count() > 0){
                foreach ($escalation_found as $key => $value) {
                           $user_ids .= ','.$value->user_ids;

                }
                $user_ids = ltrim($user_ids, ',');
                $user_ids = explode(',', $user_ids);
                $user_ids = array_unique($user_ids);
                $users    = DB::table('city_school.users')->whereIn('id',$user_ids )->get();


                if ($users->count() > 0) {
                   foreach ($users as $user) {
                            $user_emails[] = $user->email;
                        }
                    ## prepare html for sending emails
                    $html_email = $this->prepareTicketEmail($ticket);
                    ## send email entry
                    $this->emailEntryTicket($html_email, $user_emails,$ticket->id);
                }
            }else{

                    $html_email  = 'No user found in EscalationMatrix';
                    $user_emails = '';
                    $this->EmptyemailEntryTicket($html_email, $user_emails,$ticket->id);


                }

        }
    }
      ## prepare email message v    ## save email log
    private function prepareTicketEmail( $ticket)
    {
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
        <td><strong>Category </strong></td>
        <td colspan="3" >' . $ticket->call_cate . '</td>
        </tr>
        <tr>
        <td><strong>Sub Category</strong></td>
        <td>' . $ticket->field7  . '</td>
        <td><strong>School</strong></td>
        <td>' . $ticket->field6  . '</td>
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
        </table>';
        return $email_message;
    }
    private function emailEntryTicket($body, $user_emails,$ticket_id)
    {
        $dev_emails          = "mohsin.saeed@trgworld.com,sajid.ali7@ibex.co";
        $send_email          =  new SendEmail;
        $send_email->time_id = time();
        $send_email->type_id = $ticket_id ;
        $send_email->type    = 'ticket_creation';
        $send_email->to      = implode(',', $user_emails);
        $send_email->cc      = $dev_emails;
        $send_email->from    = 'IPT-CitySchool@ibex.co';
        $send_email->subject = 'New Ticket Has been Generated #'.$ticket_id;
        $send_email->message = $body;
        $send_email->save();
    }
    private function EmptyemailEntryTicket($body, $user_emails,$ticket_id)             
    {
  
        $email_data = [
            'time_id' => time(),
            'type_id' => $ticket_id,
            'type'    => 'ticket',
            'to'      => 'Rehan.Asghar@Ibex.Co',
            'cc'      => 'Tiwana.Jehanzaib@Ibex.Co',
            'from'    => 'IPT-CitySchool@ibex.co',
            'subject' => 'No user found in EscalationMatrix',
            'is_sent' => '-1',
            'message' => $body,
        ];
        DB::table('city_school.send_emails')->insert($email_data);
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

    public function getCampus(Request $request)
    {
        $user               = Auth::getUser();
        $user_id            = $user->id;
        $region =  $request->region;
        $HTML = "<option value=''> Select Campus </option>";
        $campuses =  getUserAssignedCampus($user_id, $region);
        // DB::table('city_school.campus')->where(['region_id' => $region , 'is_active' => 'Y'])->get();

        if (!empty($campuses)) {
            foreach ($campuses as $key => $campus) {
             $HTML .= "<option value='".$campus->id."' >".$campus->name."</option>";
            }
        }
    return $HTML;
    }

    public function getCategory(Request $request) {
          $category = DB::table('city_school.call_categories')
        ->where([
            'category_type' => $request['categoryId'],
            'active' => 'Y',
            'type' => 'Ticket'
        ])
        ->get();
          return response()->json($category);
    }

    public function campusList(Request $request)
    {
        // DB::connection()->enableQueryLog();

        $region =  $request->region;
        if(isset($request->ticket_flow) && $request->ticket_flow == 'internal'){
            $ticket_flow = $request->ticket_flow;
        }else{
            $ticket_flow = 'external';
        }
        
        $HTML = "<option value=''> Select Name </option>";
        $campuses =  DB::table('city_school.campus')->where(['region_id' => $region , 'is_active' => 'Y', 'ticket_flow' => $ticket_flow])->get();

        if (!empty($campuses)) {

            foreach ($campuses as $key => $campus) {
             $HTML .= "<option value='".$campus->id."' >".$campus->name."</option>";
         }
     }
     return $HTML;
    }
}
