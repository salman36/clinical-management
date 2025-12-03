<?php

namespace App\Http\Controllers;

use App\Models\EscalationMatrix;
use App\Models\Reason;
use Auth;
use Illuminate\Http\Request;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\User;

class EscalationMatrixController extends Controller
{
    protected $view_folder = 'escalation_matrix';

    public function __construct()
    {
        $this->middleware('auth');
    }

    ## main route view for escalation matrix
    public function index(Request $request)
    {
        $page_title = "Escalation Matrix";
        $reasons = Reason::get();
        $users = User::get();

        $level_1_complaint_tat = EscalationMatrix::where('level', 1)->where('type', 'complaint')->first()->tat;
        $level_2_complaint_tat = EscalationMatrix::where('level', 2)->where('type', 'complaint')->first()->tat;

        $level_1_complaints = EscalationMatrix::where('level', 1)->where('type', 'complaint')->get();
        $level_2_complaints = EscalationMatrix::where('level', 2)->where('type', 'complaint')->get();

        $level_1_service_tat = EscalationMatrix::where('level', 1)->where('type', 'service')->first()->tat;
        $level_2_service_tat = EscalationMatrix::where('level', 2)->where('type', 'service')->first()->tat;

        $level_1_services = EscalationMatrix::where('level', 1)->where('type', 'service')->get();
        $level_2_services = EscalationMatrix::where('level', 2)->where('type', 'service')->get();

        return view($this->view_folder . '.manage', compact(
            'page_title',
              'users',
                'reasons',
                'sub_reasons',
                'level_1_complaints',
                'level_2_complaints',
                'level_1_complaint_tat',
                'level_2_complaint_tat',
                'level_1_service_tat',
                'level_2_service_tat',
                'level_1_services',
                'level_2_services'
        ));
    }

    ## generate html for level 1 complaint
    public function ajaxAddLevel1(Request $request)
    {

        $input_count = $request->input_count;
//        if($input_count ==0 || $input_count == 1){
//            $input_count =1;
//        }

        $reasons = Reason::get();
        $users = User::get();
        return view($this->view_folder . '.complaint.level_1_input_fields', compact('input_count', 'reasons', 'users'));
    }

    ## generate html for level 2 complaint
    public function ajaxAddLevel2(Request $request)
    {
        $input_count = $request->input_count;
//        if($input_count ==0 || $input_count == 1){
//            $input_count =1;
//        }
        $reasons = Reason::get();
        $users = User::get();
        return view($this->view_folder . '.complaint.level_2_input_fields', compact('input_count', 'reasons', 'users'));
    }


    ## generate html for level 1 complaint
    public function ajaxServiceLevel1(Request $request)
    {

        $input_count = $request->input_count;
//        if($input_count ==0 || $input_count == 1){
//            $input_count =1;
//        }

        $reasons = Reason::get();
        $users = User::get();
        return view($this->view_folder . '.services.level_1_services', compact('input_count', 'reasons', 'users'));
    }

    ## generate html for level 2 complaint
    public function ajaxServiceLevel2(Request $request)
    {
        $input_count = $request->input_count;
//        if($input_count ==0 || $input_count == 1){
//            $input_count =1;
//        }
        $reasons = Reason::get();
        $users = User::get();
        return view($this->view_folder . '.services.level_2_services', compact('input_count', 'reasons', 'users'));
    }




