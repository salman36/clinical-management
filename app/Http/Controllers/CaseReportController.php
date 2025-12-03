<?php

namespace App\Http\Controllers;


use App\Models\CaseNotes;
use \App\Models\District;
use \App\Models\Lead;
use \App\Models\User;
use \App\Models\CaseFieldDetail;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
class CaseReportController extends Controller
{
    public function __construct()
    {
         $this->middleware('auth');

        // $this->middleware('acl:manage_ivrfiles');
        //$this->middleware('acl:view_reports')->only('index');
        // $this->middleware('acl:add_ivrfile')->only('create', 'store');
        // $this->middleware('acl:edit_ivrfile')->only('edit', 'update');
        // $this->middleware('acl:delete_ivrfile')->only('destroy');
    }
    
    
    public function buildCaseReportQuery($request)
    {
        //$leads = DB::table('leads_in');
        $leads = DB::table(DB::raw('leads_in ignore index(idx_parent_id)'));
        if ( !  Auth::user()->can('view_all_district') )
        {
            $user_district_ids = getUserDistricts('ids_arr');

            if($user_district_ids <> '')
            {
                $leads->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $leads->where("district_id", "");
            }
        }

        $leads->where('parent_id', '0');

        if ($request->has('date_start')&& !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) ) 
        {
            $leads->where('time_id', '>=', strtotime($request->get('date_start')));
            $leads->where('time_id', '<=', strtotime($request->get('date_end')));
        }

        if ($request->has('case_number')&& !empty($request->get('case_number'))) 
        {
            $leads->where('case_number', 'like', $request->get('case_number').'%');
        }

        if ($request->has('case_status')&& is_array($request->get('case_status')) && count($request->get('case_status')) > 0 ) 
        {
            $leads->whereIn('case_status',  $request->get('case_status'));
        }
         
        if ($request->has('district_id')&& is_array($request->get('district_id') ) ) 
        {
            $leads->whereIn('district_id', $request->get('district_id'));
        }

        if ($request->has('level1_case_nature_id')&& !empty($request->get('level1_case_nature_id'))) 
        {
            $leads->where('level1_case_nature_id',  $request->get('level1_case_nature_id'));
        }

        if ($request->has('cli')&& !empty($request->get('cli'))) 
        {
            $leads->where('cli', 'like', $request->get('cli').'%');
        }

        if ($request->has('agent')&& !empty($request->get('agent'))) 
        {
            $leads->where('agent', 'like', $request->get('agent'));
        }

        if ($request->has('caller_location')&& !empty($request->get('caller_location'))) 
        {
            $leads->where('caller_location', 'like', '%'. $request->get('caller_location').'%');
        }

           
        $leads->whereRaw("case_status is not null and case_status NOT IN ('invalid')");
        return $leads;
    }
    
    public function exportCaseReport(Request $request)
    {
        $date1_ts = strtotime($request->date_start);
        $date2_ts = strtotime($request->date_end);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);

        if ( $exct_diff  > 3){
            flash(__('messages.EXPORT_LIMIT'), "danger", "error");
            return back();
        }
        $colsNames = [
            'call_type' => 'Call Type',
            'case_number' => 'Case No.',
            'time_id' => 'Reporting Time',
            'case_status' => 'Status',
            'caller_name' => 'Caller Name',
            'police_circle' => 'Police Circle',
            'police_station' => 'Police Station',
            'cli' => 'Caller Number',
            'district' => 'District',
            'level1_case_nature' =>  'Case Nature',
            'level2_case_nature' => 'Level1',
            'level3_case_nature' => 'Level2',
            'dispatch_by' => 'Dispatch Owner',
            'caller_location' => 'Locaiton',
            'reopen_count' => 'Re-Open Count',
            'first_dispatch_time' => 'First Dispatch Time',
            'first_arrival_time' => 'First Arrival Time',
            'feedback_time' => 'Last Feedback Time',
            'response_time' => 'Response Time',
            'response_level' =>'Response Level',
            'breach' =>'Breach',
            'caller_feedback' => 'Caller Feedback',
            'caller_feedback_comments' => 'Caller Feedback Comments',
            'caller_feedback_attempts' => 'Caller Feedback Attempts',
            'caller_feedback_modify_at' => 'Caller Feedback Time',
            'agent' => 'Agent',
            'caller_name' => 'Caller Name',
            'feedback_comment_first' => 'First Arrival Feedback Description',
            'feedback_comment_last'=> 'Last Feedback Description',
            'cro_comments' => 'Case Description'
        ];
        $visColumns = json_decode($request->get('cols_vis'));
//        $visColumns[] = 'first_dispatch_time';
//        $visColumns[] = 'first_arrival_time';
//        $visColumns[] = 'feedback_time';
//        dd($visColumns);

        $leads = $this->buildCaseReportQuery($request);
        $sortCol = $request->get('sort_col', 'time_id');
        $sortDir = $request->get('sort_dir', 'desc');

        $leads->orderBy($sortCol, $sortDir);

        $rows = $leads->get();



        $tmpFile = storage_path() . '/download-' . microtime() . '.csv';
        $fp = fopen($tmpFile, 'w');

        $headers = [];

//        foreach($visColumns as $visCol)
//        {
//            if($visCol=="actions")
//            {
//                continue;
//            }
//            $headers[] = $colsHumanNames[$visCol];
//        }
        foreach($colsNames as $key=>$val)
        {
            $headers[] = $val;
        }
//        dd($headers);
        fputcsv($fp, $headers);

        foreach($rows as $row)
        {
            $data = [];

            foreach($colsNames as $colKey=>$colVal)
            {
                $val = $row->$colKey;
                switch($colKey)
                {
                    case "time_id":
                        $val = date("d-m-Y H:i:s", $val);
                        break;
                    case "first_dispatch_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case  "breach":
                        if ($row->response_level_time > 0){

                            if ($row->first_arrival_time > 0 )
                            {
                                $val = (($row->first_arrival_time - $row->first_dispatch_time ) > $row->response_level_time ? 'Yes' : 'No');
                            }
                            else
                            {
                                $val =  ( time() > ($row->first_dispatch_time + $row->response_level_time)  ? 'Yes' : '-');
                            }

                        }else{
                            $val ='-';
                        }
                        break;
                    case "first_arrival_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "feedback_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "feedback_comment_first":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,0);
                        break;
                    case "feedback_comment_last":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,1);
                        break;
                    case "response_time":
                        $responseTime  = ($row->first_arrival_time>0 && $row->first_dispatch_time>0? $row->first_arrival_time-$row->first_dispatch_time:0);
                        $val = ($responseTime>0?gettime($responseTime):"00:00:00");
                        break;
                    case "case_status":
                        $val = ucfirst($val);
                        break;
                    case "caller_name":
                        $val = ucfirst($val);
                        break;
                    case "caller_feedback_modify_at":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "call_type":
                        $val = ucfirst($val);
                        break;
                }

                $data[] = $val;
            }

            fputcsv($fp, $data);
        }

        fclose($fp);


        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="case_reports.csv"');
        echo file_get_contents($tmpFile);


        unlink($tmpFile);
    }
    public function exportSosCaseReport(Request $request)
    {
        $date1_ts = strtotime($request->date_start);
        $date2_ts = strtotime($request->date_end);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);

        if ( $exct_diff  > 3){
            flash(__('messages.EXPORT_LIMIT'), "danger", "error");
            return back();
        }
        $colsNames = [
            'call_type' => 'Call Type',
            'case_number' => 'Case No.',
            'time_id' => 'Reporting Time',
            'case_status' => 'Status',
            'caller_name' => 'Caller Name',
            'police_circle' => 'Police Circle',
            'police_station' => 'Police Station',
            'cli' => 'Caller Number',
            'district' => 'District',
            'level1_case_nature' =>  'Case Nature',
            'level2_case_nature' => 'Level1',
            'level3_case_nature' => 'Level2',
            'dispatch_by' => 'Dispatch Owner',
            'caller_location' => 'Locaiton',
            'reopen_count' => 'Re-Open Count',
            'first_dispatch_time' => 'First Dispatch Time',
            'first_arrival_time' => 'First Arrival Time',
            'feedback_time' => 'Last Feedback Time',
            'response_time' => 'Response Time',
            'response_level' =>'Response Level',
            'breach' =>'Breach',
            'caller_feedback' => 'Caller Feedback',
            'caller_feedback_comments' => 'Caller Feedback Comments',
            'caller_feedback_attempts' => 'Caller Feedback Attempts',
            'caller_feedback_modify_at' => 'Caller Feedback Time',
            'agent' => 'Agent',
            'caller_name' => 'Caller Name',
            'feedback_comment_first' => 'First Arrival Feedback Description',
            'feedback_comment_last'=> 'Last Feedback Description',
            'cro_comments' => 'Case Description'
        ];
        $visColumns = json_decode($request->get('cols_vis'));
