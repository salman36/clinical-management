<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Http\Controllers;

use App\Models\Level1CaseNature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Description of CallerFeedBackController
 *
 * @author GR
 */
class CallerFeedBackController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
         $this->middleware('acl:view_caller_feedback');

    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function viewCallerFeedbackDashboard(Request $request)
    {
        $hideSidebar = 1;
        $hide_back_route_name = true;
        $hide_default_section = true;
        $districts = getUserDistricts('');
        $levelOneCaseNature = Level1CaseNature::get();
       //dd($levelOneCaseNature);
        return view('caller_feedback.view', compact('hide_back_route_name', 'hide_default_section', 'hideSidebar','districts','levelOneCaseNature'));
    }

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getStatusCount(Request $request)
    {
        $startDate = $request->get('start_date', date("Y-m-d"));
        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = $request->get('end_date', date("Y-m-d"));
        $endDate = strtotime($endDate . " 23:59:59");

        $ret = ['accepted' => 0,
            'dispatched' => 0,
            'feedback' => 0,
            'reopen' => 0,
            'closed' => 0];
        $districtIds = getUserDistricts('ids_arr');


        $district_id  = $request->get('district_id');
        $caseNature  = $request->get('case_nature');
        $where = " 1=1 ";
        if(isset($district_id) && $district_id!="")
        {
            $where .= " AND district_id IN (".$district_id.")";
        }
        if(isset($caseNature) && $caseNature!="")
        {
            $where .= " AND level1_case_nature_id=".$caseNature;
        }


        $sql = "SELECT		IF(case_status='dispatching','dispatched',case_status) as case_status1, 
                                count(*) cnt
                    from        leads_in
                    WHERE	{$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " and
                                case_status IN ('accepted', 'dispatched', 'feedback', 'closed', 'dispatching', 'reopen') AND
                                district_id IN ( " . implode(",", $districtIds) . " ) AND
                                parent_id = 0 AND
				case_status is not null and case_status NOT IN ('invalid')
                    GROUP BY case_status1";
//       echo $sql;die();
        $rows = DB::select($sql);


        foreach ($rows as $row)
        {
            $ret[$row->case_status1] = $row->cnt;
        }


        $sql = "SELECT
                   count(*) caller_feedback
                    FROM
                        leads_in
                    WHERE	{$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " 
                                AND parent_id = 0
                                AND case_status = 'closed'
                                AND caller_feedback IS NOT NULL";
        $rows2 = DB::select($sql);
        foreach ($rows2 as $row)
        {
            $ret['caller_feedback'] = $row->caller_feedback;
        }
        return $ret;
    }

    /**
     * 
     * @param Request $request
     */
    public function getDistStatusCount(Request $request)
    {
        $startDate = $request->get('start_date', date("Y-m-d"));
        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = $request->get('end_date', date("Y-m-d"));
        $endDate = strtotime($endDate . " 23:59:59");

        $district_id  = $request->get('district_id');
        $caseNature  = $request->get('case_nature');
        $where = " 1=1 ";
        if(isset($district_id) && $district_id!="")
        {
            $where .= " AND district_id IN (".$district_id.")";
        }
        if(isset($caseNature) && $caseNature!="")
        {
            $where .= " AND level1_case_nature_id=".$caseNature;
        }


        $districtIds = getUserDistricts('ids_arr');
        $ret = [
            'groups' => ['Positive', 'Negative', 'Not-Responding'],
            'data' => []
        ];

        $data = [];
        $tempData = [];
        $sql = "SELECT	district,
                    SUM( IF(caller_feedback = 'Positive',1,0)) AS Positive,
                    SUM( IF(caller_feedback = 'Negative',1,0)) AS Negative,
                    SUM( IF(caller_feedback = 'NOT Responding',1,0)) AS 'Not-Responding'
                    from    leads_in
                    WHERE   {$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " and
                            district_id IN ( " . implode(",", $districtIds) . " ) AND case_status IN ('closed')
                            AND parent_id = 0
                            AND caller_feedback IS NOT NULL
                            AND district <> ''
                            GROUP BY
                                district";

        $rows = DB::select($sql);

        foreach ($rows  as $key => $row)
        {
            $tempData[$row->district]['Positive']       = $row->{'Positive'};
            $tempData[$row->district]['Negative']       = $row->{'Negative'};
            $tempData[$row->district]['Not-Responding'] = $row->{'Not-Responding'};
        }
        foreach ($tempData as $dist => $caseData)
        {
            $td = ["District" => $dist];

            foreach ($caseData as $statusName => $cnt)
            {
                $td[ucfirst($statusName)] = $cnt;
            }

            $data[] = $td;
        }

        $ret['data'] = $data;

        return $ret;
    }


    public function getCategoryStatusCount(Request $request)
    {
        $startDate = $request->get('start_date', date("Y-m-d"));
        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = $request->get('end_date', date("Y-m-d"));
        $endDate = strtotime($endDate . " 23:59:59");

        $district_id  = $request->get('district_id');
        $caseNature  = $request->get('case_nature');
        $where = " 1=1 ";
        if(isset($district_id) && $district_id!="")
        {
            $where .= " AND district_id IN (".$district_id.")";
        }
        if(isset($caseNature) && $caseNature!="")
        {
            $where .= " AND level1_case_nature_id=".$caseNature;
        }


        $districtIds = getUserDistricts('ids_arr');
        $ret = [
            'groups' => ['Positive', 'Negative', 'Not-Responding'],
            'data' => []
        ];

        $data = [];
        $tempData = [];
        $sql = "SELECT	level1_case_nature,
                    SUM( IF(caller_feedback = 'Positive',1,0)) AS Positive,
                    SUM( IF(caller_feedback = 'Negative',1,0)) AS Negative,
                    SUM( IF(caller_feedback = 'NOT Responding',1,0)) AS 'Not-Responding'
                    from    leads_in
                    WHERE   {$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " and
                            district_id IN ( " . implode(",", $districtIds) . " ) AND case_status IN ('closed')
                            AND parent_id = 0
                            AND caller_feedback IS NOT NULL
                            AND district <> ''
                            AND level1_case_nature <> ''
                            GROUP BY
                                level1_case_nature";
        $rows = DB::select($sql);

        foreach ($rows  as $key => $row)
        {
            $tempData[$row->level1_case_nature]['Positive']       = $row->{'Positive'};
            $tempData[$row->level1_case_nature]['Negative']       = $row->{'Negative'};
            $tempData[$row->level1_case_nature]['Not-Responding'] = $row->{'Not-Responding'};
        }
        foreach ($tempData as $cate => $caseData)
        {
            $td = ["level1_case_nature" => $cate];

            foreach ($caseData as $statusName => $cnt)
            {
                $td[ucfirst($statusName)] = $cnt;
            }

            $data[] = $td;
        }

        $ret['data'] = $data;

        return $ret;
    }
    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getDistCount(Request $request)
    {
        $startDate = $request->get('start_date', date("Y-m-d"));
        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = $request->get('end_date', date("Y-m-d"));
        $endDate = strtotime($endDate . " 23:59:59");

        $district_id  = $request->get('district_id');
        $caseNature  = $request->get('case_nature');
        $where = " 1=1 ";
        if(isset($district_id) && $district_id!="")
        {
            $where .= " AND district_id IN (".$district_id.")";
        }
        if(isset($caseNature) && $caseNature!="")
        {
            $where .= " AND level1_case_nature_id=".$caseNature;
        }

        $districtIds = getUserDistricts('ids_arr');
        $ret = [];
        $sql = "SELECT
              	    caller_feedback,
	                count(*) cnt
                    from    leads_in
                    WHERE   {$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " 
                            AND case_status = 'closed'  
                            AND district_id IN ( " . implode(",", $districtIds) . " ) 
                            AND parent_id = 0 
                            AND case_status IS NOT NULL
                            AND caller_feedback IS NOT NULL
                            AND district <> ''
                            GROUP BY
                                caller_feedback";
       $rows = DB::select($sql);
        foreach ($rows as $row)
        {
            $ret[$row->caller_feedback] = $row->cnt;
        }

        return $ret;
    }

    /**
     * 
     * @param Request $request
     * @return type
     */

    /**
     * 
     * @param Request $request
     * @return type
     */
    public function getTopDist(Request $request)
    {
        $startDate = $request->get('start_date', date("Y-m-d"));
        $startDate = strtotime($startDate . " 00:00:00");

        $endDate = $request->get('end_date', date("Y-m-d"));
        $endDate = strtotime($endDate . " 23:59:59");

        $districtIds = getUserDistricts('ids_arr');

        $district_id  = $request->get('district_id');
        $caseNature  = $request->get('case_nature');
        $where = " 1=1 ";
        if(isset($district_id) && $district_id!="")
        {
            $where .= " AND district_id IN (".$district_id.")";
        }
        if(isset($caseNature) && $caseNature!="")
        {
            $where .= " AND level1_case_nature_id=".$caseNature;
        }

        $sql = "SELECT		district, 
                                count(*) cnt
                    from 	leads_in
                    WHERE	{$where} AND time_id BETWEEN " . $startDate . " and " . $endDate . " and
                                case_status IN ('accepted', 'dispatched', 'feedback', 'closed', 'dispatching', 'reopen') AND
                                district_id IN ( " . implode(",", $districtIds) . " ) and
                                parent_id = 0 AND
                                case_status is not null and case_status NOT IN ('invalid')
                    GROUP BY district
                    order by cnt desc
                    ";
        $rows = DB::select($sql);
        $data = [];

        foreach ($rows as $row)
        {
            $data[$row->district]['total'] = $row->cnt;
            $data[$row->district]['accepted'] = 0;
            $data[$row->district]['dispatched'] = 0;
            $data[$row->district]['feedback'] = 0;
            $data[$row->district]['reopen'] = 0;
            $data[$row->district]['closed'] = 0;

            $sql = "SELECT      IF(case_status='dispatching','dispatched',case_status) as case_status1,"
                    . "         count(*) cnt"
                    . " FROM    leads_in"
                    . " WHERE   {$where} AND district = ? AND "
                    . "         case_status IN ('accepted', 'dispatched', 'feedback', 'closed', 'dispatching', 'reopen') AND"
                    . "         time_id BETWEEN " . $startDate . " and " . $endDate . " AND
                                district_id IN ( " . implode(",", $districtIds) . " ) and parent_id = 0  AND
                                case_status is not null and case_status NOT IN ('invalid')"
                    . " GROUP BY case_status1";
            $distRows = DB::select($sql, [$row->district]);

            foreach ($distRows as $distRow)
            {
                $data[$row->district][$distRow->case_status1] = $distRow->cnt;
            }
        }

        return $data;
    }

}
