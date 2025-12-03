<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadComments;
use App\Models\Province;
use App\Models\TransferHistory;
use Auth;
use Illuminate\Http\Request;
// use Route;
 use DB;
use App\Models\Complaint;
use App\Models\ComplaintNote;
use App\Models\Permission;
use Yajra\DataTables\DataTables;
use App\Models\RoleUser;
use App\Models\User;

class ComplaintController extends Controller
{
    protected $hospital_field;
    public function __construct()
    {
        $this->middleware('auth');
        $this->hospital_field = 'field5';
    }

    public function index(Request $request)
    {

        $checkRole = $this->checkRole($request); //auditor
        $page_title = "Complaint Listing";
        if (isSuperAdmin() || $checkRole =='auditor' ){
        }else{
            $province_id = $request->user()->province_id;
            $complaint_type_id = $request->user()->complaint_type_id;
        }
        $complaints_types = [];
        $province = [];
        return view('complaints.index', compact('page_title', 'complaints_types', 'province','checkRole'));
    }

    public function ajaxComplaintData(Request $request)
    {
        $is_superadmin = User::find(Auth::id())->isSuperAdmin();

        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        $phone_number = $request['phone_number'];
        $id = $request['id'];
        $queue_type = $request['queue_type'];

        $complaints = Lead::select('*')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->orderBy('time_id', 'desc');

        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            if (empty($province_id)) {
                $complaints->where('province_id', $province_id_not_admin);
            }

        }

//        $user_hospital = $request->user()->hospital;
//        if ($user_hospital){
//            if ($user_hospital == 'assigned'){
//                $assign_hospitals = DB::table('user_hospital')
//                    ->where('user_id' , $request->user()->id)
//                    ->pluck('hospital_name')->toArray();
//                if (count($assign_hospitals)>0){
//                    $complaints->wherein( $this->hospital_field, $assign_hospitals);
//                }
//            }elseif ($user_hospital == 'others'){
//                $all_hospitals = DB::table('hospitals')
//                    ->pluck('name')->toArray();
//                $complaints->whereNotIn($this->hospital_field, $all_hospitals);
//            }
//        }