    ## delete and create combination of reasons and sub-reasons matrix
    public function store(Request $request)
    {

        ## prepare data for level 1 complaint
        $level_1_complaint_tat = $request->post('level_1_complaint_tat');
        $level_1_complaint = $request->post('level_1_complaint');
        $level_1_complaint_reason_ids = $level_1_complaint['reason_id'];
        $level_1_complaint_user_ids = $level_1_complaint['user_id'];
        $level_1_complaint_sub_reason_ids = $level_1_complaint['sub_reason_id'];
        $level_1 = '1';
        $type_1 = 'complaint';

        EscalationMatrix::where('level', $level_1)->where('type', $type_1)->delete();
        $level_1_complaint_data = [];
        if (count($level_1_complaint_reason_ids) > 0) {
            foreach ($level_1_complaint_reason_ids as $comp_lvl1_key => $reason_id) {
                $level_1_complaint_sub_reas_ids = '';
                if (isset($level_1_complaint_sub_reason_ids[$comp_lvl1_key]) && count($level_1_complaint_sub_reason_ids[$comp_lvl1_key]) > 0) {
                    $level_1_complaint_sub_reas_ids = implode(", ", $level_1_complaint_sub_reason_ids[$comp_lvl1_key]);
                }
                $level_1_complaint_data[] = [
                    'user_id' => $level_1_complaint_user_ids[$comp_lvl1_key],
                    'reason_ids' => $reason_id,
                    'sub_reason_ids' => $level_1_complaint_sub_reas_ids,
                    'tat' => $level_1_complaint_tat,
                    'hours' => $level_1_complaint_tat,
                    'level' => $level_1,
                    'type' => $type_1,
                    'created_at' => time(),
                    'created_by' => Auth::id(),
                ];
            }
            ## insert into table matrix
            EscalationMatrix::insert($level_1_complaint_data);
        }

        ## prepare data for level 2 complaint
        $level_2_complaint_tat = $request->post('level_2_complaint_tat');
        $level_2_complaint = $request->post('level_2_complaint');
        $level_2_complaint_reason_ids = $level_2_complaint['reason_id'];
        $level_2_complaint_user_ids = $level_2_complaint['user_id'];
        $level_2_complaint_sub_reason_ids = $level_2_complaint['sub_reason_id'];
        $level_2 = '2';
        $type_2 = 'complaint';
        EscalationMatrix::where('level', $level_2)->where('type', $type_2)->delete();
        $level_2_complaint_data = [];
        if (count($level_2_complaint_reason_ids) > 0) {
            foreach ($level_2_complaint_reason_ids as $comp_lvl2_key => $reason_id_2) {

                $level_2_complaint_sub_reas_ids = '';
                if (isset($level_2_complaint_sub_reason_ids[$comp_lvl2_key]) && count($level_2_complaint_sub_reason_ids[$comp_lvl2_key]) > 0) {
                    $level_2_complaint_sub_reas_ids = implode(", ", $level_2_complaint_sub_reason_ids[$comp_lvl2_key]);
                }
                $level_2_complaint_data[] = [
                    'user_id' => $level_2_complaint_user_ids[$comp_lvl2_key],
                    'reason_ids' => $reason_id_2,
                    'sub_reason_ids' => $level_2_complaint_sub_reas_ids,
                    'tat' => $level_2_complaint_tat,
                    'hours' => $level_2_complaint_tat,
                    'level' => $level_2,
                    'type' => $type_2,
                    'created_at' => time(),
                    'created_by' => Auth::id(),
                ];
            }
            ## insert into table matrix
            EscalationMatrix::insert($level_2_complaint_data);
        }


        ## prepare data for level 1 service
        $level_1_service_tat = $request->post('level_1_service_tat');
        $level_1_service = $request->post('level_1_service');
        $level_1_service_reason_ids = $level_1_service['reason_id'];
        $level_1_service_user_ids = $level_1_service['user_id'];
        $level_1_service_sub_reason_ids = $level_1_service['sub_reason_id'];
        $service_level_1 = '1';
        $service_type_1 = 'service';
        EscalationMatrix::where('level', $service_level_1)->where('type', $service_type_1)->delete();
        $level_2_service_data = [];
        if (count($level_1_service_reason_ids) > 0) {
            foreach ($level_1_service_reason_ids as $service_lvl2_key => $reason_id_service_1) {

                $level_2_complaint_sub_reas_ids = '';
                if (isset($level_1_service_sub_reason_ids[$service_lvl2_key]) && count($level_1_service_sub_reason_ids[$service_lvl2_key]) > 0) {
                    $level_2_complaint_sub_reas_ids = implode(", ", $level_1_service_sub_reason_ids[$service_lvl2_key]);
                }
                $level_2_service_data[] = [
                    'user_id' => $level_1_service_user_ids[$service_lvl2_key],
                    'reason_ids' => $reason_id_service_1,
                    'sub_reason_ids' => $level_2_complaint_sub_reas_ids,
                    'tat' => $level_1_service_tat,
                    'hours' => $level_1_service_tat,
                    'level' => $service_level_1,
                    'type' => $service_type_1,
                    'created_at' => time(),
                    'created_by' => Auth::id(),
                ];
            }
            ## insert into table matrix
            EscalationMatrix::insert($level_2_service_data);
        }
        echo "<pre>";
        print_r($request->post());
        echo "</pre>";
        dd();
    }

    ## get sub reason against reason id
    public function getSubReasons(Request $request)
    {

        $status = false;
        $message = 'No Sub Reason Found!';
        $data = '';

        $reason_id = $request->post('reason_id');
        $sub_reasons = DB::table('sub_reasons')->where('reason_id', $reason_id)->get();
        if ($sub_reasons->count() > 0) {
            foreach ($sub_reasons as $sub_reason) {
                $data .= '<option value="' . $sub_reason->id . '">' . $sub_reason->name . '</option>';
            }
        }
        echo $data;
        die();
    }

}