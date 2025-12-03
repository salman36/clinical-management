<?php

namespace App\Http\Controllers;


use \App\Models\District;
use \App\Models\Lead;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;


class GisReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $list  = "GIS Heatmap";
        $page_title = "GIS Heatmap";

        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';

        $user_districts = getUserDistricts();
        $level1_case_natures = DB::table('level1_case_natures')->where('active', '1')->get();
        $case_statuses = DB::table('case_status')->where('active', '1')->where('name','!=', 'invalid')->get();
        $hideSidebar = 1;

        return View('gis_reports.gis_heatmap',compact('page_title','list','user_districts', 'level1_case_natures', 'case_statuses', 'hideSidebar', 'global_heading_bar_right_button'));
    }

    public function GisData(Request $request)
    {
        $leads = DB::table('leads_in');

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

        if ($request->has('date_start') && !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) ) {
            $leads->where('time_id', '>=', strtotime($request->get('date_start')));
            $leads->where('time_id', '<=', strtotime($request->get('date_end')));
        }

        if ($request->has('case_number') && !empty($request->get('case_number'))) {
            $leads->where('case_number', 'like', '%'. $request->get('case_number').'%');
        }

        if ($request->has('case_status') && is_array($request->get('case_status')) && count($request->get('case_status')) > 0 ) {
            $leads->whereIn('case_status',  $request->get('case_status'));
        }
        else
        {
            $leads->where('case_status', '!=', 'closed');
        }

        if ($request->has('district_id') && is_array($request->get('district_id') ) ) {
            $leads->whereIn('district_id', $request->get('district_id'));
        }

        if ($request->has('level1_case_nature_id') && !empty($request->get('level1_case_nature_id'))) {
            $leads->where('level1_case_nature_id',  $request->get('level1_case_nature_id'));
        }

        if ($request->has('cli')&& !empty($request->get('cli'))) {
            $leads->where('cli', 'like', '%'. $request->get('cli').'%');
        }



        if ($request->has('agent') && !empty($request->get('agent'))) {
            $leads->where('agent', 'like', '%'. $request->get('agent').'%');
        }

        if ($request->has('near_by_location') && !empty($request->get('near_by_location'))) {
            $leads->where('near_by_location', 'like', '%'. $request->get('near_by_location').'%');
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

            ->editColumn('time_id', function ($lead) {

                return date('d-m-Y H:i:s', $lead->time_id);
            })
            ->editColumn('near_by_location', function ($lead) {

                $near_by_location = $lead->near_by_location;
                if(strlen($near_by_location)> 20 ){
                    $near_by_location = substr($near_by_location,28)." ..";
                    return '<div class="btn-toolbar" title="'.strip_tags($lead->near_by_location).'"> '.$near_by_location .'</div>';
                }

                return $near_by_location;
            })
            ->editColumn('case_status', function ($lead) {

                return ucfirst($lead->case_status);
            })

            ->addColumn('actions', function ($lead)
            {
                $actions = '<div class="btn-toolbar">';
                $actions .= '<button class="btn btn-info btn-sm action-btn"  onclick="view_lead('.$lead->lead_id.')" data-toggle="tooltip" title=""><i class="fa fa-search"></i></button>';
                $actions .= "</div>";
                return $actions;
            })

            ->rawColumns(['actions', 'near_by_location'])
            ->make(TRUE);

    }

    public function GisDetail($lead_id = '')
    {
        $lead =    DB::table('psca_15.leads_in')->where('lead_id' , $lead_id)->first();

        $list  = "Case Report Detail";
        $page_title = "Case Report Detail";
        $sql = "SELECT * FROM psca_15.police_circles WHERE active=1 AND district_id =".$lead->district_id;
        $police_cirlces = DB::select($sql);
        $police_stations = [];
        if($lead->police_circle_id!="")
        {
            $sql = "SELECT * FROM psca_15.police_stations WHERE active=1 AND police_circle_id =".$lead->police_circle_id;
            $police_stations = DB::select($sql);
        }
        $resources = [];
        if($lead->police_station_id!="")
        {
            $sql = "SELECT * FROM psca_15.resources WHERE active=1 AND police_station_id =".$lead->police_station_id;
            $resources = DB::select($sql);
        }
        // return $sql;
        $sql = "SELECT * FROM psca_15.level1_case_natures WHERE active = 1";
        $main_case_nature = DB::select($sql);
        $sub_case_nature = [];
        if($lead->level1_case_nature_id!="")
        {
            $sql = "SELECT * FROM psca_15.level2_case_natures WHERE active=1 and level1_case_nature_id=".$lead->level1_case_nature_id;
            $sub_case_nature = DB::select($sql);
        }
        $tertiary_case_nature  = [];
        if($lead->level2_case_nature_id!="")
        {
            $sql = "SELECT * FROM psca_15.level3_case_natures WHERE active=1 and level2_case_nature_id=".$lead->level2_case_nature_id;
            $tertiary_case_nature = DB::select($sql);
        }
        $resourceAssignmentData  = [];
        if($lead->case_status!="dispatching")
        {
            $sql = "SELECT r.resource_name FROM psca_15.resource_assignments ra 
                    INNER JOIN psca_15.resources r ON r.id = ra.resource_id 
                    WHERE 
                    ra.lead_id =".$lead->lead_id;
            $resourceAssignmentData = DB::select($sql);
        }

        return view('case_reports.case_detail',compact('page_title','lead','police_cirlces','police_stations','main_case_nature','sub_case_nature','tertiary_case_nature','resources','resourceAssignmentData'));

        }
        public function GetLatLong(Request $request){
            $leads = DB::table('leads_in');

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

            if ($request->has('date_start')&& !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) ) {
                $leads->where('time_id', '>=', strtotime($request->get('date_start')));
                $leads->where('time_id', '<=', strtotime($request->get('date_end')));
            }

            if ($request->has('case_number')&& !empty($request->get('case_number'))) {
                $leads->where('case_number', 'like', '%'. $request->get('case_number').'%');
            }

            if ($request->has('case_status')&& is_array($request->get('case_status')) && count($request->get('case_status')) > 0 ) {
                $leads->whereIn('case_status',  $request->get('case_status'));
            }
            else
            {
                $leads->where('case_status', '!=', 'closed');
            }

            if ($request->has('district_id') && !empty($request->get('district_id') ) ) {
                $leads->whereIn('district_id', $request->get('district_id'));
            }

            if ($request->has('circle_id')&& !empty($request->get('circle_id') ) ) {
                $leads->where('police_circle_id', $request->get('circle_id'));
            }

            if ($request->has('station_id')&& !empty($request->get('station_id') ) ) {
                $leads->where('police_station_id', $request->get('station_id'));
            }

            if ($request->has('level1_case_nature_id')&& !empty($request->get('level1_case_nature_id'))) {
                $leads->where('level1_case_nature_id',  $request->get('level1_case_nature_id'));
            }
            if ($request->has('level2_case_id')&& !empty($request->get('level2_case_id'))) {
                $leads->where('level2_case_nature_id',  $request->get('level2_case_id'));
            }
            if ($request->has('level3_case_id')&& !empty($request->get('level3_case_id'))) {
                $leads->where('level3_case_nature_id',  $request->get('level3_case_id'));
            }

            if ($request->has('cli') && !empty($request->get('cli'))) {
                $leads->where('cli', 'like', '%'. $request->get('cli').'%');
            }

            if ($request->has('agent')&& !empty($request->get('agent'))) {
                $leads->where('agent', 'like', '%'. $request->get('agent').'%');
            }

            if ($request->has('near_by_location')&& !empty($request->get('near_by_location'))) {
                $leads->where('near_by_location', 'like', '%'. $request->get('near_by_location').'%');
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
            $leads->whereNotNull('lat');
            $leads->whereNotNull('long');
//            $leads->whereRaw("lat is not null and long is not null");

//            DB::enableQueryLog();

            $retData = $leads->get();
            $retLatLong = [];
            foreach($retData as $row){
                $retLatLong[] = ["lat"=>$row->lat, "long"=>$row->long];
            }
//            return DB::getQueryLog();
            return $retLatLong;
        }
        public function GetCircles(Request $request){
			//DB::enableQueryLog();
			
			$html = '<option value="">Select Circle</option>';
			if ($request->has('district_id')&& !empty($request->get('district_id'))) {
				$districtIds = $request->get('district_id');
				$rsData = DB::table('police_circles')->whereIn('district_id',$districtIds)->where('active',1)->get();
				//return DB::getQueryLog();
				if(isset($rsData)){
					foreach($rsData as $row){
						$html .= '<option value="'.$row->id.'">'.$row->name.'</option>>';
					}
				}
			}
			return $html;
		}
        public function GetStations(Request $request){
            $html = '<option value="">Select Station</option>';
            if ($request->has('police_circle_id')&& !empty($request->get('police_circle_id'))) {
                $rsData = DB::table('police_stations')->where('police_circle_id',$request->get('police_circle_id'))->where('active',1)->get();
                if(isset($rsData)){
                    foreach($rsData as $row){
                        $html .= '<option value="'.$row->id.'">'.$row->name.'</option>>';
                    }
                }
            }
            return $html;
        }
        public function GetLevel2(Request $request){
            $html = '<option value="">Select Level 2</option>';
            if ($request->has('case_nature_id')&& !empty($request->get('case_nature_id'))) {
                $rsData = DB::table('level2_case_natures')->where('level1_case_nature_id',$request->get('case_nature_id'))->where('active',1)->get();
                if(isset($rsData)){
                    foreach($rsData as $row){
                        $html .= '<option value="'.$row->id.'">'.$row->level2_case_nature.'</option>>';
                    }
                }
            }
            return $html;
        }
        public function GetLevel3(Request $request){
            $html = '<option value="">Select Level 3</option>';
            if ($request->has('case_nature_id')&& !empty($request->get('case_nature_id'))) {
                $rsData = DB::table('level3_case_natures')->where('level2_case_nature_id',$request->get('case_nature_id'))->where('active',1)->get();
                if(isset($rsData)){
                    foreach($rsData as $row){
                        $html .= '<option value="'.$row->id.'">'.$row->level3_case_nature.'</option>>';
                    }
                }
            }
            return $html;
        }
    }