//        $visColumns[] = 'first_dispatch_time';
//        $visColumns[] = 'first_arrival_time';
//        $visColumns[] = 'feedback_time';
//        dd($visColumns);

        $leads = $this->buildCaseReportQuery($request);
        $sortCol = $request->get('sort_col', 'time_id');
        $sortDir = $request->get('sort_dir', 'desc');

        $leads->orderBy($sortCol, $sortDir);

        $rows = $leads->get();



        $tmpFile = storage_path() . '/download-' . microtime() . '.csv';
        $fp = fopen($tmpFile, 'w');

        $headers = [];

//        foreach($visColumns as $visCol)
//        {
//            if($visCol=="actions")
//            {
//                continue;
//            }
//            $headers[] = $colsHumanNames[$visCol];
//        }
        foreach($colsNames as $key=>$val)
        {
            $headers[] = $val;
        }
//        dd($headers);
        fputcsv($fp, $headers);

        foreach($rows as $row)
        {
            $data = [];

            foreach($colsNames as $colKey=>$colVal)
            {
                $val = $row->$colKey;
                switch($colKey)
                {
                    case "time_id":
                        $val = date("d-m-Y H:i:s", $val);
                        break;
                    case "first_dispatch_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case  "breach":
                        if ($row->response_level_time > 0){

                            if ($row->first_arrival_time > 0 )
                            {
                                $val = (($row->first_arrival_time - $row->first_dispatch_time ) > $row->response_level_time ? 'Yes' : 'No');
                            }
                            else
                            {
                                $val =  ( time() > ($row->first_dispatch_time + $row->response_level_time)  ? 'Yes' : '-');
                            }

                        }else{
                            $val ='-';
                        }
                        break;
                    case "first_arrival_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "feedback_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "feedback_comment_first":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,0);
                        break;
                    case "feedback_comment_last":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,1);
                        break;
                    case "response_time":
                        $responseTime  = ($row->first_arrival_time>0 && $row->first_dispatch_time>0? $row->first_arrival_time-$row->first_dispatch_time:0);
                        $val = ($responseTime>0?gettime($responseTime):"00:00:00");
                        break;
                    case "case_status":
                        $val = ucfirst($val);
                        break;
                    case "caller_name":
                        $val = ucfirst($val);
                        break;
                    case "caller_feedback_modify_at":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "call_type":
                        $val = ucfirst($val);
                        break;
                }

                $data[] = $val;
            }

            fputcsv($fp, $data);
        }

        fclose($fp);

        $date  = date('Y-m-d h:i');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="SOS_case_reports"'.$date.'".csv"');
        echo file_get_contents($tmpFile);


        unlink($tmpFile);
    }

    public function exportFeedbackCaseReport(Request $request)
    {

        $date1_ts = strtotime($request->date_start);
        $date2_ts = strtotime($request->date_end);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);

        if ( $exct_diff  > 3){
            flash(__('messages.EXPORT_LIMIT'), "danger", "error");
        return back();
        }
        $colsNames = [

            'call_type' => 'Call Type',
            'case_number' => 'Case No.',
            'time_id' => 'Reporting Time',
            'case_status' => 'Status',
            'caller_name' => 'Caller Name',
            'police_circle' => 'Police Circle',
            'police_station' => 'Police Station',
            'cli' => 'Caller Number',
            'district' => 'District',
            'level1_case_nature' =>  'Case Nature',
            'level2_case_nature' => 'Level1',
            'level3_case_nature' => 'Level2',
            'dispatch_by' => 'Dispatch Owner',
            'caller_location' => 'Locaiton',
            'reopen_count' => 'Re-Open Count',
            'first_dispatch_time' => 'First Dispatch Time',
            'first_arrival_time' => 'First Arrival Time',
            'feedback_time' => 'Last Feedback Time',
            'response_time' => 'Response Time',
            'response_level' =>'Response Level',
            'breach' =>'Breach',
            'caller_feedback' => 'Caller Feedback',
            'caller_feedback_comments' => 'Caller Feedback Comments',
            'caller_feedback_attempts' => 'Caller Feedback Attempts',
            'caller_feedback_modify_at' => 'Caller Feedback Time',
            'agent' => 'Agent',
            'caller_name' => 'Caller Name',
            'feedback_comment_first' => 'First Arrival Feedback Description',
            'feedback_comment_last'=> 'Last Feedback Description',
            'cro_comments' => 'Case Description'
        ];
        $visColumns = json_decode($request->get('cols_vis'));
//        $visColumns[] = 'first_dispatch_time';
//        $visColumns[] = 'first_arrival_time';
//        $visColumns[] = 'feedback_time';
//        dd($visColumns);

        $leads = $this->buildFeebackCaseReportQuery($request);
        $sortCol = $request->get('sort_col', 'time_id');
        $sortDir = $request->get('sort_dir', 'desc');
        
        $leads->orderBy($sortCol, $sortDir);
        $rows = $leads->get();
        
        
        
        $tmpFile = storage_path() . '/download-' . microtime() . '.csv';
        $fp = fopen($tmpFile, 'w');
        
        $headers = [];

//        foreach($visColumns as $visCol)
//        {
//            if($visCol=="actions")
//            {
//                continue;
         // }
