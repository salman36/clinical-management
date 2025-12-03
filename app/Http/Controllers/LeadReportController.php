<?php

namespace App\Http\Controllers;

use App\Models\CCM_agent;
use App\Models\Disposition;
use \App\Models\Lead;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use Mockery\Exception;
use Yajra\DataTables\DataTables;
use GuzzleHttp;


class LeadReportController extends Controller
{
    protected $hospital_field = null;
    public function __construct()
    {
        ini_set("memory_limit", "512M");
        $this->middleware('auth');
        $this->db = env('DB_DATABASE');
        $this->hospital_field = 'field5';
    }

 
    public function index()
    {
        $hideSidebar = 1;
        $list  = "Lead Report List";
        $page_title = "Lead Report";
        $queue = ['City-School','TCS-FeeNScholarship','TCS-AddNTrans','TCS-StdyPckNUni','TCS-Complaint'];
        return View('reports.lead_report',compact('page_title','list','hideSidebar','queue'));
    }

    public function leadReportajaxData(Request $request)
    {
        $dispositions = (array)Disposition::getinArray();
        $agents = CCM_agent::getinArray();
        $date_start = $request->date_start;
        $date_end = $request->date_end;
        $lead_id = $request->lead_id;
        $queue = $request->queue;
        $leads = Lead::whereNotIn('status',['DROP','IVR DROP','INCALL']);

      
        //dd($leads->where('parent_type', '!=', "<>''")->get());
        if($queue != ''){
            $leads->where('queue', $queue);
        }
                
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){

        }

