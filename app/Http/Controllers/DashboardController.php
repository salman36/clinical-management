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
use App\Models\Reason;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use App\Models\Disposition;
use Datetime;
use Auth;
use App\Models\TicketType;
use App\Models\Status;
use App\Models\Category;

/**
 * Description of DashboardController
 *
 * @author mwbadar
 */
class DashboardController extends Controller
{

    public function __construct(Request $request)
    {
        $this->middleware('auth');
    }

    public function viewDashboard(Request $request)
    {
        $hideSidebar = 1;
        $hide_back_route_name = true;
        $hide_default_section = true;
        $ticket_type    = TicketType::where('is_active','Y')->get();
        $status         = Status::where('active','Y')->get();
        $categories     = Category::where('active','Y')->where('type','Ticket')->get();
        return view('dashboard.view', compact('hide_back_route_name', 'hide_default_section', 'hideSidebar','ticket_type','status', 'categories'));
    }

    ## all counts
    public function getStatusCount(Request $request)
    {
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region   = $request->get('region');
        $campus   = $request->get('campus');
        $category = $request->get('category');
        $ticket_flow = $request->get('ticket_flow');
        $user_id  = Auth::id();

        DB::enableQueryLog();

        ## get today count
        $today_rows_q = Ticket::whereBetween('time_id', array($todayStart, $todayEnd));
        // if(!empty($ticket_flow) && $ticket_flow != 'all'){
        //     $today_rows_q = Ticket::where('ticket_flow', $ticket_flow)->get();
        // }
        $today_rows_q = $this->prepareCommonQuery($today_rows_q, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $today_rows   = $today_rows_q->count();
        ## end current day query count
        ## start current month
        $current_month_obj = Ticket::whereBetween('time_id', array($startDate, $endDate));
        $current_month_obj = $this->prepareCommonQuery($current_month_obj, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $current_month_count = $current_month_obj->count();
        ## end current month

        ## start status wise complaints count  current month
        $current_month_count_status_obj = Ticket::select('status', DB::raw('count(*) as count'))->whereBetween('time_id', array($startDate, $endDate));
        //->rightJoin('statuses' , 'tickets.status','=','statuses.name');
        $current_month_count_status_obj = $this->prepareCommonQuery($current_month_count_status_obj, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $current_month_status_wise_count = $current_month_count_status_obj->groupBy('status')->orderBy('status', 'asc')->get();
        ## end status wise complaints count  current month

        ## prepare html for all status wise count
        $html_status_wise_count = $this->prepareHtmlForStatusCount($current_month_status_wise_count);

        return ['today_tickets' => $today_rows, 'mtd_tickets' => $current_month_count, 'status_counts' => $html_status_wise_count];
    }

    ## prepare html for all status wise count
    private function prepareHtmlForStatusCount($data)
    {
        $bg_array = [
            'rgb(83, 129, 59);',
            'rgb(0, 176, 80);',
            'rgb(255, 204, 204);',
            'rgb(255, 255, 0);',
            'rgb(46, 116, 181);',
            'rgb(255, 0, 0);',
            'rgb(174, 170, 170);',
            '#64E572',
            '#FF9655',
            '#6AF9C4',
            '#50B432',
            '#ED561B',
            '#75df60',
            '#b24ee5',
        ];

        $data_list = $data->toArray();
            $order = array(2, 1, 4, 0, 3); // rule indicating new key order
            $data_sorted = array();
            foreach($order as  $index) {
                if(isset($data_list[$index]))
                $data_sorted[$index] = $data_list[$index];
            }
                
        $prepare_loop = [];
        if (count($data_sorted) > 0) {
            foreach ($data_sorted as $key => $d) {
                $check_status = $d['status'];
                $count = $d['count'];
                $prepare_loop[$check_status] = $count;
            }
        }

        $html = '';
        $ticket_statuses = DB::table('statuses')->where('active', 'Y')->where('name','<>','Pending')->get();
        
        $order = array('Open', 'In Process', 'Resolved', 'Closed','Re-Open');

            $ticket_statuses = $ticket_statuses->sort(function ($a, $b) use ($order) {
               
                $pos_a = array_search($a->name, $order);
                $pos_b = array_search($b->name, $order);
                return $pos_a - $pos_b;
            });
        if (count($ticket_statuses) > 0) {
            foreach ($ticket_statuses as $key => $ticket_status) {

                $count = 0;
                if (isset($prepare_loop[$ticket_status->name]) && $prepare_loop[$ticket_status->name] !=""){
                   
                    $count = $prepare_loop[$ticket_status->name];
                }
                $html .= '<div class="col-lg-2 col-xs-6 d-t-tickets-w3">
                <div class="small-box bg-aqua">
                <div class="inner loeader-align background-color' . $key . '">
                <h3 id="closed" class="dashboard_boxes"> ' . $count . ' </h3>
                <p class="d-t-font-size">' . $ticket_status->name . '</p>
                </div>
                </div>
                </div>';
            }
        }

//        if (count($data) > 0) {
//            foreach ($data as $key => $d) {
//                $status = $d->status;
//                $count = $d->count;
//                $html .= '<div class="col-lg-2 col-xs-6">
//                            <div class="small-box bg-aqua">
//                                <div class="inner" style="text-align: center; background-color: ' . $bg_array[$key] . '">
//                                    <h3 id="closed" class="dashboard_boxes"> ' . $count . ' </h3>
//                                    <p style="font-size: 14px !important;">' . $status . '</p>
//                                </div>
//                            </div>
//                        </div>';
//            }
//        }
        return $html;
    }

    ## date wise count by type status
  
    public function getTicketDateCount(Request $request)
    {
       
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region = $request->get('region');
        $campus = $request->get('campus');
        $category = $request->get('category');
        $user_id = Auth::id();

        // $query = Ticket::selectRaw("campus,status, count(*) count ");
        $query = Ticket::selectRaw("DATE_FORMAT(FROM_UNIXTIME(`time_id`), '%d-%m-%Y') date, count(*) count ");

            // ->rightJoin('statuses', 'tickets.status', '=', 'statuses.name');
        $query = $this->prepareCommonQuery($query, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->groupBy('date')
        ->orderBy('date')
        ->get();
        $data = array();
        $name = array();
        $date = [];
        foreach ($rows as $row) {

            $data[] = array('name' => $row->date, 'y' =>  intval($row->count));
            $name[] = array($row->date);

        }
        echo json_encode([
            'data' => $data,
            'name' => $name,
        ]);
        die();
    }
    ##get Ticket Category Count
    public function getTicketCategoryCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region     = $request->get('region');
        $campus     = $request->get('campus');
        $category   = $request->get('category');
        $user_id    = Auth::id();

        $query = Ticket::selectRaw("call_cate, count(*) count ");
        $query = $this->prepareCommonQuery($query, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->groupBy('call_cate')
        ->orderBy('call_cate')
        ->get();
        $data = array();
        $name = array();
        $call_cate = [];
        foreach ($rows as $row) {
            if ($row->call_cate == '') {
                continue;
            }else{

                $data[] = array('name' => $row->call_cate, 'y' =>  intval($row->count));
                $name[] = array($row->call_cate);
            }

        }
        echo json_encode([
            'data' => $data,
            'name' => $name,
        ]);
        die();
    }
 ##get Ticket Brach Count
    public function getTicketBrachCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region = $request->get('region');
        $campus = $request->get('campus');
        $category   = $request->get('category');
        $user_id = Auth::id();

        $query = Ticket::selectRaw("campus, count(*) count ");
        $query = $this->prepareCommonQuery($query, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->groupBy('campus')
        ->orderBy('count', "desc")
        ->get();
        $data = array();
        $name = array();
        $campus = [];
        foreach ($rows as $row) {

            $data[] = array('name' => $row->campus, 'y' =>  intval($row->count));
            $name[] = array($row->campus);

        }
        echo json_encode([
            'data' => $data,
            'name' => $name,
        ]);
        die();
    }
    ## get status wise count
    public function getTicketStatusCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region     = $request->get('region');
        $campus     = $request->get('campus');
        $category   = $request->get('category');
        $user_id = Auth::id();

        $query = Ticket::selectRaw("campus,status, count(*) count ");
            // ->rightJoin('statuses', 'tickets.status', '=', 'statuses.name');
        $query = $this->prepareCommonQuery($query, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->groupBy('campus')
        ->orderBy('campus')
        ->get();
        $data = array();
        $name = array();
        $campus = [];
        foreach ($rows as $row) {

            $data[] = array('name' => $row->status, 'y' =>  intval($row->count));
            $name[] = array($row->campus);

        }
        echo json_encode([
            'data' => $data,
            'name' => $name,
        ]);
        die();
    }
 ## get status Region wise count
    public function getTicketRegionStatusCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region     = $request->get('region');
        $campus     = $request->get('campus');
        $category   = $request->get('category');
        $user_id = Auth::id();

        $query = Ticket::selectRaw("region,status, count(*) count ");
            // ->rightJoin('statuses', 'tickets.status', '=', 'statuses.name');
        $query = $this->prepareCommonQuery($query, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->groupBy('region')
        ->orderBy('region')
        ->get();
        $data = array();
        $name = array();
        $region = [];
        foreach ($rows as $row) {


            $data[] = array('name' => $row->status, 'y' =>  intval($row->count));
            $name[] = array($row->region);

            //$data[] = array('name' => $province,'colorByPoint'=> true, 'data' => [intval($row->count)] );
            //$name[] = array('name' => $province, 'data' => array('name' => $province, 'y' => (int)$row->count), 'y' => (int)$row->count);
            //$data[] = array( (int)$row->count);

        }
        echo json_encode([
            'data' => $data,
            'name' => $name,
        ]);
        die();
    }
    ##ticket type wise count pie chart
    public function getTicketTypeCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region     = $request->get('region');
        $campus     = $request->get('campus');
        $category   = $request->get('category');
        $user_id = Auth::id();

        $rows_q = Ticket::selectRaw('type, COUNT(*) as counts')
        ->whereBetween('time_id', array($startDate, $endDate));
        $rows_q = $this->prepareCommonQuery($rows_q, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $rows_q->groupBy('type')->get();
        $data = array();
        foreach ($rows as $row) {
            $data[] = array('name' => ucfirst($row->type), 'y' => intval($row->counts));
        }
        return json_encode($data);
    }

    ## get order status wise counts
    public function getOrderStatusGraphCount(Request $request)
    {
        $ticket_flow = $request->get('ticket_flow');
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
        $startDate = new Datetime($startDate);
        $startDate = $startDate->format("Y-m-d");
        $startDate = strtotime($startDate . " 00:00:00");
        $endDate = new Datetime($endDate);
        $endDate = $endDate->format("Y-m-d");
        $endDate = strtotime($endDate . " 23:59:59");
        ## today dates
        $todayStart = strtotime(date("Y-m-d 00:00:00"));
        $todayEnd = strtotime(date("Y-m-d 23:59:59"));
        ## month start and end
        $monthStart = strtotime(date("Y-m-01 00:00:00", time()));
        $monthEnd = strtotime(date("Y-m-d 23:59:59", time()));
        ## all post data
        $complaint_status = $request->get('complaint_status');
        $complaint_type = $request->get('complaint_type');
        $region     = $request->get('region');
        $campus     = $request->get('campus');
        $category   = $request->get('category');
        $user_id = Auth::id();

        $rows_q = Ticket::selectRaw('status, COUNT(*) as counts')
        ->whereBetween('time_id', array($startDate, $endDate));
        $rows_q = $this->prepareCommonQuery($rows_q, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow);
        $rows = $rows_q->groupBy('status')->get();

        $data = array();
        foreach ($rows as $row) {
            $name_t = $row->status;
            if ($name_t == "") {
                $name_t = 'Empty';
            }
            $data[] = array('name' => ucfirst($name_t), 'y' => intval($row->counts));
        }
        return json_encode($data);
    }

    ## get region wise count
    public function getregionCount(Request $request)
    {
        list($startDate, $endDate) = explode(" - ", $request->get('reportrange'));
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
        ->join('province', 'province.name', '=', 'leads_in.province');

        if (count($this->assign_hospitals) > 0) {
            $query->wherein('field6', $this->assign_hospitals);
        }
        $province_id = $request->get('province_id');
        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }

        if (!empty($queue_type)) {
            if ($queue_type == '1') {
                $query->where('queue', 'whatsapp-api');
            } elseif ($queue_type == '2') {
                $query->whereIn('queue', $this->no_whats_queue);
            }
        } else {
            $query->whereIn('queue', $this->queue);
        }

        $checkRole = $this->checkRole($request); //auditor
        if (!isSuperAdmin() && $checkRole != 'auditor') {
            $province_id_not_admin = $request->user()->province_id;
            $complaint_type_id = explode(',', $request->user()->complaint_type_id);
            $query->where('province_id', $province_id_not_admin);
            $query->wherein('complaint_type_id', $complaint_type_id);
        }

        $result = $query
        ->whereBetween('time_id', array($startDate, $endDate))
        ->where('complaint_type', '!=', 'NULL')
        ->where('province', '!=', 'NULL')
        ->whereNotIn('status', ['IVR DROP', 'DROP'])
        ->groupBy('complaint_status', 'province')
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
                $closedTicket = (!empty($graphDataVal['statuses']['closed']) ? $graphDataVal['statuses']['closed'] : 0);


                $add_comma = '';
                if ($graphDataKey <= sizeof($graphData)) {
                    $add_comma = ',';
                }

                $graphCategories[] = $graphDataVal['name'] . $add_comma;
                $graphDataSets1[] = ($pendingTicket) . $add_comma;
                $graphDataSets2[] = ($inProgressTicket) . $add_comma;
                $graphDataSets3[] = ($cancelledTicket) . $add_comma;
                $graphDataSets4[] = ($closedTicket) . $add_comma;

            }
        }

        $graphDataSets1 = array_map(
            function ($value) {
                return (int)$value;
            },
            $graphDataSets1
        );
        $graphDataSets2 = array_map(
            function ($value) {
                return (int)$value;
            },
            $graphDataSets2
        );
        $graphDataSets3 = array_map(
            function ($value) {
                return (int)$value;
            },
            $graphDataSets3
        );
        $graphDataSets4 = array_map(
            function ($value) {
                return (int)$value;
            },
            $graphDataSets4
        );

        $graphDataSets1_array = [];
        foreach ($graphDataSets1 as $gds_1 => $gds1Set) {
            $graphDataSets1_array[] = [
                'y' => $gds1Set,
                'key' => 'pending'
            ];
        }

        $graphDataSets2_array = [];
        foreach ($graphDataSets2 as $gds_2 => $gds2Set) {
            $graphDataSets2_array[] = [
                'y' => $gds2Set,
                'key' => 'In Progress'
            ];
        }
        $graphDataSets3_array = [];
        foreach ($graphDataSets3 as $gds_3 => $gds3Set) {
            $graphDataSets3_array[] = [
                'y' => $gds3Set,
                'key' => 'Canceled'
            ];
        }
        $graphDataSets4_array = [];
        foreach ($graphDataSets4 as $gds_4 => $gds4Set) {
            $graphDataSets4_array[] = [
                'y' => $gds4Set,
                'key' => 'Closed'
            ];
        }

        $graphXml = [
            'categories' => $graphCategories,
            'pending' => $graphDataSets1_array,
            'in_progress' => $graphDataSets2_array,
            'cancelled' => $graphDataSets3_array,
            'closed' => $graphDataSets4_array
        ];

        echo json_encode($graphXml);
        exit();
    }


    ## get login user tickt types
    private function getTicketTypesIds()
    {
        $final_array = [];
        if (isSuperAdmin()) {
            ## for super admin show all items
            $status = DB::table('region')->groupBy('type')->get();
        } else {
            ## if user is not admin then check the assigned user ticket types
            $user_id = Auth::id();
            $types = \App\Models\EscalationMatrix::select('type')->where('user_id', $user_id)->groupBy('type')->get();
            $new_types = [];
            if ($types->count() > 0) {
                foreach ($types as $type) {
                    $new_type = explode('_', $type->type);
                    if (!in_array($new_type[0], $new_types)) {
                        $new_types[] = $new_type[0];
                    }
                }
            }
            $status = DB::table('region')->Where(function ($query) use ($new_types) {
                for ($i = 0; $i < count($new_types); $i++) {
                    $query->orwhere('type', 'like', '%' . $new_types[$i] . '%');
                }
            })->groupBy('type')->get();
        }
        if ($status->count() > 0) {
            foreach ($status as $sts) {
                $final_array[] = $sts->id;
            }
        }
        return $final_array;
    }

    ## common function to prepare filter queries for all graphs
    private function prepareCommonQuery($query_obj, $user_id, $complaint_status, $complaint_type, $region, $campus, $category, $ticket_flow = "")
    {
        $region_ids = [];
        $campus_ids = [];
        $roles      = [];
        foreach (Auth::user()->roles()->get() as $key => $value) {
            $roles[] = $value->title;
        }
        if(in_array('Sensitive', $roles) && in_array('Admin', $roles)){
            // do nothing
        }else if (in_array('Sensitive', $roles)) {
            if (in_array('Sensitive', $roles)) {
                $query_obj->where('priority_name', 'Sensitive');
             }else{
                $query_obj->where('priority_name', '<>' ,  'Sensitive');
             }
           
        }else{
           $query_obj->where('priority_name', '<>' ,  'Sensitive');

        }

        if (isset($category) && $category != '') {
            $query_obj->where('call_cate_id', $category);
        }
        if(!empty($ticket_flow) && $ticket_flow != 'all'){
            $query_obj->where('ticket_flow', $ticket_flow);
        }
        if (isset($complaint_status) && $complaint_status != '') {
            $query_obj->where('status', $complaint_status);
        }
        if (isset($complaint_type) && $complaint_type != '') {
            $query_obj->where('type_id', $complaint_type);
        }
        if (isset($region) && $region != '') {
            $query_obj->where('region_id', $region);
        } else {
            if (!isSuperAdmin()) {
                $region_ids_assigned = getUserAssignedRegion($user_id);
                if (count($region_ids_assigned) > 0) {
                    foreach ($region_ids_assigned  as $key => $value) {
                       $region_ids[] = $value->id;
                    }
                    $query_obj->whereIn('region_id', $region_ids);
                }else{
                    $region_ids = [];
                    $query_obj->whereIn('region_id', $region_ids);

                }
            }
        }
        if (isset($campus) && $campus != '') {
            $query_obj->whereIn('campus_id', $campus);
        } else {
            if (!isSuperAdmin()) {
                $campus_ids_assigned = getUserAssignedCampus($user_id);
                if (count($campus_ids_assigned) > 0) {
                    foreach ($campus_ids_assigned  as $key => $value) {
                       $campus_ids[] = $value->id;
                    }
                    $query_obj->whereIn('campus_id', $campus_ids);
                }else{
                    $campus_ids = [];
                    $query_obj->whereIn('campus_id', $campus_ids);

                }
            }
        }
        return $query_obj;
    }

    private function checkRole($request)
    {
        $user_roles = $request->user()->roles;
        return $user_roles[0]->slug;
    }
}