//            $headers[] = $colsHumanNames[$visCol];
//        }
         foreach($colsNames as $key=>$val)
         {
             $headers[] = $val;
         }
       // dd($headers);
        fputcsv($fp, $headers);
        
        foreach($rows as $row)
        {
            $data = [];
            
            foreach($colsNames as $colKey=>$colVal)
            {
                $val = $row->$colKey;
                switch($colKey)
                {
                    case "time_id":
                        $val = date("d-m-Y H:i:s", $val);
                        break;
                    case "first_dispatch_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case  "breach":
                        if ($row->response_level_time > 0){

                            if ($row->first_arrival_time > 0 )
                            {
                                 $val = (($row->first_arrival_time - $row->first_dispatch_time ) > $row->response_level_time ? 'Yes' : 'No');
                            }
                            else
                            {
                               $val =  ( time() > ($row->first_dispatch_time + $row->response_level_time)  ? 'Yes' : '-');
                            }

                        }else{
                            $val ='-';
                        }
                        break;
                    case "first_arrival_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "feedback_time":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                        case "feedback_comment_first":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,0);
                        break;
                    case "feedback_comment_last":
                        $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,1);
                        break;
                    case "response_time":
                        $responseTime  = ($row->first_arrival_time>0 && $row->first_dispatch_time>0? $row->first_arrival_time-$row->first_dispatch_time:0);
                        $val = ($responseTime>0?gettime($responseTime):"00:00:00");
                        break;
                     case "case_status":
                        $val = ucfirst($val);
                        break;
                        case "caller_name":
                        $val = ucfirst($val);
                        break;
                    case "caller_feedback_modify_at":
                        $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                        break;
                    case "call_type":
                        $val = ucfirst($val);
                        break;
                }
                
                $data[] = $val;
            }

            fputcsv($fp, $data);
        }
        
        fclose($fp);
        
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="feedback_case_reports.csv"');
        echo file_get_contents($tmpFile);

        
        unlink($tmpFile);
    }
    public function buildFeebackCaseReportQuery($request)
    {
       $leads = DB::table(DB::raw('leads_in'));

        if ( !Auth::user()->can('view_all_district') )
        {
            $user_district_ids = getUserDistricts('ids_arr');

            if($user_district_ids <> '')
            {
                $leads->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $leads->where("district_id", "");
            }
        }
    
        if (isset($request->case_number) && !empty($request->case_number))
        {
            $leads->where('case_number', 'like', $request->case_number . '%');
        }
        else
        {
            if (isset($request->date_start) && !empty($request->date_start) && isset($request->date_end) && !empty($request->date_end))
            {
                $leads->where('time_id', '>=', strtotime($request->date_start));
                $leads->where('time_id', '<=', strtotime($request->date_end));
            }
    
            if (isset($request->district_id) && is_array($request->district_id))
            {
                $leads->whereIn('district_id', $request->district_id);
            }
    
            if (isset($request->level1_case_nature_id) && !empty($request->level1_case_nature_id))
            {
                $leads->where('level1_case_nature_id',  $request->level1_case_nature_id);
            }
    
            if (isset($request->cli) && !empty($request->cli))
            {
                $leads->where('cli', $request->cli);
            }
    
            if (isset($request->feedback_category) && !empty($request->feedback_category))
            {
                if($request->feedback_category == 'pending')
                {
                    $leads->whereRaw('caller_feedback IS NULL'); // it shows cases for which feedback has not been taken
                }
                elseif($request->feedback_category == 'processed')
                {
                    $leads->whereRaw('caller_feedback IS NOT NULL');
                }
            }
        }
    
        $leads->where('case_status','closed'); // only closed cases are allowed to take feedback on
        
        $datatable_order = 0;
        
        if ($request->order && !empty($request->order))
        {
            $order = $request->order;
            
            if(isset($order[0]['column']))
            {
                $datatable_order = 1;
            }
        }
        
        if( ! $datatable_order )
        {
            $leads->orderBy('time_id', 'desc');
        }
        return $leads;
    }
      public function makeFeedbackCommentsFormat($row_data,$index)
    {
        $data = '';
        if(empty($row_data))
        {
            $data = '-';
        }
        else
        {
            $row_data = json_decode($row_data);

            // this makes sure that the row_data contains only JSON
            if (json_last_error() === JSON_ERROR_NONE)
            {
                if ($index == 0) {// for first feedback
                    $i = 0;
                    foreach ($row_data as $single_feedback) {
                        if ($i == 0) {
                            return       $data = isset($single_feedback->feedback) ? $single_feedback->feedback : '-';
                        }
                        $i++;
                    }
                }elseif ($index == 1){ // for last feedback
                    $i = 0;
                    $len = count($row_data);
                    foreach ($row_data as $single_feedback) {
                        if ($i == $len - 1) {
                            return        $data = isset($single_feedback->feedback) ? $single_feedback->feedback : '-';

                        }
                        $i++;
                    }
                }
            }

        }
        return $data;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $list  = "Case Report";
        $page_title = "Case Report";
       
        
        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';

        $user_districts = getUserDistricts();
        $level1_case_natures = DB::table('level1_case_natures')->where('active', '1')->get();
        $case_statuses = DB::table('case_status')->where('active', '1')->where('name','!=', 'invalid')->get();
        $hideSidebar = 1;
        $districts = District::where('active', '1')->get();
        return View('case_reports.case_report',compact('page_title','districts','list','user_districts', 'level1_case_natures', 'case_statuses', 'hideSidebar', 'global_heading_bar_right_button'));
    }
    public function sosIndex(){
        $list  = "SOS Case Report";
        $page_title = "SOS Case Report";


        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';

        $user_districts = getUserDistricts();
        $level1_case_natures = DB::table('level1_case_natures')->where('active', '1')->get();
        $case_statuses = DB::table('case_status')->where('active', '1')->where('name','!=', 'invalid')->get();
        $hideSidebar = 1;
        $districts = District::where('active', '1')->get();
        return View('case_reports.sos_case_report',compact('page_title','districts','list','user_districts', 'level1_case_natures', 'case_statuses', 'hideSidebar', 'global_heading_bar_right_button'));
    }
    public function ReportData(Request $request)
    {
        $leads = DB::table(DB::raw('leads_in IGNORE INDEX (idx_parent_id,idx_district)'));

        if ( !  Auth::user()->can('view_all_district') )
            {
                $user_district_ids = getUserDistricts('ids_arr');
                if($user_district_ids <> '')
                {
                    $leads->whereIn("district_id", $user_district_ids);
                }
                else
                {
                    $leads->where("district_id", "");
                }
            }

            $leads->where('parent_id', '0');

            if ($request->has('date_start')&& !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) ) {
                $leads->where('time_id', '>=', strtotime($request->get('date_start')));
                $leads->where('time_id', '<=', strtotime($request->get('date_end')));
            }

            if ($request->has('case_number')&& !empty($request->get('case_number'))) {
                $leads->where('case_number', 'like', $request->get('case_number').'%');
            }

            if ($request->has('case_status')&& is_array($request->get('case_status')) && count($request->get('case_status')) > 0 ) {
                $leads->whereIn('case_status',  $request->get('case_status'));
            }