        if (!empty($id)) {
            $complaints->where('lead_id', $id);
        } else {

            if (!empty($date_from)) {
                $complaints->where('time_id', '>=', strtotime($date_from));
            }

            if (!empty($date_to)) {
                $complaints->where('time_id', '<=', strtotime($date_to));
            }

            if (!empty($phone_number)) {
                $complaints->where('cli', $phone_number);
            }

            if (!empty($complaint_status)) {
                $complaints->where('complaint_status', $complaint_status);
            }
            if (!empty($province_id)) {
                $complaints->where('province_id', $province_id);
            }
            $queue = ['SehatTahafuz-HW-Complaint-Pashto','SehatTahafuz-HW-Complaint-Urdu','whatsapp-api','Sehat-HW-Comp-Urdu','Sehat-HW-Comp-Pashto'];

            if (!empty($queue_type)) {
                if ($queue_type == '1'){
                    $complaints->where('queue', 'whatsapp-api');
                }elseif($queue_type == '2'){
                    $complaints->whereIn('queue', ['SehatTahafuz-HW-Complaint-Pashto','SehatTahafuz-HW-Complaint-Urdu','Sehat-HW-Comp-Urdu','Sehat-HW-Comp-Pashto']);
                }
            }else{
               $complaints->whereIn('queue', $queue);
            }
        }
        return DataTables::of($complaints)
            ->editColumn('complaint_status', function ($complaints) {
                $status = str_replace("_", " ", $complaints->complaint_status);
                if ($status == 'closed'){
                    $status ='completed';
                }
                return ucwords($status);
            })
            ->editColumn('full_name', function ($complaints) {
                return ucwords($complaints->full_name);
            })
            ->editColumn('time_id', function ($complaints) {
                if ($complaints->time_id > 0)
                    return date("Y-m-d H:i", $complaints->time_id);
                else
                    return '-';
            })
            ->addColumn('actions', function ($complaints) {
                if (Auth::user()->can('view_complaint'))
                    $btn = "<button class='btn btn-primary btn-xs' onclick='open_window(\"" . route('complaints.view', ['id' => $complaints->lead_id]) . "\")' ><i class='fa fa-edit' title='Edit'></i></button>";
                else
                    $btn = '';
                // $btn .= " <button class='btn btn-info btn-xs'><i class='fa fa-eye' title='View'></i></button>";
                return $btn;
            })
            ->addColumn('status', function ($complaints) {
                if (strtolower($complaints->complaint_status) == 'pending')
                    $status = "<span class='text-d_anger' style='font-size:1.2em'><i class='fa fa-exclamation-triangle'></i></span>";
                if (strtolower($complaints->complaint_status) == 'in_progress')
                    $status = "<span class='text-primary' style='font-size:1.2em'><i class='fa fa-clock-o'></i></span>";
                if (strtolower($complaints->complaint_status) == 'cancelled')
                    $status = "<span class='text-warning' style='font-size:1.2em'><i class='fa fa-ban'></i></span>";
                if (strtolower($complaints->complaint_status) == 'closed')
                    $status = "<span class='text-success' style='font-size:1.2em'><i class='fa fa-check-square'></i></span>";
                return $status;
            })
            ->rawColumns(['actions', 'status'])
            ->make(TRUE);
    }

    public function ComplaintData(Request $request, $id)
    {
        $complaint = Lead::find($id);
        $page_title = 'Complaint#: ' . $complaint->lead_id;
        $meta_title = 'Complaint#' . $complaint->lead_id;
        $notes = '';
        $province = Province::where('active', 'Y')->get();
        $complaints_types = ComplaintType::where('active', 'Y')->get();
        $complaint_transfer_history = TransferHistory::where('lead_id', $id)->orderBy('id','desc')->get();
        return view('complaints.view', compact('page_title', 'complaint', 'complaint_transfer_history','notes', 'meta_title','province','complaints_types'));

    }
    private function checkRole($request){
        $user_roles = $request->user()->roles;
        return $user_roles[0]->slug;
    }
    public function GetTime()
    {
        return json_encode(date('d-m-Y h:i a', time()));
    }

    public function update(Request $request)
    {
        $user = Auth::getUser();
        $user_id = $user->id;
        $username = $user->first_name . " " . $user->last_name;
        $complaint_id = $request->complaint_id;
        $created_at = time();
        $agent_notes = $request->agent_notes;
        $complaint_status = $request->complaint_status;
        $feedback_status = $request->feedback_status;


        if ($feedback_status == "NA") {
            $feedback_status = null;
            $feedback_required = null;
        }

        $lead_data = Lead::find($complaint_id);
        $Complaint_log = InsertLog('leads_in',$lead_data,$user_id,'update');

        if ($lead_data) {
            $comments = $lead_data->comments ;
            $comments .= "<br><b> Comments posted by</b> : ".$username.", <b>Status</b> : ".$complaint_status.", <b> Posted At </b>:".$created_at." <br> Comments:".$agent_notes ;
            $ComplaintData = array(
                'complaint_status' => $complaint_status,
                'comments' => $comments,
                'updated_at' => date('Y-m-d H:i:s' , time()),
                'updated_by' => $user_id,
            );
            $re = Lead::where('lead_id', $complaint_id)->update($ComplaintData);

            $querd = LeadComments::insert([
                'lead_id'=> $complaint_id,
                'comment'=> $agent_notes,
                'status'=> $complaint_status,
                'created_by'=>$user_id,
            ]);
            if ($re) {
                echo json_encode("updated.");
            } else {
                echo json_encode("error.");
            }
        }else{
            echo json_encode("no data found.");
        }
        exit();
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
        $Complaint_log = InsertLog('leads_in',$lead_data,$user_id,'transfer_update');
        if ($lead_data) {

            if ($complaint_type_id && $province_id) {
                ## manage transfer history
                $transfer_history = [
                    'lead_id' => $complaint_id,
                    'complaint_type' => $complaint_type_id,
                    'complaint_type_name' => $complaint_type_name,
                    'province_id' => $province_id,
                    'province_name' => $province_name,
                    'old_complaint_type' => ( $lead_data->complaint_type_id)? $lead_data->complaint_type_id:0,
                    'old_complaint_type_name' => ( $lead_data->complaint_type)? $lead_data->complaint_type:0,
                    'old_province_id' => ( $lead_data->province_id)? $lead_data->province_id:0,
                    'old_province_name' => ( $lead_data->province)? $lead_data->province:0,
                    'created_by' => $user_id,
                    'created_at' => date('Y-m-d H:i:s', time()),
                ];
                TransferHistory::insert($transfer_history);
            }
            $ComplaintData = array(
                'updated_at' => date('Y-m-d H:i:s' , time()),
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
        }else{
            echo json_encode("no data found.");
        }
        exit();
    }

    public function bk()
    {
        //    if(Lead::where('id',$complaint_id)->update($ComplaintData))
        //    {
        //        $NotesData = array('time_id'=>$created_at,
        //            'complaint_id'=>$complaint_id,
        //            'note'=>$agent_notes,
        //            'complaint_status'=>$complaint_status,
        //            'created_by'=>$user_id,
        //            'source'=>'cms',
        //            'created_by_name'=>$username);
        //
        //        if(ComplaintNote::insert($NotesData))
        //        {
        //            echo json_encode("updated.");
        //        }
        //
        //    }
    }
}