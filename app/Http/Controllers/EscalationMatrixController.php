<?php

namespace App\Http\Controllers;

use App\Models\EscalationMatrix;
use App\Models\EscalationMatrixLog;
use App\Models\Region;
use App\Models\Category;
use App\Models\TicketType;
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

        ## get all regions
        $regions = Region::select('id', 'name')->where('is_active','Y')->orderBy('name', 'asc')->get();
        $ticket_types = TicketType::select('id', 'name','short_name')->where('is_active','Y')->orderBy('name', 'asc')->get();
        $hideSidebar = 1;
        $hide_back_route_name = true;
         return view($this->view_folder . '.manage', compact(
            'hide_back_route_name',   'hideSidebar',
            'page_title',
            'regions',
            'ticket_types'
        ));
    }

    ## generate html against escalation type
    public function ajaxPrepareHtml(Request $request)
    {
        $short_name = $request->short_name;
        $type = $request->short_name;

        $ticket_types = TicketType::where('short_name', $short_name)->first();
        $regions = Region::get();
        $users = User::get();
        ## set level against all matrix
        if ($short_name == "inf") {
            $forms[$short_name] = array(
                "init" => "On Initiation",
                //"first" => "First Level"
            );
        } else {
            $forms[$short_name] = array(
                "init" => "On Initiation",
                "first" => "First Level",
                "second" => "Second Level",
            );
        }

        $dataForms = EscalationMatrix::select('type')->where('type', 'like', '%' . $short_name . '%')->orderBy('type', 'asc')->groupBy('type')->get();
        $data = array();
        foreach ($dataForms as $f) {
            $res = EscalationMatrix::where('type', 'like', '%' . $f->type . '%')->get();
            $d = array();
            foreach ($res as $row) {
                $d[] = $row;
            }
            $data[$f->type] = $d;
        }
        return view($this->view_folder . '.cc_escalation_matrix', compact(
            'type',
            'ticket_types',
            'users',
            'short_name',
            'regions',
            'forms',
            'data'
        ))->render();
    }

    ## delete and create combination of reasons and sub-reasons matrix
    public function store(Request $request)
    {

        try {
            $formid  = $request->post('formid');
            $type_id = $request->post('type_id');

            $post_all_form_data = $request->post($formid);
            $is_pass = true; 
            $campuses = [];
            $regions = [];
            $user_ids = [];

            # check if users enter multiple same data rows then error comes up
            $errors = [];
            $i=1;
            $flag=0;
            foreach ($post_all_form_data as $key => $val) {
                $region_id = $val['region'];
                $campus_id = $val['campus'];
                if(!empty($val['user_ids'])){
                    $user_id   = $val['user_ids'];
                }
               if ( $region_id  == '') {
                    $errors[] = "Region is Missing at row ".$i.'<br>';
               }
               if ($campus_id == '') {
                    $errors[] = "Campus is Missing at row ".$i.'<br>';
               }
                 if ( $user_id == '') {
                    $errors[] = "User is Missing at row ".$i.'<br>';
               }
               
               if( empty($errors)){
                    if(isset($validation) && count($validation)>0 )
                    {
                        foreach($validation as $v)
                        {
                            $diff_region_id = array_diff($region_id, $v['region_id']);
                            $diff_campus    = array_diff($campus_id, $v['campus']);
                            if (!empty($v['user_ids'])) {
                                $diff_user_ids = array_diff($user_id, $v['user_ids']);
                            } else {
                                $diff_user_ids = $user_id;
                            }

                            if(count($diff_region_id)!=count($region_id) && count($diff_campus)!=count($campus_id) && count($diff_user_ids)!=count($user_id))
                            {   
                                $errors[$i] = "Duplication exist at row ".$i;
                            }
                        }
                    }
                $validation[$i]['region_id'] = $val['region'] ; 
                $validation[$i]['campus'] = $val['campus'] ; 
                if(!empty($val['user_ids'])){
                    $validation[$i]['user_ids'] = $val['user_ids'] ; 
                }
                }   
                $i++;
            }

            if (count($errors)>0){
                echo ' <div class="row">
                <div class="col-md-12">
                <div class="alert alert-danger">';
                foreach ($errors as $error){
                    echo $error;
                }
                echo  '</div>
                </div>
                </div>';
                die();
                exit();
            }

            if ($formid == "") {
                $message = 'Form ID is required!';
                $class = 'danger';
                echo ' <div class="row">
                <div class="col-md-12">
                <div class="alert alert-' . $class . '">
                ' . $message . '
                </div>
                </div>
                </div>';
                exit();
            }

            $insert_data = $request->post($formid);
            $get_level_explode = explode('_', $formid);
            $get_level = $get_level_explode[1];
            if ($get_level == 'init') {
                $level = 0;
            } elseif ($get_level == 'first') {
                $level = 1;
            }
            elseif ($get_level == 'second') {
             $level = 2;
         }

         if (count($insert_data) > 0) {
            DB::beginTransaction();
            ## delete all previous record against selected form
            $del = EscalationMatrix::where('level', $level)->where('type', $formid)->delete();
            $level_2_service_data = [];
            $level_2_service_data_log = [];
            foreach ($insert_data as $key => $insert) {

                $region = $insert['region'];
                $campus = $insert['campus'];
                if (!empty($insert['user_ids'])) {
                    $user_ids = $insert['user_ids'];
                }
                if ( isset($insert['hours']) && $insert['hours'] == '') {
                    echo ' <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-danger">
                                        Hours is Missing at row '.($key+1).' 
                                    </div>
                                </div>
                            </div>';
                            die;
                }

                if(isset($insert['hours'])){
                    $hours = $insert['hours'];
                }else{
                    $hours=0;
                }
                $region_ids = '';
                if ($region) {
                    $region_ids = implode(",", $region);
                }
                $campus_ids = '';
                if ($campus) {
                    $campus_ids = implode(",", $campus);
                }

                $users_ids = '';
                if ($campus) {
                    $users_ids = implode(",", $user_ids);
                }

                $level_2_service_data[] = [
                    'user_ids' => $users_ids,
                    'region_ids' => $region_ids,
                    'campus_ids' => $campus_ids,
                    'tat' => $hours * 3600,
                    'hours' => $hours,
                    'level' => $level,
                    'type' => $formid,
                    'type_id' => $type_id,
                    'created_at' => time(),
                    'created_by' => Auth::id(),
                ];

                    ## generate log every time
                $level_2_service_data_log[] = [
                    'user_ids' => $users_ids,
                    'region_ids' => $region_ids,
                    'campus_ids' => $campus_ids,
                    'tat' => $hours * 3600,
                    'hours' => $hours,
                    'level' => $level,
                    'type' => $formid,
                    'type_id' => $type_id,
                    'created_at' => time(),
                    'created_by' => Auth::id(),
                    'log_time_id' => time(),
                    'log_action' => 'create',
                    'log_created_by' => Auth::id(),
                ];
            }
                ## insert into table matrix
            $insert = EscalationMatrix::insert($level_2_service_data);

                ## save into log data
            EscalationMatrixLog::insert($level_2_service_data_log);
            DB::commit();
            if ($insert) {
                $message = "Data has been added successfully";
                $class = 'success';
            } else {
                $message = 'Database Error!';
                $class = 'danger';
            }

        } else {
            $message = 'No Record Selected!';
            $class = 'danger';
        }
        echo ' <div class="row">
        <div class="col-md-12">
        <div class="alert alert-' . $class . '">
        ' . $message . '
        </div>
        </div>
        </div>';
        die();
    } catch (\Exception $e) {
        DB::rollback();
        /* exception message */
        $message = $e->getMessage();
        $class = 'danger';
        echo ' <div class="row">
        <div class="col-md-12">
        <div class="alert alert-' . $class . '">
        ' . $message . '
        </div>
        </div>
        </div>';
    }
    die();
}