//            else
//            {
//                $leads->where('case_status', '!=', 'closed');
//            }

            if ($request->has('district_id')&& is_array($request->get('district_id') ) ) {
                $leads->whereIn('district_id', $request->get('district_id'));
            }

            if ($request->has('level1_case_nature_id')&& !empty($request->get('level1_case_nature_id'))) {
                $leads->where('level1_case_nature_id',  $request->get('level1_case_nature_id'));
            }

            if ($request->has('cli')&& !empty($request->get('cli'))) {
                $leads->where('cli', 'like', $request->get('cli').'%');
            }



            if ($request->has('agent')&& !empty($request->get('agent'))) {
                $leads->where('agent', 'like', '%'. $request->get('agent').'%');
            }

            if ($request->has('caller_location')&& !empty($request->get('caller_location'))) {
                $leads->where('caller_location', 'like', '%'. $request->get('caller_location').'%');
            }

            $datatable_order = 0;
            if ($request->has('order')&& !empty($request->get('order'))) {
                $order = $request->get('order');
                if(isset($order[0]['column']))
                {
                    $datatable_order = 1;
                }
            }

            if( ! $datatable_order ){
                $leads->orderBy('time_id', 'desc');
            }

            $leads->whereRaw("case_status is not null and case_status NOT IN ('invalid')");

            return DataTables::of($leads)
                ->editColumn('call_type', function ($lead) {
                    $call_type_html = "";
                    if($lead->call_type=="Inbound")
                    {
                        $call_type_html = '<i class="glyphicon glyphicon-earphone" style="width: 5px !important;"></i>';
                    }
                    return $call_type_html;
                })
            -> editColumn('response_time', function ($lead) {
                $responseTime  = ($lead->first_arrival_time>0 && $lead->first_dispatch_time>0?$lead->first_arrival_time-$lead->first_dispatch_time:0);
                return  ($responseTime>0?gettime($responseTime):"00:00:00");
            })
            -> editColumn('caller_feedback_modify_at', function ($lead) {
                $feedbackTime  = ($lead->caller_feedback_modify_at>0?date("d-m-Y H:i:s",$lead->caller_feedback_modify_at):"");
                return  $feedbackTime;
            })
            ->editColumn('time_id', function ($lead) {
                return date('d-m-Y H:i:s', $lead->time_id);
            })
            ->editColumn('first_dispatch_time', function ($lead) {
                    return ($lead->first_dispatch_time!=""?date('d-m-Y H:i:s', $lead->first_dispatch_time):"-");
            })
            ->editColumn('first_arrival_time', function ($lead) {
                return ($lead->first_arrival_time!=""?date('d-m-Y H:i:s', $lead->first_arrival_time):"-");
            })
            ->editColumn('feedback_time', function ($lead) {
                return ($lead->feedback_time!=""?date('d-m-Y H:i:s', $lead->feedback_time):"-");
            })
            ->editColumn('caller_name', function ($lead) {

                return ucfirst($lead->caller_name);
            })
            ->editColumn('police_station', function ($lead) {

                $police_station = $lead->police_station;
                if(strlen($police_station)> 15 ){
                    $police_station = trim($police_station);
                    $police_station = mb_substr($police_station,0,13)."..";
                    return '<div class="btn-toolbar" title="'.strip_tags($lead->police_station).'">'.$police_station .'</div>';
                }

                return $police_station;
            })
            ->editColumn('dispatch_by', function ($lead) {

                $dispatch_by = $lead->dispatch_by;
                if(strlen($dispatch_by)> 15 ){
                    $dispatch_by = trim($dispatch_by);
                    $dispatch_by = substr($dispatch_by,0,13)."..";
                    return '<div title="'.strip_tags($lead->dispatch_by).'">'.$dispatch_by .'</div>';
                }

                return $dispatch_by;
            })
            ->editColumn('level2_case_nature', function ($lead) {

                $level2_case_nature = $lead->level2_case_nature;
                if(strlen($level2_case_nature)> 15 ){
                    $level2_case_nature = trim($level2_case_nature);
                    $level2_case_nature = mb_substr($level2_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level2_case_nature).'">'.$level2_case_nature .'</div>';
                }

                return $level2_case_nature;
            })
            ->editColumn('level3_case_nature', function ($lead) {

                $level3_case_nature = $lead->level3_case_nature;
                if(strlen($level3_case_nature)> 15 ){
                    $level3_case_nature = trim($level3_case_nature);
                    $level3_case_nature = mb_substr($level3_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level3_case_nature).'">'.$level3_case_nature .'</div>';
                }

                return $level3_case_nature;
            })
            ->editColumn('caller_location', function ($lead) {

                $caller_location = $lead->caller_location;
                if(strlen($caller_location)> 15){
                    $caller_location = trim($caller_location);
                    $caller_location = mb_substr($caller_location,0,13)."..";
                    return '<div title="'.strip_tags($lead->caller_location).'">'.$caller_location .'</div>';
                }

                return $caller_location;
            })
            ->editColumn('case_status', function ($lead) {

                return ucfirst($lead->case_status);
            })->editColumn('response_level', function ($lead) {

                return ucfirst( ($lead->response_level != '' ? $lead->response_level: '-'));
            })->editColumn('breach', function ($lead) {
                    if ($lead->response_level_time > 0){

                        if ($lead->first_arrival_time > 0 )
                        {
                            return $breach = (($lead->first_arrival_time - $lead->first_dispatch_time ) > $lead->response_level_time ? 'Yes' : 'No');
                        }
                        else
                        {
                            return $breach =  ( time() > ($lead->first_dispatch_time + $lead->response_level_time)  ? 'Yes' : '-');
                        }

                    }else{
                        return '-';
                    }
            })->addColumn('actions', function ($lead){
                $actions = '';
//                 $actions .= '<a class="btn btn-info btn-sm action-btn" href="#" onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title="View Detail"><i class="fa fa-eye"></i></a>&nbsp;';
                 $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title="View Detail"><i class="fa fa-eye"></i>';
               if(Auth::user()->can('change_dispatcher') || isSuperAdmin() &&  in_array($lead->case_status, ['accepted', 'dispatching', 'dispatched','feedback'])){
                    $actions .= '<a  href="#" data-toggle="modal" data-toggle="tooltip" title="Change Dispatcher Owner" class="dispatcher_id" data-target="#myModal" data-lead_id="'.$lead->lead_id.'"><i class="fa fa-pencil"></i> </a>';
                }
                 if (!empty($lead->lat && $lead->long) ) {
//                     $actions .= '<a class="btn btn-success btn-sm action-btn "  onclick="view_gis('.$lead->lead_id.')" data-toggle="tooltip" title="View Feilds Detail"><i class="fa fa-map-marker"></i></a>&nbsp;';
                     $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="view_gis('.$lead->lead_id.')" data-toggle="tooltip" title="View Field Detail"><i class="fa fa-map-marker"></i>';
               }
                if((Auth::user()->can('change_district') || isSuperAdmin()) &&  in_array($lead->case_status, ['accepted', 'dispatching', 'dispatched','feedback'])){
                    $actions .= '<a style="margin:0 4px;"  href="#" data-district="'.$lead->district.'" data-lead_id="'.$lead->lead_id.'" data-toggle="modal" data-toggle="tooltip" title="Change District" class="districtid" data-target="#distModal" data-case_number="'.$lead->case_number.'"><i class="fa fa-pencil-square"></i> </a>';
                }
                # only merge parent case, close case will not merge
                if(intval($lead->parent_id) == 0 && in_array($lead->case_status, ['accepted', 'dispatching', 'dispatched','feedback']))
                {
                    if (Auth::user()->can('merge_case') || isSuperAdmin() ) {
//                        $actions .= '<a class="btn btn-info btn-sm action-btn" onclick="open_merge(' . $lead->lead_id . ')"  data-toggle="tooltip" title="Associate Case"><i class="fa fa-code-fork"></i></a>&nbsp;';
                        $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="open_merge(' . $lead->lead_id . ')"  data-toggle="tooltip" title="Associate Case"><i class="fa fa-code-fork"></i>';
                    }
                }

               return $actions;
           })
            ->rawColumns(['call_type','actions','police_station','level1_case_nature','level2_case_nature','level3_case_nature','dispatch_by', 'caller_location'])
            ->make(TRUE);
        }
    public function SosReportData(Request $request)
    {
        $leads = DB::table(DB::raw('leads_in ignore index(idx_parent_id)'));

        if ( !  Auth::user()->can('view_all_district') )
        {
            $user_district_ids = getUserDistricts('ids_arr');
            if($user_district_ids <> '')
            {
                $leads->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $leads->where("district_id", "");
            }
        }

        $leads->where('parent_id', '0');

        if ($request->has('date_start')&& !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) ) {
            $leads->where('time_id', '>=', strtotime($request->get('date_start')));
            $leads->where('time_id', '<=', strtotime($request->get('date_end')));
        }

        if ($request->has('case_number')&& !empty($request->get('case_number'))) {
            $leads->where('case_number', 'like', $request->get('case_number').'%');
        }

        if ($request->has('case_status')&& is_array($request->get('case_status')) && count($request->get('case_status')) > 0 ) {
            $leads->whereIn('case_status',  $request->get('case_status'));
        }
