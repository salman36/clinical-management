<?php

namespace App\Http\Controllers;


use App\Models\Complaint;
use App\Models\Lead;
use App\Models\User;
use App\Models\CallLog;
use App\Models\Queue;
use Auth;
use DB;
use DebugBar\DebugBar;
use function GuzzleHttp\Promise\all;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use League\Flysystem\Exception;
use View;

class CampaignController extends Controller
{
    private $queue;
    function __construct(Request $request)
    {
        $this->middleware('auth');
        if ($request->has("queue")) {
            $this->queue = Queue::where('name', $request->get("queue"))->first();
            Lead::$db_table = $this->queue->crm_table;
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $queue   = $this->queue;
        $lead_id = '51463';
        $old_lead = DB::table('leads_in')->where("lead_id", $lead_id)->first();
        $this->sendEmail( $old_lead );
    }


    public function sendEmail($complaint_obj)
    {
        $send_email                     = false;
        $to_emails = '';
        $cc_emails = '';
        $dev_emails                     = "muhammadawais.zulifqar@ibex.co,qasim.ali@ibex.co";

        $hospital_id = '27000';
        $province_id = '1';

        $email_config_obj = DB::table('user_hospital_email_config')
            ->where('active', 'Y')
            ->where('hospital_id', $hospital_id)
            ->where('province_id', $province_id)
            ->get();

        if ($email_config_obj->count()==0){
            $email_config_obj = DB::table('user_hospital_email_config')
                ->where('active', 'Y')
                ->where('hospital_id','-1')
                ->get();
        }

        foreach ($email_config_obj as $key => $obj) {
            $to_emails                       .= ','. $obj->to_email_address;
            $cc_emails                       .=','. (empty($obj->cc_user_emails) ? $dev_emails : $obj->cc_user_emails . "," . $dev_emails);
        }
        $to_emails = ltrim($to_emails,',');
        $cc_emails = ltrim($cc_emails,',');
        if(!empty($email_config_obj)) {
            $type_id                = $complaint_obj->lead_id;
            $type                   = 'complaints';
            $to                     = $to_emails;
            $cc                     = $cc_emails;
            $from                   = env('MAIL_FROM_ADDRESS', 'telephony@ibex.co');
            $subject                = "Complaint #{$complaint_obj->id} Generated";
            $message                = $this->generateEmailTemplate($complaint_obj);
            $send_email             = true;
        }
dd($message);

        if($send_email) {

            $send_email_obj = DB::table('send_emails')->insert([
                'time_id' => time(),
                'lead_id' => $complaint_obj->lead_id,
                'to' => $to,
                'cc' => $cc,
                'from' => $from,
                'subject' => $subject,
                'message' => $message,
            ]);
        }

        if(!empty($send_email_obj->id)) // if it is saved, it will have some id greater than zero, otherwise id will contain null.
        {
            return true;
        }
        else
        {
            return false;
        }
    }



    public function generateEmailTemplate($complaint_obj)
    {
        $view = View::make(
            'campaign.complaint-generation-email-template',compact('complaint_obj')
        );
        return $view->render();

    }


}