        if(!empty($lead_id))
        {
            $leads->where('lead_id', $lead_id);
        }
        if($date_start !='' AND $date_end !=''){
            $leads->whereBetween('time_id', array(strtotime($date_start), strtotime($date_end)));
        }
        $leads->orderBy('time_id', 'desc');
        // echo strtotime($date_start)."<br>";
        // echo strtotime($date_end)."<br>";
        // dd($leads->toSql());
        if ($request->export == "1") {
            $data =  $leads->get();
            return $data;
        }
        return DataTables::of($leads)
            ->editColumn('time_id', function ($lead) {
                return date('d-m-Y H:i:s', $lead->time_id);
            })
            ->editColumn('modify_time', function ($lead) {
                if ($lead->modify_time){
                    return date('d-m-Y H:i:s', $lead->modify_time);
                }else{
                    return "-";
                }
            })
            ->editColumn('channel', function ($lead) {
                $channel = ($lead->channel_type != '' && $lead->channel_type != Null) 
                            ?ucfirst($lead->channel_type) 
                            : '-';
                return $channel;
            })
            ->editColumn('customer_tags', function ($lead) {
                $customer_tags = ($lead->customer_tags != '' && $lead->customer_tags != Null) 
                            ?ucfirst($lead->customer_tags) 
                            : '-';
                return $customer_tags;
            })
            ->editColumn('call_type', function ($lead) {
                $call_type = ($lead->call_type != '' AND $lead->call_type != Null) 
                            ? ucfirst($lead->call_type)
                            : "-";
                return $call_type;
            })
            ->editColumn('parent_type', function ($lead) {
                 $parent_type = ($lead->parent_type != '' ? $lead->parent_type: "-");
		          return $parent_type;
            })
            ->editColumn('email', function ($lead) {
                 $email = ($lead->email != '' ? $lead->email: "-");
                  return $email;
            })
            ->editColumn('age', function ($lead) {
                 $age = ($lead->age != '' ? $lead->age: "-");
                  return $age;
            })
            ->editColumn('status',function($lead) use ($dispositions)
            {
                if($lead->status != '' AND $lead->status != Null){
                    $status = $dispositions[$lead->status];
                }else{
                    $status = "-";
                }
                return $status;

            })
            ->editColumn('cli',function($lead)
            {
                $cli = ($lead->cli != '' AND $lead->cli != Null) 
                            ? $lead->cli
                            : "-";
                
                return $cli;

            })
            ->editColumn('city',function($lead)
            {
                $city = ($lead->city != '' AND $lead->city != Null) 
                            ? $lead->city
                            : "-";
                
                return $city;

            })
            ->editColumn('cro_comments',function($lead)
            {
                $cro_comments = ($lead->cro_comments != '' AND $lead->cro_comments != Null) 
                            ? $lead->cro_comments
                            : "-";
                
                return $cro_comments;

            })
            ->editColumn('duration',function($lead)
            {
                $duration = ($lead->duration != '' AND $lead->duration != Null) 
                            ? $lead->duration
                            : "-";
                
                return $duration;

            })
            ->editColumn('agent', function ($lead) use ($agents) {
                if ($lead->extension !='' && $lead->extension !=null){
                    return $agents[$lead->agent]??$lead->agent;
                }elseif ($lead->identification != 'CRM' && $lead->identification  != '') {
                  return $lead->created_by_name;
                }else{
                    return "-";
                }
            })
            ->editColumn('queue', function ($lead){
                if ($lead->queue !='' && $lead->queue !=null){
                    return $lead->queue;
                }else{
                    return "-";
                }
            })
            ->editColumn('first_name', function ($lead){
                if ($lead->first_name !='' && $lead->first_name !=null){
                    return $lead->first_name;
                }else{
                    return "-";
                }
            })
            ->editColumn('field2', function ($lead){
                if ($lead->field2 !='' && $lead->field2 !=null){
                    return $lead->field2;
                }else{
                    return "-";
                }
            })
            ->editColumn('field3', function ($lead){
                if ($lead->field3 !='' && $lead->field3 !=null){
                    return $lead->field3;
                }else{
                    return "-";
                }
            })
            ->editColumn('emp_id', function ($lead){
                if ($lead->emp_id !='' && $lead->emp_id !=null){
                    return $lead->emp_id;
                }else{
                    return "-";
                }
            })
            ->editColumn('contact_number', function ($lead){
                if ($lead->contact_number !='' && $lead->contact_number !=null){
                    return $lead->contact_number;
                }else{
                    return "-";
                }
            })
            ->editColumn('other', function ($lead){
                if ($lead->other !='' && $lead->other !=null){
                    return $lead->other;
                }else{
                    return "-";
                }
            })
            ->editColumn('field5', function ($lead){
                if ($lead->field5 !='' && $lead->field5 !=null){
                    return $lead->field5;
                }else{
                    return "-";
                }
            })
            ->editColumn('field4', function ($lead){
                if ($lead->field4 !='' && $lead->field4 !=null){
                    return $lead->field4;
                }else{
                    return "-";
                }
            })
            ->editColumn('field1', function ($lead){
                if ($lead->field1 !='' && $lead->field1 !=null){
                    return $lead->field1;
                }else{
                    return "-";
                }
            })
            ->editColumn('type', function ($lead){
                if ($lead->type !='' && $lead->type !=null){
                    return $lead->type;
                }else{
                    return "-";
                }
            })
            ->editColumn('call_cate', function ($lead){
                if ($lead->call_cate !='' && $lead->call_cate !=null){
                    return $lead->call_cate;
                }else{
                    return "-";
                }
            })
            ->editColumn('region', function ($lead){
                if ($lead->region !='' && $lead->region !=null){
                    return $lead->region;
                }else{
                    return "-";
                }
            })
            ->editColumn('campus', function ($lead){
                if ($lead->campus !='' && $lead->campus !=null){
                    return $lead->campus;
                }else{
                    return "-";
                }
            })
            ->editColumn('priority_name', function ($lead){
                if ($lead->priority_name !='' && $lead->priority_name !=null){
                    return $lead->priority_name;
                }else{
                    return "-";
                }
            })
            ->editColumn('extension', function ($lead) {
                if ($lead->extension !='' && $lead->extension !=null){
                    return $lead->extension;
                }elseif ($lead->identification != 'CRM' && $lead->identification  != '') {
                   return $lead->created_by_id;
                }else{
                    return "-";
                }
            })
            ->make(TRUE);

    }
     public function exportReport(Request $request)
    {
        $date1_ts = strtotime($request->date_start);
        $date2_ts = strtotime($request->date_end);

        $diff = $date2_ts - $date1_ts;
        $exct_diff = round($diff / 86400);
        $MaxExportdays = 93;
        if ($exct_diff > $MaxExportdays) {
            flash('You cannot Export more than '.$MaxExportdays.' days data.', "danger", "error");
            return back();
        }
        $request->request->add(['export' => '1']);

        $colsNames = [
            'lead_id' => "Lead ID",
            'time_id' => "Date & Time",
            'modify_time' => "Modify Time",
            'extension' => "Extension",
            'agent' => "Agent",
            'queue' => "Queue",
            'status' => "Status",
            'cli' => "CLI",
            'call_type' => "Call Type",
            'city' => "City",
            'first_name' => "Student Name",
            'field2' => "Student ID",
            'field3' => "CNIC",
            'emp_id' => "Emp. ID",
            'contact_number' => "Contact Number",
            'other' => "Other",
            'field5' => "Parent Name",
            'parent_type' =>'Parent Type', 
            'field4' => "Teacher Name",
            'field1' => "Class",
            'type' => "Type",
            'call_cate' => "Category",
            'region' => "Region",
            'campus' => "Campus Name",
            'priority_name' => "Priority",
            'cro_comments' => "CRO Comments",
        ];

        $rows = $this->leadReportajaxData($request);
        $dispositions = (array)Disposition::getinArray();
        
        $agents = CCM_agent::getinArray();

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
                        case "modify_time":
                        $val = ($val != "" ? date("d-m-Y H:i:s", $val) : "-");
                        break;
                        case "status":
                        $val =  $dispositions[$val]??$val ;
                         break;
                        case "extension":  
                            if ($row->extension !='' && $row->extension !=null){
                                $val = $row->extension;
                            }elseif ($row->identification != 'CRM' && $row->identification  != '') {
                               $val = $row->created_by_id;
                            }

                        $val =  $val ;
                        break;
                        case "agent":
                            if ($val !='' && $val !=null) {
                                $val =  $agents[$val]??$val ;
                            }elseif ($row->identification != 'CRM' && $row->identification  != '') {    
                                $val =  $row->created_by_name;
                            }
                        break;
                }

                $data[] = $val;
            }

            fputcsv($fp, $data);
        }

        fclose($fp);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="Lead_Report.csv"');
        echo file_get_contents($tmpFile);
        unlink($tmpFile);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

  
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    private function checkRole($request){
        $user_roles = $request->user()->roles;
        return $user_roles[0]->slug;
    }

   
}