//            else
//            {
//                $leads->where('case_status', '!=', 'closed');
//            }

        if ($request->has('district_id')&& is_array($request->get('district_id') ) ) {
            $leads->whereIn('district_id', $request->get('district_id'));
        }


        if ($request->has('cli')&& !empty($request->get('cli'))) {
            $leads->where('cli', 'like', $request->get('cli').'%');
        }



        if ($request->has('agent')&& !empty($request->get('agent'))) {
            $leads->where('agent', 'like', '%'. $request->get('agent').'%');
        }

        if ($request->has('caller_location')&& !empty($request->get('caller_location'))) {
            $leads->where('caller_location', 'like', '%'. $request->get('caller_location').'%');
        }

        $datatable_order = 0;
        if ($request->has('order')&& !empty($request->get('order'))) {
            $order = $request->get('order');
            if(isset($order[0]['column']))
            {
                $datatable_order = 1;
            }
        }

        if( ! $datatable_order ){
            $leads->orderBy('time_id', 'desc');
        }
	$leads->where('level1_case_nature_id', 12);
        $leads->whereRaw("case_status is not null and case_status NOT IN ('invalid')");

        return DataTables::of($leads)
            ->editColumn('call_type', function ($lead) {
                $call_type_html = "";
                if($lead->call_type=="Inbound")
                {
                    $call_type_html = '<i class="glyphicon glyphicon-earphone" style="width: 5px !important;"></i>';
                }
                return $call_type_html;
            })
            -> editColumn('response_time', function ($lead) {
                $responseTime  = ($lead->first_arrival_time>0 && $lead->first_dispatch_time>0?$lead->first_arrival_time-$lead->first_dispatch_time:0);
                return  ($responseTime>0?gettime($responseTime):"00:00:00");
            })
            -> editColumn('caller_feedback_modify_at', function ($lead) {
                $feedbackTime  = ($lead->caller_feedback_modify_at>0?date("d-m-Y H:i:s",$lead->caller_feedback_modify_at):"");
                return  $feedbackTime;
            })
            ->editColumn('time_id', function ($lead) {
                return date('d-m-Y H:i:s', $lead->time_id);
            })
            ->editColumn('first_dispatch_time', function ($lead) {
                return ($lead->first_dispatch_time!=""?date('d-m-Y H:i:s', $lead->first_dispatch_time):"-");
            })
            ->editColumn('first_arrival_time', function ($lead) {
                return ($lead->first_arrival_time!=""?date('d-m-Y H:i:s', $lead->first_arrival_time):"-");
            })
            ->editColumn('feedback_time', function ($lead) {
                return ($lead->feedback_time!=""?date('d-m-Y H:i:s', $lead->feedback_time):"-");
            })
            ->editColumn('caller_name', function ($lead) {

                return ucfirst($lead->caller_name);
            })
            ->editColumn('police_station', function ($lead) {

                $police_station = $lead->police_station;
                if(strlen($police_station)> 15 ){
                    $police_station = trim($police_station);
                    $police_station = mb_substr($police_station,0,13)."..";
                    return '<div class="btn-toolbar" title="'.strip_tags($lead->police_station).'">'.$police_station .'</div>';
                }

                return $police_station;
            })
            ->editColumn('dispatch_by', function ($lead) {

                $dispatch_by = $lead->dispatch_by;
                if(strlen($dispatch_by)> 15 ){
                    $dispatch_by = trim($dispatch_by);
                    $dispatch_by = substr($dispatch_by,0,13)."..";
                    return '<div title="'.strip_tags($lead->dispatch_by).'">'.$dispatch_by .'</div>';
                }

                return $dispatch_by;
            })
            ->editColumn('level2_case_nature', function ($lead) {

                $level2_case_nature = $lead->level2_case_nature;
                if(strlen($level2_case_nature)> 15 ){
                    $level2_case_nature = trim($level2_case_nature);
                    $level2_case_nature = mb_substr($level2_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level2_case_nature).'">'.$level2_case_nature .'</div>';
                }

                return $level2_case_nature;
            })
            ->editColumn('level3_case_nature', function ($lead) {

                $level3_case_nature = $lead->level3_case_nature;
                if(strlen($level3_case_nature)> 15 ){
                    $level3_case_nature = trim($level3_case_nature);
                    $level3_case_nature = mb_substr($level3_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level3_case_nature).'">'.$level3_case_nature .'</div>';
                }

                return $level3_case_nature;
            })
            ->editColumn('caller_location', function ($lead) {

                $caller_location = $lead->caller_location;
                if(strlen($caller_location)> 15){
                    $caller_location = trim($caller_location);
                    $caller_location = mb_substr($caller_location,0,13)."..";
                    return '<div title="'.strip_tags($lead->caller_location).'">'.$caller_location .'</div>';
                }

                return $caller_location;
            })
            ->editColumn('case_status', function ($lead) {

                return ucfirst($lead->case_status);
            })->editColumn('response_level', function ($lead) {

                return ucfirst( ($lead->response_level != '' ? $lead->response_level: '-'));
            })->editColumn('breach', function ($lead) {
                if ($lead->response_level_time > 0){

                    if ($lead->first_arrival_time > 0 )
                    {
                        return $breach = (($lead->first_arrival_time - $lead->first_dispatch_time ) > $lead->response_level_time ? 'Yes' : 'No');
                    }
                    else
                    {
                        return $breach =  ( time() > ($lead->first_dispatch_time + $lead->response_level_time)  ? 'Yes' : '-');
                    }

                }else{
                    return '-';
                }
            })->addColumn('actions', function ($lead){
                $actions = '';
                  $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title="View Detail"><i class="fa fa-eye"></i>';

                return $actions;
            })
            ->rawColumns(['call_type','actions','police_station','level1_case_nature','level2_case_nature','level3_case_nature','dispatch_by', 'caller_location'])
            ->make(TRUE);
    }
        public function convertSecondsToTime($time) {

            $min = $time % 3600;
            $hr = ($time - $min) / 3600;
            $sec = $min % 60;
            $min = ($min - $sec) / 60;
            if ($hr < 10) {
                $hr = "0$hr";
            }
            if ($min < 10) {
                $min = "0$min";
            }
            if ($sec < 10) {
                $sec = "0$sec";
            }
            $contime = "$hr:$min:$sec";
            return $contime;
        }
        public function case_report_detail($lead_id = '')
        {
            $lead =    DB::table('psca_15.leads_in')->where('lead_id' , $lead_id)->first();
             
            // if( empty($lead->caller_feedback_modify_at) && empty($lead->caller_feedback_agent) || ( $lead->caller_feedback_agent  == auth()->user()->id) )
            if (  $lead->case_status == 'closed'  && $lead->dispatch_by_id  == auth()->user()->id   )
            {
                if(empty($lead->caller_feedback) || $lead->caller_feedback == 'Not Responding')
                {
                    $caller_feedback_modify_at          = time();
                    $caller_feedback_attempts           = $lead->caller_feedback_attempts + 1;
                    $can_edit_caller_feedback           = true;
                    $caller_feedback_agent              = auth()->user()->id;
    
                    DB::table('psca_15.leads_in')->where('lead_id' , $lead_id)->update(
                        [
                            'caller_feedback_modify_at'    => $caller_feedback_modify_at,
                            'caller_feedback_agent'        => $caller_feedback_agent,
                            'caller_feedback_attempts'     => $caller_feedback_attempts
                        ]
                    );
                }
            }
            // elseif( time() > ($lead->caller_feedback_modify_at + 3600 ) ) // previously if it was fetched by other person 1 hour ago, after 1 hour, it can be fetched now by the current user
            // {
            //     if($lead->caller_feedback == 'Not Responding')
            //     {
            //         $caller_feedback_modify_at      = time();
            //         $caller_feedback_attempts       = $lead->caller_feedback_attempts + 1;
            //         $can_edit_caller_feedback       = true;
            //         $caller_feedback_agent          = auth()->user()->id;
    
            //         DB::table('psca_15.leads_in')->where('lead_id', $lead_id)->update(
            //             [
            //                 'caller_feedback_modify_at' => $caller_feedback_modify_at,
            //                 'caller_feedback_agent'     => $caller_feedback_agent,
            //                 'caller_feedback_attempts'  => $caller_feedback_attempts
            //             ]
            //         );
            //     }
            // }
            else // feedback is already being taken by some other user, so show details of that user
            {
                $caller_feedback_modify_at          = $lead->caller_feedback_modify_at;
                $caller_feedback_agent              = $lead->caller_feedback_agent;
                $caller_feedback_attempts           = $lead->caller_feedback_attempts;
                $can_edit_caller_feedback           = false;
            }
    
            if( empty($lead->caller_feedback) || $lead->caller_feedback == 'Not Responding')
            {
                $fdbk_fetched_by_user = User::find($caller_feedback_agent);
            }
            else
            {
                $fdbk_saved_by_user   = User::find($lead->caller_feedback_agent);
            }
    
            $list  = "Case Report Detail";
            $page_title = "Case Report Detail";
            $sql = "SELECT * FROM psca_15.police_circles WHERE active=1 AND district_id = '".$lead->district_id."' ";
            $police_cirlces = DB::select($sql);
            $police_stations = [];
            if($lead->police_circle_id!="")
            {
                $sql = "SELECT * FROM psca_15.police_stations WHERE active=1 AND police_circle_id = '".$lead->police_circle_id ."' ";
                $police_stations = DB::select($sql);
            }
            $resources = [];
            if($lead->police_station_id!="")
            {
                $sql = "SELECT * FROM psca_15.resources WHERE active=1 AND police_station_id = '".$lead->police_station_id."' ";
                $resources = DB::select($sql);
            }
            $sql = "SELECT * FROM psca_15.level1_case_natures WHERE active = 1";
            $main_case_nature = DB::select($sql);
            $sub_case_nature = [];
            if($lead->level1_case_nature_id!="")
            {
                $sql = "SELECT * FROM psca_15.level2_case_natures WHERE active=1 and level1_case_nature_id= '".$lead->level1_case_nature_id."' ";
                $sub_case_nature = DB::select($sql);
            }
            $tertiary_case_nature  = [];
            if($lead->level2_case_nature_id!="")
            {
                $sql = "SELECT * FROM psca_15.level3_case_natures WHERE active=1 and level2_case_nature_id= '".$lead->level2_case_nature_id."' ";
                $tertiary_case_nature = DB::select($sql);
            }
            //getting case notes
            $caseNotes = CaseNotes::where('lead_id', $lead->lead_id)->get();

            $resourceAssignmentData  = [];
            if($lead->case_status!="dispatching")
            {
                $sql = "SELECT r.resource_name FROM psca_15.resource_assignments ra 
                INNER JOIN psca_15.resources r ON r.id = ra.resource_id 
                WHERE 
                ra.lead_id = '".$lead->lead_id."' ";
                $resourceAssignmentData = DB::select($sql);
                 $sql = "SELECT * FROM psca_15.`case_dispatch` WHERE lead_id =".$lead->lead_id;
                $dispatchDetail = DB::select($sql);
                 $sql = "SELECT * FROM psca_15.`dispatch_feedback` WHERE lead_id =".$lead->lead_id .'  ORDER BY feedback_type';
                $dispatchFeedbackDetail = DB::select($sql);
            }

            $reopen_reasons = DB::table('reopen_reasons')->where('active',1)->orderBy('name')->get();
            $caseRecordings = DB::table('ccm.call_recording_log')->where('parent_lead_id',$lead->lead_id)->orderBy('start_time')->get();
            $caseLogs = array();
            $mainRecLog     = DB::table('ccm.call_recording_log')->where('lead_id',$lead->lead_id)->where('queue',$lead->queue)->where('extension',$lead->agent)->orderBy('start_time')->first();
                if(!isset($lead->cli))
                    $lead->cli = $mainRecLog->cli;
                if(!isset($lead->call_id))
                    $lead->call_id = $mainRecLog->call_id;
            $playUrl = '';
            foreach($caseRecordings as $recording){
                //$playUrl   = '/public/rec_wav/play_recording.php';
                $playUrl   = url("/") . '/case_recording/play';
                $playUrl  .= '?skill='.$recording->queue.'&type='.$recording->call_type.'&agent='.$recording->extension;
                $playUrl  .= '&caller_id='.$recording->cli.'&call_id='.$recording->call_id;
                $caseLogs['data'][] = $recording;
                $caseLogs['url'][] = $playUrl;
            }
            $childLeads = Lead::where("parent_id",$lead->lead_id)->get();
            $case_details = CaseFieldDetail::where('lead_id',$lead_id)->orderBy("id", "desc")->get();
  
            return view('case_reports.case_detail',compact('page_title','lead','police_cirlces','police_stations','main_case_nature', 'sub_case_nature','tertiary_case_nature','resources','resourceAssignmentData','reopen_reasons', 'caseLogs', 'dispatchDetail','caseNotes','childLeads','case_details','caller_feedback_modify_at','caller_feedback_agent','caller_feedback_attempts','dispatchFeedbackDetail','fdbk_fetched_by_user','fdbk_saved_by_user','can_edit_caller_feedback'));

        }
    public function case_report_gis($lead_id = '')
    {
        $lead =    DB::table('psca_15.leads_in')->where('lead_id' , $lead_id)->first();
        $case_details = CaseFieldDetail::where('lead_id',$lead_id)->orderBy("id", "desc")->get();
        $page_title = "Case Report Detail";
        return view('case_reports.case_gis',compact('page_title','lead','case_details'));

    }
    public function case_gis_field($id = '')
    {
        $case_fields =    DB::table('psca_15.case_field_details')->where('id' , $id)->first();
        $page_title = "Case Field GIS";
        return view('case_reports.case_gis_field',compact('page_title','case_fields'));

    }
    public function case_feedback_gis($id = '',$lat= '',$lan='')
    {
        $case_fields =    DB::table('psca_15.dispatch_feedback')->where('case_dispatch_id' , $id)->first();
        $page_title = "Case Feedback GIS";
        return view('case_reports.case_gis_feedback',compact('page_title','case_fields','lat','lan'));
    }
        public function saveReopen(Request $request)
        {
            $lead           = Lead::find(intval($request->lead_id));

            $reopen_reasons = DB::table('psca_15.reopen_reasons')->where('id',intval($request->reopen_reason))->first();

            if( isset($lead->lead_id) && isset($reopen_reasons->id) && $lead->case_status == 'closed')
            {
                $lead->case_status                  = 'reopen';
                $lead->reopen_count                 = ($lead->reopen_count>=0?$lead->reopen_count+1:1);
                $lead->reopen_reason_id             = $reopen_reasons->id;
                $lead->reopen_reason                = $reopen_reasons->name;
                $lead->reopen_comments              = $request->reopen_comments;
                $lead->caller_feedback_agent        = null;
                $lead->caller_feedback_status       = null;
                $lead->caller_feedback              = null;
                $lead->caller_feedback_modify_at    = null;
                $lead->caller_feedback_comments     = null;
                $lead->reopen_at                    = time();
                $lead->save();
                
                $notifications  = "Case Number ".$lead->case_number." is re-opened";
                $arrNotificationInsert = array(
                    'lead_id' => $lead->lead_id,
                    'district_id' => $lead->district_id,
                    'case_number' => $lead->case_number,
                    'district' => $lead->district,
                    'notification' => $notifications,
                    'time_id' =>date("U"),
                    'notification_type' =>"Re-Open",
                    'source' => "Re-Open Case"
                );
                $notification_id = DB::table('notifications')
                    ->insertGetId($arrNotificationInsert);
                $user = Auth::user();
                $table = "psca_15.leads_in";
                InsertLeadsLog($table,$lead,$user->id,"reopen");

                return ['error' => 0, 'msg' => 'Case reopen successfully'];
            }

            return ['error' => 1, 'msg' => 'Error occurs, unable to save data'];

        }
    public function change_dispatcher($lead_id)
    {

        $lead           = Lead::find(intval($lead_id));
        $dispatchers = DB::select("SELECT
                                            CONCAT(U.first_name, ' ',U.last_name) AS name,
                                            U.id
                                        FROM
                                            `users` AS U
                                        INNER JOIN role_user AS RU ON U.id = RU.user_id
                                        INNER JOIN roles AS R ON RU.role_id = R.id
                                        INNER JOIN user_districts AS UD ON U.id = UD.user_id
                                        WHERE
                                            R.slug = 'dcc_user'
                                        AND UD.district_id = '".$lead->district_id."'");

        foreach ($dispatchers as $dispatcher){
            $dispatcher->old_dist = $lead->dispatch_by_id;
        }
           return $dispatchers;
        }

        public function save_dispatcher(Request $request){
            $lead           = Lead::find(intval($request->lead_id));
            $lead->dispatch_by_id = $request->dispatcher;
            $lead->dispatch_by    = $request->dispatcher_name;
            $lead->update();
            $user = Auth::user();
            $table = "psca_15.leads_in";
            InsertLeadsLog($table,$lead,$user->id,"Change-Dispatcher-Owner");

            return '1';

        }
    
    
    public function associatedCases()
    {
        $list                            = "Associated Case(s) Report";
        $page_title                      = "Search Associated Case(s)";
        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';
        
        $user_districts         = getUserDistricts();
        $level1_case_natures    = DB::table('level1_case_natures')->where('active', '1')->get();
        $case_statuses          = DB::table('case_status')->where('active', '1')->where('name','!=', 'invalid')->get();
        $hideSidebar            = 1;
        
        return View('case_reports.associated_case_report',compact('page_title','list','user_districts', 'level1_case_natures', 'case_statuses', 'hideSidebar', 'global_heading_bar_right_button'));
    }
    
    public function associatedCasesAjax(Request $request)
    {
        $request_data   = $request->all();
        $draw           = $request_data['draw'];
        $data_to_sent   = array();
        $total_records  = 0;
        
        $leads = DB::table('psca_15.leads_in');
        
        if (!Auth::user()->can('view_all_district'))
        {
            $user_district_ids = getUserDistricts('ids_arr');
            
            if($user_district_ids <> '')
            {
                $leads->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $leads->where("district_id", "");
            }
        }

        if ($request->has('case_number') && !empty($request->get('case_number')))
        {
            $leads->where('case_number', $request->get('case_number'));
        }

        if ($request->has('cli') && !empty($request->get('cli')))
        {
            $leads->where('cli', $request->get('cli'));
        }
        
        $leads->whereRaw("case_status IS NOT NULL AND case_status != '' AND case_number IS NOT NULL AND case_number != ''");

        $leads->orderBy('lead_id', 'DESC');
        
        $leads = $leads->get();
        
        foreach($leads as $key => $lead)
        {
            $call_type_html = "";
            if($lead->call_type=="Inbound")
            {
                $call_type_html = '<i class="glyphicon glyphicon-earphone" style="width: 5px !important;"></i>';
            }
            $lead->call_type = $call_type_html;
            
            $lead->case_type = (intval($lead->parent_id) == 0 ? "Parent" : "Associated");
            
            
            if(intval($lead->parent_id) == 0)
            {
                $lead->case_parent = '';
            }
            else
            {
                $lead->case_parent = '<a style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead('.$lead->parent_id.')" data-toggle="tooltip" title="View Detail"> View </a>';
            }
            
            $responseTime  = ($lead->first_arrival_time>0 && $lead->first_dispatch_time>0?$lead->first_arrival_time-$lead->first_dispatch_time:0);
            $lead->response_time = ($responseTime>0?gettime($responseTime):"00:00:00");
            
            
            $feedbackTime  = ($lead->caller_feedback_modify_at>0?date("d-m-Y H:i:s",$lead->caller_feedback_modify_at):"");
            $lead->caller_feedback_modify_at = $feedbackTime;
            
            $lead->time_id = !empty($lead->time_id) ? date('d-m-Y H:i:s', $lead->time_id) : "";
            
            
            $lead->first_dispatch_time = ($lead->first_dispatch_time!=""?date('d-m-Y H:i:s', $lead->first_dispatch_time):"-");
            
            $lead->first_arrival_time = ($lead->first_arrival_time!=""?date('d-m-Y H:i:s', $lead->first_arrival_time):"-");
            
            $lead->feedback_time = ($lead->feedback_time!=""?date('d-m-Y H:i:s', $lead->feedback_time):"-");
            
            $police_station = $lead->police_station;
            if(strlen($police_station)> 15 ){
                $police_station = trim($police_station);
                $police_station = mb_substr($police_station,0,13)."..";
                $lead->police_station = '<div class="btn-toolbar" title="'.strip_tags($lead->police_station).'">'.$police_station .'</div>';
            }
            $lead->police_station = (!empty($police_station) ? $police_station : '');
            
            
            $dispatch_by = $lead->dispatch_by;
            if(strlen($dispatch_by)> 15 ){
                $dispatch_by = trim($dispatch_by);
                $dispatch_by = substr($dispatch_by,0,13)."..";
                $lead->dispatch_by =  '<div title="'.strip_tags($lead->dispatch_by).'">'.$dispatch_by .'</div>';
            }
            $lead->dispatch_by = (!empty($dispatch_by) ? $dispatch_by : '');
            
            
            $level2_case_nature = $lead->level2_case_nature;
            if(strlen($level2_case_nature)> 15 ){
                $level2_case_nature = trim($level2_case_nature);
                $level2_case_nature = mb_substr($level2_case_nature,0,13)."..";
                $lead->level2_case_nature = '<div title="'.strip_tags($lead->level2_case_nature).'">'.$level2_case_nature .'</div>';
            }
            $lead->level2_case_nature = (!empty($level2_case_nature) ? $level2_case_nature : '');
            
            
            
            $level3_case_nature = $lead->level3_case_nature;
            if(strlen($level3_case_nature)> 15 ){
                $level3_case_nature = trim($level3_case_nature);
                $level3_case_nature = mb_substr($level3_case_nature,0,13)."..";
                $lead->level3_case_nature = '<div title="'.strip_tags($lead->level3_case_nature).'">'.$level3_case_nature .'</div>';
            }
            $lead->level3_case_nature = (!empty($level3_case_nature) ? $level3_case_nature : '');
            
            
            
            $caller_location = $lead->caller_location;
            if(strlen($caller_location)> 15){
                $caller_location = trim($caller_location);
                $caller_location = mb_substr($caller_location,0,13)."..";
                $lead->caller_location = '<div title="'.strip_tags($lead->caller_location).'">'.$caller_location .'</div>';
            }
            
            $lead->caller_location = (!empty($caller_location) ? $caller_location : '');
            
            
            $lead->case_status = ucfirst($lead->case_status);
            
            
            $lead->response_level = ucfirst( ($lead->response_level != '' ? $lead->response_level: '-'));
            
        $response_level_time = intval($lead->response_level_time);// ? $lead->response_level_time:0;
        $first_arrival_time = intval($lead->first_arrival_time);// ? $lead->first_arrival_time :0;
        $first_dispatch_time= intval($lead->first_dispatch_time);// ? $lead->first_dispatch_time:0;
        
            if ($response_level_time > 0)
            {
                if ($first_arrival_time > 0 )
                {
                    $breach = (($first_arrival_time - $first_dispatch_time ) > $response_level_time ? 'Yes' : 'No');
                }
                else
                {
                    $breach =  ( time() > ($first_dispatch_time + $response_level_time)  ? 'Yes' : '-');
                }
            }
            else
            {
                $breach = '-';
            }
            
            $lead->breach = $breach;
            
            
            $actions = '';
            $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title="View Detail"><i class="fa fa-eye"></i>';
            $lead->actions = $actions;
            
            
            $total_records++;
        }
        
        $data_to_sent['data'] = $leads;
        $data_to_sent['draw'] = $draw;
        $data_to_sent['input'] = $request->all();
        $data_to_sent['recordsFiltered'] = $total_records;
        $data_to_sent['recordsTotal'] = $total_records;
        $data_to_sent['queries'] = array();
        
        return $data_to_sent;
    }
    
    
    public function feedbackCasesReport()
    {
        $list       = "Feedback Cases Report";
        $page_title = "Feedback Cases Report";
    
        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';
    
        $user_districts         = getUserDistricts();
        $level1_case_natures    = DB::table('level1_case_natures')->where('active', '1')->get();
        $hideSidebar            = 1;
    
        return View('feedback.feedback_cases_report', compact('page_title','list','user_districts', 'level1_case_natures', 'hideSidebar', 'global_heading_bar_right_button'));
    }
    
    
    public function feedbackCasesReportAjax(Request $request)
    {
        $leads = DB::table(DB::raw('leads_in'));

        if ( !Auth::user()->can('view_all_district') )
        {
            $user_district_ids = getUserDistricts('ids_arr');

            if($user_district_ids <> '')
            {
                $leads->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $leads->where("district_id", "");
            }
        }
    
        if (isset($request->case_number) && !empty($request->case_number))
        {
            $leads->where('case_number', 'like', $request->case_number . '%');
        }
        else
        {
            if (isset($request->date_start) && !empty($request->date_start) && isset($request->date_end) && !empty($request->date_end))
            {
                $leads->where('time_id', '>=', strtotime($request->date_start));
                $leads->where('time_id', '<=', strtotime($request->date_end));
            }
    
            if (isset($request->district_id) && is_array($request->district_id))
            {
                $leads->whereIn('district_id', $request->district_id);
            }
    
            if (isset($request->level1_case_nature_id) && !empty($request->level1_case_nature_id))
            {
                $leads->where('level1_case_nature_id',  $request->level1_case_nature_id);
            }
    
            if (isset($request->cli) && !empty($request->cli))
            {
                $leads->where('cli', $request->cli);
            }
    
            if (isset($request->feedback_category) && !empty($request->feedback_category))
            {
                if($request->feedback_category == 'pending')
                {
                    $leads->whereRaw('caller_feedback IS NULL'); // it shows cases for which feedback has not been taken
                }
                elseif($request->feedback_category == 'processed')
                {
                    $leads->whereRaw('caller_feedback IS NOT NULL');
                }
            }
        }
    
        $leads->where('case_status','closed'); // only closed cases are allowed to take feedback on
        
        $datatable_order = 0;
        
        if ($request->order && !empty($request->order))
        {
            $order = $request->order;
            
            if(isset($order[0]['column']))
            {
                $datatable_order = 1;
            }
        }
        
        if( ! $datatable_order )
        {
            $leads->orderBy('time_id', 'desc');
        }
        
        return DataTables::of($leads)
            ->editColumn('call_type', function ($lead) {
                $call_type_html = "";
                if($lead->call_type=="Inbound")
                {
                    $call_type_html = '<i class="glyphicon glyphicon-earphone" style="width: 5px !important;"></i>';
                }
                return $call_type_html;
            })
            -> editColumn('response_time', function ($lead) {
                $responseTime  = ($lead->first_arrival_time>0 && $lead->first_dispatch_time>0?$lead->first_arrival_time-$lead->first_dispatch_time:0);
                return  ($responseTime>0?gettime($responseTime):"00:00:00");
            })
            -> editColumn('caller_feedback_modify_at', function ($lead) {
                $feedbackTime  = ($lead->caller_feedback_modify_at> 0 ? date("d-m-Y H:i:s", $lead->caller_feedback_modify_at) : "");
                return  $feedbackTime;
            })
            ->editColumn('time_id', function ($lead) {
                return date('d-m-Y H:i:s', $lead->time_id);
            })
            ->editColumn('caller_feedback', function ($lead) {
                return ($lead->caller_feedback != "" ? $lead->caller_feedback : "");
            })
            ->editColumn('first_dispatch_time', function ($lead) {
                return ($lead->first_dispatch_time!=""?date('d-m-Y H:i:s', $lead->first_dispatch_time):"-");
            })
            ->editColumn('first_arrival_time', function ($lead) {
                return ($lead->first_arrival_time!=""?date('d-m-Y H:i:s', $lead->first_arrival_time):"-");
            })
            ->editColumn('feedback_time', function ($lead) {
                return ($lead->feedback_time!=""?date('d-m-Y H:i:s', $lead->feedback_time):"-");
            })
            ->editColumn('caller_name', function ($lead) {
                
                return ucfirst($lead->caller_name);
            })
            ->editColumn('police_station', function ($lead) {
                
                $police_station = $lead->police_station;
                if(strlen($police_station)> 15 ){
                    $police_station = trim($police_station);
                    $police_station = mb_substr($police_station,0,13)."..";
                    return '<div class="btn-toolbar" title="'.strip_tags($lead->police_station).'">'.$police_station .'</div>';
                }
                
                return $police_station;
            })
            ->editColumn('dispatch_by', function ($lead) {
                
                $dispatch_by = $lead->dispatch_by;
                if(strlen($dispatch_by)> 15 ){
                    $dispatch_by = trim($dispatch_by);
                    $dispatch_by = substr($dispatch_by,0,13)."..";
                    return '<div title="'.strip_tags($lead->dispatch_by).'">'.$dispatch_by .'</div>';
                }
                
                return $dispatch_by;
            })
            ->editColumn('level2_case_nature', function ($lead) {
                
                $level2_case_nature = $lead->level2_case_nature;
                if(strlen($level2_case_nature)> 15 ){
                    $level2_case_nature = trim($level2_case_nature);
                    $level2_case_nature = mb_substr($level2_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level2_case_nature).'">'.$level2_case_nature .'</div>';
                }
                
                return $level2_case_nature;
            })
            ->editColumn('level3_case_nature', function ($lead) {
                
                $level3_case_nature = $lead->level3_case_nature;
                if(strlen($level3_case_nature)> 15 ){
                    $level3_case_nature = trim($level3_case_nature);
                    $level3_case_nature = mb_substr($level3_case_nature,0,13)."..";
                    return '<div title="'.strip_tags($lead->level3_case_nature).'">'.$level3_case_nature .'</div>';
                }
                
                return $level3_case_nature;
            })
            ->editColumn('caller_location', function ($lead) {
                
                $caller_location = $lead->caller_location;
                if(strlen($caller_location)> 15){
                    $caller_location = trim($caller_location);
                    $caller_location = mb_substr($caller_location,0,13)."..";
                    return '<div title="'.strip_tags($lead->caller_location).'">'.$caller_location .'</div>';
                }
                
                return $caller_location;
            })
            ->editColumn('case_status', function ($lead) {
                
                return ucfirst($lead->case_status);
            })->editColumn('response_level', function ($lead) {
                
                return ucfirst( ($lead->response_level != '' ? $lead->response_level: '-'));
            })->editColumn('breach', function ($lead) {
                if ($lead->response_level_time > 0){
                    
                    if ($lead->first_arrival_time > 0 )
                    {
                        return $breach = (($lead->first_arrival_time - $lead->first_dispatch_time ) > $lead->response_level_time ? 'Yes' : 'No');
                    }
                    else
                    {
                        return $breach =  ( time() > ($lead->first_dispatch_time + $lead->response_level_time)  ? 'Yes' : '-');
                    }
                    
                }else{
                    return '-';
                }
            })->addColumn('actions', function ($lead){
                
                $actions = '';
                
                $actions .= '<a  style="margin:0 4px;" href="javascript:void(0);" onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title="Provide Feedback"><i class="fa fa-pencil"></i>';
                
                return $actions;
            })
            ->rawColumns(['call_type','actions','police_station','level1_case_nature','level2_case_nature','level3_case_nature','dispatch_by', 'caller_location'])
            ->make(TRUE);
    }
    
    
    public function saveCallerFeedbackAjax(Request $request)
    {
        try
        {
            $lead =    DB::table('psca_15.leads_in')->where('lead_id' , $request->lead_id)->first();
            if (  $lead->case_status == 'closed'  && $lead->dispatch_by_id  == auth()->user()->id   ){
                // update lead
                DB::table('psca_15.leads_in')->where('lead_id' , $request->lead_id)->update(
                    [
                        'caller_feedback_agent'     => auth()->user()->id,
                        'caller_feedback_status'    => 'COMP',
                        'caller_feedback'           => $request->caller_feedback_status,
                        'caller_feedback_modify_at' => time(),
                        'caller_feedback_comments'  => $request->caller_feedback_comments
                    ]
                );

                // insert caller feedback log
                DB::table('psca_15.caller_feedback_log')->insert(
                    [
                        'lead_id'                   => $request->lead_id,
                        'time_id'                   => time(),
                        'caller_feedback_user'      => auth()->user()->id,
                        'caller_feedback_status'    => 'COMP',
                        'caller_feedback'           => $request->caller_feedback_status,
                        'caller_feedback_modify_at' => time(),
                        'caller_feedback_comments'  => $request->caller_feedback_comments
                    ]
                );
                
                return ['success' => true, 'message' => 'Caller Feedback Saved Successfully !'];
            }
        }
        catch(\Throwable $t)
        {
            return ['success' => false, 'message' => 'Error in Saving Feedback !'];
        }
        catch(\Exception $e)
        {
            return ['success' => false, 'message' => 'Error in Saving Feedback !'];
        }
    }
    
}