public function roleSensitiveView(Request $request)
{
    $page_title             = "Sensitive Escalation Matrix";
    $escalations            = DB::table("city_school.role_sensitive_escalation")->get();

    ## get all regions
    $regions                = Region::select('id', 'name')->where('is_active','Y')->orderBy('name', 'asc')->get();
    $roleSensitive_users    = User::whereHas(
        'roles', function($q){
            $q->where('title', 'Sensitive');
        }
    )->get();                
    return view($this->view_folder . '.sensitive', compact(
        'page_title',
        'regions',
        'roleSensitive_users',
        'escalations'
    ));
}


public function role_sensitive_escalation_store(Request $request){
    
    try{
        
        $data   = [];
        $data["alpha_user_ids"]  = ($request->has("alpha_user_ids"))? $request->get("alpha_user_ids"): [];
        
        $data["central_user_ids"]  = ($request->has("central_user_ids"))? $request->get("central_user_ids"): [];
        
        $data["northern_user_ids"]  = ($request->has("northern_user_ids"))? $request->get("northern_user_ids"): [];
    
        $data["southern_user_ids"]  = ($request->has("southern_user_ids"))? $request->get("southern_user_ids"): [];

        $data_arr       = [
            "1"=>implode(",", $data["alpha_user_ids"]),
            "2"=>implode(",", $data["central_user_ids"]),
            "3"=>implode(",", $data["northern_user_ids"]),
            "4"=>implode(",", $data["southern_user_ids"]),
        ];

        foreach($data_arr as $region_id=>$user_ids){
        
            $find   = DB::table("city_school.role_sensitive_escalation")->where("region_id", $region_id)->first();
            if($find){

                DB::table("city_school.role_sensitive_escalation")->where("region_id", $region_id)->update(["user_ids"=>$user_ids]);
            }else{
                DB::table("city_school.role_sensitive_escalation")->insert(["region_id"=>$region_id,"user_ids"=>$user_ids]);
            }
        }

        $message = "Data has been added successfully";
        $class = 'success';
        echo ' <div class="row">
        <div class="col-md-12">
        <div class="alert alert-' . $class . '">
        ' . $message . '
        </div>
        </div>
        </div>';
    }catch(\Exception $e){

    }
}
    ## get Campus against reason id
