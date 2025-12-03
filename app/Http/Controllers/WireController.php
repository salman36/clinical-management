<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Http\Controllers;

use App\Models\ComplaintType;
use App\Models\Lead;
use App\Models\Level1CaseNature;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use App\Models\Disposition;
use Datetime;
/**
 * Description of DashboardController
 *
 * @author mwbadar
 */
class WireController extends Controller{

    protected $queue;
    protected $no_whats_queue;
    protected $assign_hospitals = [];
    protected $hospital_field = null;
    public function __construct(Request $request)
    {
        $this->middleware('auth');
        $this->queue = ['SehatTahafuz-HW-Complaint-Pashto','SehatTahafuz-HW-Complaint-Urdu','whatsapp-api','Sehat-HW-Comp-Urdu','Sehat-HW-Comp-Pashto'];
        $this->no_whats_queue = ['SehatTahafuz-HW-Complaint-Pashto','SehatTahafuz-HW-Complaint-Urdu','Sehat-HW-Comp-Urdu','Sehat-HW-Comp-Pashto'];
        $this->hospital_field = 'field5';
        $this->assign_hospitals = [];
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function viewDashboard(Request $request)
    {
        $hideSidebar = 1;
        $hide_back_route_name = true;
        $hide_default_section = true;

        $checkRole = $this->checkRole($request); //auditor
        if (isSuperAdmin() || $checkRole =='auditor' ){
            $province = Province::where('active', 'Y')->get();
        }else{
            $province_id = $request->user()->province_id;
            $province = Province::where('active', 'Y')->where('id',$province_id)->get();
        }
        return view('wire.view', compact('hide_back_route_name', 'province','checkRole','hide_default_section', 'hideSidebar' , 'date_count','compl_types'));
    }

   
    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getStatusCount(Request $request)
    {
        $today_rows = $month_rows = 0;
        $rows =[];
        try {
            list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
            $startDate = new Datetime($startDate);
            $startDate = $startDate->format("Y-m-d");

            $startDate = strtotime($startDate . " 00:00:00");

            $endDate = new Datetime($endDate);
            $endDate = $endDate->format("Y-m-d");
            $endDate = strtotime($endDate . " 23:59:59");

            $todayStart = strtotime(date("Y-m-d 00:00:00"));
            $todayEnd = strtotime(date("Y-m-d 23:59:59"));

            $queue_type = $request->get('queue_type');

            $today_rows_q = DB::table('leads_in')
                ->whereNotIn('status',['IVR DROP','DROP'])
                ->where('complaint_type', '!=','NULL')
                ->where('province', '!=','NULL')
                //->whereBetween('time_id', array($startDate, $endDate));
                ->whereBetween('time_id', array($todayStart, $todayEnd));
                //->where('call_type', 'complaint')
                //->count();

            if (count($this->assign_hospitals)>0){
                $today_rows_q->wherein('field6', $this->assign_hospitals);
            }
            $province_id = $request->get('province_id');
            if (!empty($province_id)) {
                $today_rows_q->where('province_id', $province_id);
            }
            //if (!isSuperAdmin()) {
            $checkRole = $this->checkRole($request); //auditor
            if (!isSuperAdmin() && $checkRole!= 'auditor' ){
                $province_id_not_admin = $request->user()->province_id;
                $complaint_type_id = explode(',', $request->user()->complaint_type_id);
                $today_rows_q->where('province_id', $province_id_not_admin);
                $today_rows_q->wherein('complaint_type_id', $complaint_type_id);
            }
            if (!empty($queue_type)) {
                if ($queue_type == '1'){
                    $today_rows_q->where('queue', 'whatsapp-api');
                }elseif($queue_type == '2'){
                    $today_rows_q->whereIn('queue', $this->no_whats_queue);
                }
            }else{
                $today_rows_q->whereIn('queue', $this->queue);
            }
            $today_rows = $today_rows_q->count();

            $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
            $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));

            $cnt_q = DB::table('leads_in')
                ->whereNotIn('status',['IVR DROP','DROP'])
                ->where('complaint_type', '!=','NULL')
                ->where('province', '!=','NULL')
                ->whereBetween('time_id', array($monthStart, $monthEnd));
                //->whereIn('queue', ['SehatTahafuz-HW-Complaint-Pashto','SehatTahafuz-HW-Complaint-Urdu','whatsapp-api'])
                //->where('call_type', 'complaint')
                //->count();

            if (count($this->assign_hospitals)>0){
                $cnt_q->wherein('field6', $this->assign_hospitals);
            }
            $province_id = $request->get('province_id');
            if (!empty($province_id)) {
                $cnt_q->where('province_id', $province_id);
            }

            //if (!isSuperAdmin()) {
            $checkRole = $this->checkRole($request); //auditor
            if (!isSuperAdmin() && $checkRole!= 'auditor' ){
                $province_id_not_admin = $request->user()->province_id;
                $complaint_type_id = explode(',', $request->user()->complaint_type_id);
                $cnt_q->where('province_id', $province_id_not_admin);
                $cnt_q->wherein('complaint_type_id', $complaint_type_id);
            }
            if (!empty($queue_type)) {
                if ($queue_type == '1'){
                    $cnt_q->where('queue', 'whatsapp-api');
                }elseif($queue_type == '2'){
                    $cnt_q->whereIn('queue', $this->no_whats_queue);
                }
            }else{
                $cnt_q->whereIn('queue', $this->queue);
            }
            $cnt = $cnt_q->count();
            $month_rows = $cnt;

            $rows_q = DB::table('leads_in')
                ->selectRaw('complaint_status, COUNT(*) as counts')
                ->whereNotIn('status',['IVR DROP','DROP'])
                ->where('complaint_type', '!=','NULL')
                ->where('province', '!=','NULL')
                ->whereBetween('time_id', array($startDate, $endDate))
                ->groupBy('complaint_status');

            if (count($this->assign_hospitals)>0){
                $rows_q->wherein('field6', $this->assign_hospitals);
            }
            $province_id = $request->get('province_id');
            if (!empty($province_id)) {
                $rows_q->where('province_id', $province_id);
            }
                //->get();
            //if (!isSuperAdmin()) {
            $checkRole = $this->checkRole($request); //auditor
            if (!isSuperAdmin() && $checkRole!= 'auditor' ){
                $province_id_not_admin = $request->user()->province_id;
                $complaint_type_id = explode(',', $request->user()->complaint_type_id);
                $rows_q->where('province_id', $province_id_not_admin);
                $rows_q->wherein('complaint_type_id', $complaint_type_id);
            }
            if (!empty($queue_type)) {
                if ($queue_type == '1'){
                    $rows_q->where('queue', 'whatsapp-api');
                }elseif($queue_type == '2'){
                    $rows_q->whereIn('queue', $this->no_whats_queue);
                }
            }else{
                $rows_q->whereIn('queue', $this->queue);
            }
            $rows = $rows_q->get();


            /* start total complaints*/
            $total_count_q = DB::table('leads_in')
                ->whereNotIn('status',['IVR DROP','DROP'])
                ->where('complaint_type', '!=','NULL')
                ->where('province', '!=','NULL');

            if (count($this->assign_hospitals)>0){
                $total_count_q->wherein('field6', $this->assign_hospitals);
            }
            $province_id = $request->get('province_id');
            if (!empty($province_id)) {
                $total_count_q->where('province_id', $province_id);
            }
            $checkRole = $this->checkRole($request); //auditor
            if (!isSuperAdmin() && $checkRole!= 'auditor' ){
                $province_id_not_admin = $request->user()->province_id;
                $complaint_type_id = explode(',', $request->user()->complaint_type_id);
                $total_count_q->where('province_id', $province_id_not_admin);
                $total_count_q->wherein('complaint_type_id', $complaint_type_id);
            }
            if (!empty($queue_type)) {
                if ($queue_type == '1'){
                    $total_count_q->where('queue', 'whatsapp-api');
                }elseif($queue_type == '2'){
                    $total_count_q->whereIn('queue', $this->no_whats_queue);
                }
            }else{
                $total_count_q->whereIn('queue', $this->queue);
            }

            $total_complaints = $total_count_q->whereBetween('time_id', array($startDate, $endDate))->count();


        } catch (\Exception $exception)
        {
            //var_dump($exception);
        }
        return ['today_complaints'=>$today_rows,'mtd_complaints'=>$month_rows,'status_counts'=>$rows ,'total_complaints'=>$total_complaints];
    }

    public function getCompTypeCount(Request $request)
    {

        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");

        $queue_type = $request->get('queue_type');

        $rows_q = DB::table('leads_in')
            ->selectRaw('complaint_type, COUNT(*) as counts')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->whereBetween('time_id', array($startDate, $endDate))
            ->where('province', '!=','NULL')
            ->where('complaint_type', '!=','NULL');

        if (count($this->assign_hospitals)>0){
            $rows_q->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $rows_q->where('province_id', $province_id);
        }
            //->get();
        //if (!isSuperAdmin()) {
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $rows_q->where('province_id', $province_id_not_admin);
            $rows_q->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $rows_q->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $rows_q->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $rows_q->whereIn('queue', $this->queue);
        }
        $rows = $rows_q->groupBy('complaint_type')->get();

        $data = array();

        foreach($rows as $row)
        {
            $data[] = array('name'=>$row->complaint_type,'y'=>intval($row->counts));
        }

        return json_encode($data);
    }

    public function getStatusGraphCount(Request $request)
    {
        //$dispositions = Disposition::getinArray();
        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");

        $queue_type = $request->get('queue_type');

        $rows_q = Lead::selectRaw('`complaint_status`, COUNT(*) as counts')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->where('complaint_type', '!=','NULL')
            ->where('province', '!=','NULL')
            ->whereBetween('time_id', array($startDate, $endDate));
            //->where('complaint_status' ,'!=','NULL');
            //->get();
        if (count($this->assign_hospitals)>0){
            $rows_q->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $rows_q->where('province_id', $province_id);
        }
        //if (!isSuperAdmin()) {
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $rows_q->where('province_id', $province_id_not_admin);
            $rows_q->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $rows_q->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $rows_q->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $rows_q->whereIn('queue', $this->queue);
        }
        $rows = $rows_q->groupBy('complaint_status')->get();

        $data = array();
        foreach($rows as $row)
        {
            $name_t = $row->complaint_status ;
            if ($row->complaint_status == 'closed'){
                $name_t = 'Completed';
            }
            $data[] = array('name'=>ucfirst($name_t),'y'=>intval($row->counts));
        }
        return json_encode($data);
    }

    public function getCompDateCount(Request $request)
    {

        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");

        $queue_type = $request->get('queue_type');

        $query = DB::table('leads_in')
            ->selectRaw("DATE_FORMAT(FROM_UNIXTIME(`time_id`), '%d-%m-%Y') date, complaint_type category,complaint_type_id, count(*) count ")
            ->rightJoin('complaint_type' , 'leads_in.complaint_type_id','=','complaint_type.id')
            ->where('province', '!=','NULL')
            ->where('complaint_type', '!=','NULL');

        if (count($this->assign_hospitals)>0){
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }
        //if (!isSuperAdmin()) {
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $query->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $query->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $query->whereIn('queue', $this->queue );
        }

        $rows = $query->whereBetween('time_id', array($startDate, $endDate))
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->groupBy( 'category', 'date')
            ->orderBy('date')
            ->get();


        $data = [];
        foreach($rows as $row) {
            $data[$row->date][$row->complaint_type_id] = intval($row->count);
        }

        $dates = array_keys($data);
        $complaints = ComplaintType::select('id','name')->where('active','Y')->get();

        $final = [];
        foreach ($dates as $cm){
            foreach ($complaints as $compl){
                if(isset($data[$cm][$compl->id])){
                    $count = $data[$cm][$compl->id];
                }else{
                    $count = 0;
                }
                $final[$cm][$compl->id] = $count;
            }
        }

        echo json_encode([
            'dates'=>$dates,
            'result'=>$final,
            'complaints'=>$complaints,
        ]);
        exit();
    }


    public function getComplaintProvinceCount(Request $request)
    {
        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");

        $queue_type = $request->get('queue_type');

        $query = DB::table('leads_in')
            ->selectRaw(" province,province_id,complaint_type_id, count(*) count ")
            ->rightJoin('complaint_type' , 'leads_in.complaint_type_id','=','complaint_type.id');

        if (count($this->assign_hospitals)>0){
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }
        //if (!isSuperAdmin()) {
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $query->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $query->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $query->whereIn('queue', $this->queue);
        }

        $rows = $query
            ->whereBetween('time_id', array($startDate, $endDate))
            ->where('complaint_type', '!=','NULL')
            ->where('province', '!=','NULL')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->groupBy( 'province')
            ->orderBy('province')
            ->get();
        $data = array();
        foreach($rows as $row)
        {
            if ($row->province == ""){
                $province = "Un-Defined";
            }else{
                $province = $row->province;
            }
            $data[] = array('name'=>$province,'y'=>intval($row->count));
        }
        echo json_encode($data);
    }

    public function getComplaintStatusCountByProvince(Request $request)
    {
        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        $queue_type = $request->get('queue_type');

        $data = array();
        $query = DB::table('leads_in')
            ->selectRaw(" province,province_id,complaint_status, count(province) as count ")
            ->join('province' , 'province.name','=','leads_in.province');

        if (count($this->assign_hospitals)>0){
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $query->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $query->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $query->whereIn('queue', $this->queue);
        }

        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        $result = $query
            ->whereBetween('time_id', array($startDate, $endDate))
            ->where('complaint_type', '!=','NULL')
            ->where('province', '!=','NULL')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->groupBy( 'complaint_status','province')
            ->orderBy('province')
            ->get();

        $graphData = $arrData = array();
        $arrStatus = array('pending' => 0, 'In Progress' => 0, 'cancelled' => 0, 'closed' => 0);
        $graphData['topData']['total']['statuses'] = $arrStatus;
        foreach ($result as $dept) {
            $arrData['topData']['data'][$dept->province]['name'] = $dept->province;
            $arrData['topData']['data'][$dept->province]['total'] += $dept->count;
            if (!isset($arrData['topData']['data'][$dept->province]['statuses']))
                $arrData['topData']['data'][$dept->province]['statuses'] = $arrStatus;
            $arrData['topData']['data'][$dept->province]['statuses'][$dept->complaint_status] = $dept->count;
            $arrData['topData']['total']['grand'] += $dept->count;
            $arrData['topData']['total']['statuses'][$dept->complaint_status] += $dept->count;
        }

        if (isset($arrData) && count($arrData) > 0) {
            $graphData = $arrData['topData']['data'];
            // sort department on the basis of total tickets

            $graphCategories = [];

            $graphDataSets1 = [];
            $graphDataSets2 = [];
            $graphDataSets3 = [];
            $graphDataSets4 = [];


            foreach ($graphData as $graphDataKey => $graphDataVal) {
                $pendingTicket = (!empty($graphDataVal['statuses']['pending']) ? $graphDataVal['statuses']['pending'] : 0);
                $inProgressTicket = (!empty($graphDataVal['statuses']['In Progress']) ? $graphDataVal['statuses']['In Progress'] : 0);
                $cancelledTicket = (!empty($graphDataVal['statuses']['cancelled']) ? $graphDataVal['statuses']['cancelled'] : 0);
                $closedTicket = (!empty($graphDataVal['statuses']['closed'])?$graphDataVal['statuses']['closed']:0);


                $add_comma = '';
                if( $graphDataKey <= sizeof($graphData) ){
                    $add_comma = ',';
                }

                $graphCategories[] = $graphDataVal['name'].$add_comma;
                $graphDataSets1[] = ($pendingTicket) .$add_comma;
                $graphDataSets2[] = ($inProgressTicket).$add_comma;
                $graphDataSets3[] = ($cancelledTicket).$add_comma;
                $graphDataSets4[] = ($closedTicket).$add_comma;

            }
        }

        $graphDataSets1 = array_map(
            function($value) { return (int)$value; },
            $graphDataSets1
        );
        $graphDataSets2 = array_map(
            function($value) { return (int)$value; },
            $graphDataSets2
        );
        $graphDataSets3 = array_map(
            function($value) { return (int)$value; },
            $graphDataSets3
        );
        $graphDataSets4 = array_map(
            function($value) { return (int)$value; },
            $graphDataSets4
        );

        $graphDataSets1_array = [];
        foreach ($graphDataSets1 as $gds_1 => $gds1Set){
            $graphDataSets1_array[] = [
                'y'=> $gds1Set,
                'key'=>'pending'
            ];
        }

        $graphDataSets2_array = [];
        foreach ($graphDataSets2 as $gds_2 => $gds2Set){
            $graphDataSets2_array[] = [
                'y'=> $gds2Set,
                'key'=>'In Progress'
            ];
        }
        $graphDataSets3_array = [];
        foreach ($graphDataSets3 as $gds_3=> $gds3Set){
            $graphDataSets3_array[] = [
                'y'=> $gds3Set,
                'key'=>'Canceled'
            ];
        }
        $graphDataSets4_array = [];
        foreach ($graphDataSets4 as $gds_4=> $gds4Set){
            $graphDataSets4_array[] = [
                'y'=> $gds4Set,
                'key'=>'Closed'
            ];
        }

        $graphXml = [
            'categories'=> $graphCategories ,
            'pending'=> $graphDataSets1_array,
            'in_progress'=>$graphDataSets2_array,
            'cancelled'=>$graphDataSets3_array,
            'closed'=>$graphDataSets4_array
        ];

        echo json_encode($graphXml);
        exit();
    }

    public function getComplaintStatusCountByProvinceBKp(Request $request)
    {
        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        $queue_type = $request->get('queue_type');

        $query = DB::table('leads_in')
            ->selectRaw(" province,province_id,complaint_status, count(province) as count ")
            ->join('province' , 'province.name','=','leads_in.province');

        if (count($this->assign_hospitals)>0){
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $query->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $query->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $query->whereIn('queue', $this->queue);
        }

        $rows = $query
            ->whereBetween('time_id', array($startDate, $endDate))
            ->where('complaint_type', '!=','NULL')
            ->where('province', '!=','NULL')
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->groupBy( 'complaint_status','province')
            ->orderBy('province')
            ->get();

//        echo "<pre>";
//        print_r($rows);
//        die();

        $leads_status = ["pending","In Progress","cancelled","closed"];
        $pending_arr = [];
        $in_progress_arr = [];
        $cancelled_arr = [];
        $closed_arr = [];
        $data = array();
        $labels = [];
        foreach($rows as $status_arr =>$row)
        {
            $province = $row->province;
            if (!in_array($province, $labels)) {
                $labels[] = $province;
            }
            $complaint_status = $row->complaint_status;
            $count = intval($row->count);

            if ($complaint_status == 'pending'){
                $pending_arr[] = $count;
            }elseif ($complaint_status == 'In Progress'){
                $in_progress_arr[] = $count;
            }elseif ($complaint_status == 'cancelled'){
                $cancelled_arr[] = $count;
            }elseif ($complaint_status == 'closed'){
                $closed_arr[] = $count;
            }
            $data[] = array('name'=>$row->province,'y'=>intval($row->count));
        }

        echo json_encode([
            'pending'=>$pending_arr,
            'in_progress'=>$in_progress_arr,
            'cancelled'=>$cancelled_arr,
            'closed'=>$closed_arr,
            'labels'=>$labels,
        ]);
    }

    private function checkRole($request){
        $user_roles = $request->user()->roles;
        return $user_roles[0]->slug;
    }


    public function getCompDateCountBKP(Request $request)
    {
        list($startDate,$endDate) = explode(" - ",$request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");

        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");

        $queue_type = $request->get('queue_type');

        $query = DB::table('leads_in')
            ->selectRaw("DATE_FORMAT(FROM_UNIXTIME(`time_id`), '%d-%m-%Y') date, complaint_type category,complaint_type_id, count(*) count ")
            ->rightJoin('complaint_type' , 'leads_in.complaint_type_id','=','complaint_type.id')
            ->where('province', '!=','NULL')
            ->where('complaint_type', '!=','NULL');

        if (count($this->assign_hospitals)>0){
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }
        //if (!isSuperAdmin()) {
        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole!= 'auditor' ){
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1'){
                $query->where('queue', 'whatsapp-api');
            }elseif($queue_type == '2'){
                $query->whereIn('queue', $this->no_whats_queue);
            }
        }else{
            $query->whereIn('queue', $this->queue );
        }

        $rows = $query->whereBetween('time_id', array($startDate, $endDate))
            ->whereNotIn('status',['IVR DROP','DROP'])
            ->groupBy( 'category', 'date')
            ->orderBy('date')
            ->get();

        $data = [];
        foreach($rows as $row) {
            $data[$row->date][$row->complaint_type_id] = intval($row->count);
        }
        $dates = array_keys($data);
        $complaints = ComplaintType::where('active','Y')->get();
        $final = [];
        foreach ($dates as $cm){
            foreach ($complaints as $compl){
                if(isset($data[$cm][$compl->id])){
                    $count = $data[$cm][$compl->id];
                }else{
                    $count = 0;
                }
                $final[$cm][$compl->id] = $count;
            }
        }

        echo json_encode([
            'dates'=>$dates,
            'result'=>$final,
        ]);
        exit();
    }


    public function bkp(){

        //DB::connection()->enableQueryLog();
//            $data[$row->date][$row->complaint_type_id] = array(
//                'label'=> $row->category,
//                'category_id'=> $row->complaint_type_id,
//                'value'=>intval($row->count) ,
//                'date'=> $row->date
//            );
        //$queries = DB::getQueryLog();
        //        $rows = DB::table('leads_in')
//            ->selectRaw('complaint_type, count(distinct complaint_type) count , time_id')
//            //->whereBetween('time_id', array($startDate, $endDate))
//            ->where('complaint_type', '!=','NULL')
//            ->groupBy('time_id')
//            ->get();
    }
}
