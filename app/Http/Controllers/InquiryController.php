<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Route;
use DB;
use App\Models\Complaint;
use Yajra\DataTables\DataTables;

class InquiryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
       
    }

    public function index()
    {
        $page_title = "Inquiry Listing";
        return view('inquiry.index', compact('page_title'));
        
        
    }

    public function ajaxComplaintData(Request $request)
    {
        $request = $request->all();
        $date_from = $request['date_from'];
        $date_to = $request['date_to'];
        // $eshifa_id = $request['eshifa_id'];
        // $phone_number = $request['phone_number'];
        // $lead_id = $request['lead_id'];
        // $complaint_status = $request['complaint_status'];
        // $complaint_type = $request['complaint_type'];


        $inquiry = Complaint::select('id','complaint_comments','name','mobile_no','time_id');

        $inquiry->where('call_type', 'inquiry');
        if (!empty($date_from)) {
            $inquiry->where('time_id', '>=', strtotime($date_from));
        }
        if (!empty($date_to)) {
            $inquiry->where('time_id', '<=', strtotime($date_to));
        }

        return DataTables::of($inquiry)
            // ->editColumn('complaint_status', function ($inquiry)
            // {
            //     $status = str_replace("_"," ", $inquiry->complaint_status);
            //     return ucwords($status);
            // })
            ->editColumn('name', function ($inquiry)
            {
                return ucwords($inquiry->name);
            })
            ->editColumn('time_id', function ($inquiry)
            {
                if($inquiry->time_id > 0)
                    return date("Y-m-d H:i",$inquiry->time_id);
                else
                    return '-';
            })
            // ->addColumn('actions', function ($complaints)
            // {
            //     if(Auth::user()->can('view_complaint'))
            //         $btn = "<button class='btn btn-primary btn-xs' onclick='open_window(\"" .  route('complaints.view',['id'=>$complaints->id]) . "\")' ><i class='fa fa-edit' title='Edit'></i></button>";
            //     else
            //         $btn = '';
            //     return $btn;
            // })
            // ->addColumn('status',function($complaints){
            //     if(strtolower($complaints->complaint_status) == 'pending')
            //         $status = "<span class='text-danger' style='font-size:1.2em'><i class='fa fa-exclamation-triangle'></i></span>";
            //     if(strtolower($complaints->complaint_status) == 'in_progress')
            //         $status = "<span class='text-primary' style='font-size:1.2em'><i class='fa fa-clock-o'></i></span>";
            //     if(strtolower($complaints->complaint_status) == 'cancelled')
            //         $status = "<span class='text-warning' style='font-size:1.2em'><i class='fa fa-ban'></i></span>";
            //     if(strtolower($complaints->complaint_status) == 'closed')
            //         $status = "<span class='text-success' style='font-size:1.2em'><i class='fa fa-check-square'></i></span>";
            //     return $status;
            // })
            // ->rawColumns(['actions','status'])
            ->make(TRUE);
    }


    public function ComplaintData(Request $request,$id)
    {
        $complaint = Complaint::find($id);
        $page_title = 'Complaint Detail';
        return view('complaints.view',compact('page_title','complaint'));
        
    }

    public function GetTime()
    {
        return json_encode(date('d-m-Y h:i a', time() ));
    }

    public function update(Request $request)
    {
        $user = Auth::getUser();
        $user_id = $user->id;
        $username = $user->first_name . " " . $user->last_name;
        
        




        $complaint_id = $request->complaint_id;
        // $updated_datetime = $request->updated_datetime;
        $updated_datetime = date("d-m-y h:i a",strtotime(time()));
        // $priority = $request->priority;
        $agent_notes = $request->agent_notes;
        $feedback_status = $request->feedback_status;
        $complaint_status = $request->complaint_status;

        $agent_notes = "Comments by: <strong>$username</strong> at: <strong>" . $updated_datetime  ."</strong> and <strong>Status:</strong> ". ucwords(str_replace("_"," ", $complaint_status)) ."<br><br>" . $agent_notes ;


        $getComplaintData = Complaint::find($complaint_id);
        $agent_comments = '';
        if(isset($getComplaintData->agent_comments))
        {
            
            if(!empty($getComplaintData->agent_comments))
            {
                $agent_comments = "<hr style='border-color:#c6caeb;'><br>";
            } 
            $agent_comments = $agent_notes . $agent_comments . $getComplaintData->agent_comments;

        }
        else
        {
            $agent_comments = $agent_notes;
        }

        if($feedback_status == "NA"){
            $feedback_status = null;
            $feedback_required = null;
        }

        
            
        
        

        $data = array('feedback_required'=>$feedback_required,
                    'feedback_status'=>$feedback_status,
                    // 'priority'=>$priority,
                    'updated_by'=>$user_id,
                    'agent_comments'=>$agent_comments,
                    'complaint_status'=>$complaint_status
        );

        if(Complaint::where('id',$complaint_id)->update($data))
        {
            echo json_encode("updated.");
        }
        else
        {

        }

        // echo $complaint_id;
    }

}