public function getCampus(Request $request)
{
    $status = false;
    $message = 'No Campus Found!';
    // $data = '<option value="">Select</option>';
    $data = '';
    $region_id = $request->post('region');

    $assigned_campus_ids = [];
    foreach (getUserAssignedCampus(Auth::user()->id) as $key => $value) {
        $assigned_campus_ids[] = $value->id;
    }

    $campuses = DB::table('campus')->where('region_id', $region_id)->whereIn('id', $assigned_campus_ids)->get();
    

    if ($campuses->count() > 0) {
        foreach ($campuses as $campus) {
            $data .= '<option value="' . $campus->id . '">' . $campus->name . '</option>';
        }
    }
    echo $data;
    die();
}

    ## get Campus against reason id
public function getCampusTickets(Request $request)
{
    $status = false;
    $message = 'No Campus Found!';
    $data = '';

    $region_id = $request->post('region');
    if ($region_id == "") {
        echo $data;
        die();
    }
    $campuses = DB::table('campus')->whereIn('region_id', $region_id)->where('ticket_flow','external')->get();
    if ($campuses->count() > 0) {
        foreach ($campuses as $campus) {
            $data .= '<option value="' . $campus->id . '">' . $campus->name . '</option>';
        }
    }
    echo $data;
    die();
}
    ## get Campus against reason id
public function ajax_get_campus_tickets(Request $request)
{
    $status = false;
    $message = 'No Campus Found!';
    $data = '';

    $region_id = $request->post('reason_id');
    $campuses = DB::table('campus')->where('reason_id', $region_id)->where('ticket_flow','external')->get();
    if ($campuses->count() > 0) {
        foreach ($campuses as $campus) {
            $data .= '<option value="' . $campus->id . '">' . $campus->name . '</option>';
        }
    }
    echo $data;
    die();
}

}