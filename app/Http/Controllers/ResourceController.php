<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\PoliceCircle;
use App\Models\PoliceStation;
use App\Models\ResourceType;
use App\Models\Resource;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\DataTables;
//use Yajra\Datatables\Datatables;
use \App\Models\District;
class ResourceController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('acl:manage_users');
    //     $this->middleware('acl:view_users_list')->only('index');
    //     $this->middleware('acl:add_new_user')->only('create', 'store');
    //     $this->middleware('acl:edit_user')->only('edit', 'update');
    //     $this->middleware('acl:delete_user')->only('destroy');
    // }

    protected function create_validator(array $data, $code = 0)
    {
        $lenght = strlen($code)+3;
        $data['resource_id'] = $code.$data['resource_id'];
          $messages = [
            'resource_id.unique' => 'The Resource ID has already been taken',
            'resource_id.digits_between' => 'The Resource ID must be between 1 and 3 Digits.',
        ];
        return Validator::make($data, [
            'district_id'         => 'required',
            'police_circle_id'    => 'required',
            'police_station_id'   => 'required',
            'resource_name'       => 'required',
            'resource_type'       => 'required',
            'phone_number'        => 'required',
            'imei'         => 'required|unique:resources',
            'active'         => 'required'

        ],$messages);
    }
    protected function update_validator(array $data, $id = 0,$code = 0)
    {
        $lenght = strlen($code)+3;
        $data['resource_id'] = $code.$data['resource_id'];
            
         $messages = [
            'resource_id.unique' => 'The Resource ID has already been taken',
            'resource_id.digits_between' => 'The Resource ID must be between 1 and 3 Digits.',
        ];
      return Validator::make($data, [
            'district_id'         => 'required',
            'police_circle_id'    => 'required',
            'police_station_id'   => 'required',
            // 'resource_id'         => 'required|unique:resources,resource_id,'.$id .',id',
//             'resource_id'=> 'required|numeric|digits_between:1,'.$lenght.'|unique:resources'.($id ? ",resource_id,$id" : ''),
            'resource_name'       => 'required',
            'resource_type'       => 'required',
            'phone_number'        => 'required',
            'imei'         => 'required|unique:resources,imei,'.$id .',id',
            'active'         => 'required'
        ],$messages);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Resource";
        return view('resource.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Create New Resource";
        $breadcrumbs = ["Home","Resource", 'Create New Resource'];
        $user_districts = getUserDistricts();
        $resource_types = ResourceType::where('active','1')->get();
        return view('resource.create', compact('roles', 'page_title', 'breadcrumbs', 'clients','user_districts','resource_types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $district = District::find($request->district_id);
        $code = $district->code ;
        $validator = $this->create_validator($request->all(),$code);
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            $get_res = Resource::where('district_id', $request->district_id )->max('district_sequence');
            $resource = new Resource();
            $resource->district_sequence = $get_res+1;
            $get_res = sprintf('%03d', $get_res+1);
            $resource->district_id = $request->get('district_id');
            $resource->police_circle_id = $request->get('police_circle_id');
            $resource->police_station_id = $request->get('police_station_id');
            $resource->resource_id = $district->short_name.$get_res;
            $resource->resource_name = $request->get('resource_name');
            $resource->resource_type = $request->get('resource_type');
            $resource->phone_number = $request->get('phone_number');
            $resource->imei = $request->get('imei');
            $resource->active = $request->get('active');
            $resource->created_by =  Auth::id();
            $resource->save();
            DB::commit();
            log_activity('Resource', $resource->id, 'created', ['data' => $resource]);
            flash(__('messages.RESOURCE_CREATION_SUCCESS'), "success", "success");
            return redirect(route('resource.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.RESOURCE_CREATION_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Show the form for creating a new virtual resource.
     *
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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Resource $resource)
    {
        $page_title = "Edit Resource: <span class='sub-heading'>" . $resource->resource_name . " " . $resource->resource_id . "</span>";
        $user_districts = getUserDistricts();
        $resource_types = ResourceType::where('active','1')->get();
//        if (Auth::user()->super_admin)

        return view('resource.edit', compact('resource','user_districts', 'resource_types','page_title'));
        }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,Resource $resource)
    {
        $district = District::find($request->district_id);
        $code = $district->code ;

        $validator = $this->update_validator($request->all(), $resource->id, $code);
        // dd($validator);
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            if ($request->district_id != $resource->district_id ){
                $get_res = Resource::where('district_id', $request->district_id )->max('district_sequence');
                $resource->district_sequence = $get_res+1;
                $get_res = sprintf('%03d', $get_res+1) ;
                $resource->resource_id = $district->short_name.$get_res;
                $resource->district_id = $request->get('district_id');
            }
         $resource->police_circle_id = $request->get('police_circle_id');
         $resource->police_station_id = $request->get('police_station_id');
         $resource->resource_name = $request->get('resource_name');
         $resource->resource_type = $request->get('resource_type');
         $resource->phone_number = $request->get('phone_number');
         $resource->imei = $request->get('imei');
         $resource->active = $request->get('active');
         $resource->updated_by =  Auth::id();
         $resource->update();
         DB::commit();
         log_activity('Resource', $resource->id, 'updated', ['data' => $resource]);
         flash(__('messages.RESOURCE_UPDATE_SUCCESS'), "success", "success");

         return redirect(route('resource.index'));
     }
     catch (Exception $e)
     {
        DB::rollback();
        flash(__('messages.RESOURCE_UPDATE_FAILED'), "danger", "error");

        return back();
    }
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Resource $resource)
    {
        DB::beginTransaction();
        try
        {
            $resource->delete();
            DB::commit();
            log_activity('Resource', $resource->id, 'deleted', ['data' => $resource]);
            flash(__('messages.RESOURCE_DELETED_SUCCESS'), "success", "success");

            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.RESOURCE_DELETED_FAILED'), "danger", "error");

            return back();
        }
    }

    public function ajaxResourceData()
    {

//        $resource = Resource::all();
        $resource = DB::select("SELECT
                            D.`name` AS district_id,
                            PS.`name` AS police_station_id ,
                            PC.`name` AS police_circle_id,
                            R.resource_id,
                            R.resource_name,
                            R.resource_type,
                            R.phone_number,
                            R.imei,
                            R.status,
                            R.id
                        FROM
                            psca_15.resources AS R
                            LEFT JOIN districts AS D ON R.district_id = D.id
                            LEFT JOIN police_stations AS PS ON R.police_station_id = PS .id
                            LEFT JOIN police_circles AS PC ON R.police_circle_id = PC.id");

        return DataTables::of($resource)
        ->editColumn('district_id', function ($resource)
        {
            return $resource->district_id;
        })
        ->editColumn('police_circle_id', function ($resource)
        {
            return $resource->police_circle_id;
        })->editColumn('police_station_id', function ($resource)
        {
            return $resource->police_station_id;

        })->editColumn('resource_id', function ($resource)
        {
            return $resource->resource_id;
        })->editColumn('resource_name', function ($resource)
        {
            return $resource->resource_name;
        })->editColumn('resource_type', function ($resource)
        {
            return $resource->resource_type;
        })->editColumn('phone_number', function ($resource)
        {
            return $resource->phone_number;
        })->editColumn('imei', function ($resource)
        {
            return $resource->imei;
        })
        ->editColumn('status', function ($resource)
        {
            return ucwords($resource->status)  ;
        })
        ->addColumn('actions', function ($resource)
        {
            $actions = "<div class='btn-toolbar'>";
            // if (Auth::user()->can('edit_user'))
                // {
            $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("resource.edit", $resource->id) . '" data-toggle="tooltip" title="Edit resource"><i class="fa fa-edit"></i></a>';
                // }
                // if (Auth::user()->can('delete_user'))
                //     {
            // $actions .= '<form method="post" action="' . route('resource.destroy', $resource->id) . '" class="listing-form">
            // ' . csrf_field() . '
            // ' . method_field('delete') . '
            // <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.RESOURCE_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this Resource"><i class="fa fa-trash"></i></button>
            // </form>';
                    // }
            $actions .= "</div>";
            return $actions;
        })

        ->addColumn('actions', function ($resource)
        {
            $actions = "<div class='btn-toolbar'>";



                            // if (Auth::user()->can('edit_user'))
                                // {
            $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("resource.edit", $resource->id) . '" data-toggle="tooltip" title="Edit Resource"><i class="fa fa-edit"></i></a>';
                                // }
                                // if (Auth::user()->can('delete_user'))
                                    // {
            // $actions .= '<form method="post" action="' . route('resource.destroy', $resource->id) . '" class="listing-form">
            // ' . csrf_field() . '
            // ' . method_field('delete') . '
            // <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.RESOURCE_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this Resource"><i class="fa fa-trash"></i></button>
            // </form>';
                                    // }
            $actions .= "</div>";
            return $actions;
        })
        ->rawColumns(['actions', 'resources'])
        ->make(TRUE);
    }
    public function get_circle(Request $request)
    {

        $policeCircle = PoliceCircle::where(['active' => '1' , 'district_id' =>  $request->input('district_id')])->get();

        $html = "<option value=''>Select Police Circle";
        foreach($policeCircle as $circle)
        {
            $html .= "<option value='" . $circle['id'] . "'" . (isset($request['selected']) && $request['selected'] != "" && $circle["id"] == $request['selected'] ? 'selected="" ' : '') . ">" . $circle['name'] . "</option>";
        }
        return $html;
    }
    public function getPoliceStation(Request $request)
    {
        $policestation = PoliceStation::where(['active' => '1' , 'police_circle_id' =>  $request->input('police_circle_id')])->get();

        $html = "<option value=''>Select Police Station";
        foreach($policestation as $station)
        {
            $html .= "<option value='" . $station['id'] . "' " . (isset($request['selected']) && $request['selected'] != "" && $station["id"] ==  $request['selected'] ? 'selected="selected"' : '') . ">" . $station['name'] . "</option>";
        }
        return $html;
    }
    public function viewResourceLocation()
    {
        $list  = "Resource Location";
        $page_title = "Resource Location";

        $global_heading_bar_right_button = '<h3 class="box-title pull-right"><button id="show_hide_search_button" type="button" class="btn btn-success pull-right"><i class="fa fa-plus"></i> &nbsp;Search Filter</button></h3>';

        $user_districts = getUserDistricts();
        $hideSidebar = 1;

        return View('resource.view_location',compact('page_title','list','user_districts', 'hideSidebar', 'global_heading_bar_right_button'));
    }
    public function getResourceLocation(Request $request){
//        return $resource = Resource::all();
        $resource = DB::table('resources');

        if ( !  Auth::user()->can('view_all_district') )
        {
            $user_district_ids = getUserDistricts('ids_arr');
            if($user_district_ids <> '')
            {
                $resource->whereIn("district_id", $user_district_ids);
            }
            else
            {
                $resource->where("district_id", "");
            }
        }
		
        if ($request->has('district_id')&& !empty($request->get('district_id') ) ) {
			$districtIds = $request->get('district_id');
            $resource->whereIn('district_id',$districtIds);
        }

        if ($request->has('circle_id')&& !empty($request->get('circle_id') ) ) {
            $resource->where('police_circle_id', $request->get('circle_id'));
        }

        if ($request->has('station_id')&& !empty($request->get('station_id') ) ) {
            $resource->where('police_station_id', $request->get('station_id'));
        }

        //$resource->whereRaw("case_status is not null and case_status NOT IN ('invalid')");
        //DB::enableQueryLog();
        $retData = $resource->get();
        
        //$retData['lat'] = str_replace('"', '', $retData['lat']);
        //$retData['long'] = str_replace('"', '', $retData['long']);
        $tArr = [];
        
        foreach($retData as $ret)
        {
            $ret->lat = str_replace('"', '', $ret->lat);
            $ret->long = str_replace('"', '', $ret->long);
            $tArr[] = $ret;
        }
        
        //dd($tArr);
        //return DB::getQueryLog();
		return $tArr;
		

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
}
