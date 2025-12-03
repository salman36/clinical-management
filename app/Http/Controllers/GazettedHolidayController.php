<?php

namespace App\Http\Controllers;

use App\Models\GazettedHoliday;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class GazettedHolidayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_holidays');
        $this->middleware('acl:view_holidays_list')->only('index');
        $this->middleware('acl:add_new_hiliday')->only('create', 'store');
        $this->middleware('acl:edit_hiliday')->only('edit', 'update');
        $this->middleware('acl:delete_hiliday')->only('destroy');
    }

    protected function create_validator(array $data, $id = 0)
    {
        $messages = [
            'details.required' => 'Details is Required',
            'holiday_date.required' => 'Holiday Date is Required'
        ];
        return Validator::make($data, [
            'holiday_date' => 'required',
            'details' => 'required'
        ], $messages);
    }

    protected function update_validator(array $data, $id = 0)
    {
        $messages = [
            'details.required' => 'Details is Required',
            'holiday_date.required' => 'Holiday Date is Required'
        ];
        return Validator::make($data, [
            'holiday_date' => 'required',
            'details' => 'required'
        ], $messages);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Gazetted Holidays";

        return view('holiday.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $HOLIDAY_designations = DB::table('designations')->get();
        $page_title = "Create Gazetted Holiday";
        $breadcrumbs = ["Home", "Gazetted Holiday", 'Create New Gazetted Holiday'];

        return view('holiday.create', compact('page_title',  'breadcrumbs',));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validator = $this->create_validator($request->all());

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        try {

            $Holiday               = new GazettedHoliday();
            $Holiday->holiday_date = $request->get('holiday_date');
            $Holiday->description  = $request->get('details');
            $Holiday->save();

            flash(__('messages.HOLIDAY_CREATION_SUCCESS'), "success", "success");
            return redirect(route('gazetted_holiday.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.HOLIDAY_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit( $i)
    {
        $Holiday    = GazettedHoliday::find($i);
        $page_title = "Edit Gazetted Holiday: <span class='sub-heading'>" . $Holiday->holiday_date . " - " . $Holiday->description . "</span>";
        return view('holiday.edit', compact('Holiday', 'page_title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validator = $this->update_validator($request->all(), $Holiday->id);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $id                     = $request->get('id');
            $Holiday                = GazettedHoliday::find($id);
            $Holiday->holiday_date  = $request->get('holiday_date');
            $Holiday->description   = $request->get('details');
            $Holiday->update();

            DB::commit();

            flash(__('messages.HOLIDAY_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('gazetted_holiday.index'));

        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.HOLIDAY_UPDATE_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $Holiday                = GazettedHoliday::find($id);
            $Holiday->delete();
            DB::commit();

            flash(__('messages.HOLIDAY_DELETED_SUCCESS'), "success", "success");

            return back();
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.HOLIDAY_DELETED_FAILED'), "danger", "error");

            return back();
        }
    }
    public function ajaxHolidayData()
    {

        $Holiday = GazettedHoliday::all();
        if (Auth::user()->super_admin) {
        } else {

        }
        return DataTables::of($Holiday)
        ->addColumn('actions', function ($Holiday) {
            $actions = "<div class='btn-toolbar'>";
            // if (Auth::user()->can('edit_user')) {
            $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("gazetted_holiday.edit", $Holiday->id) . '" data-toggle="tooltip" title="Edit Holiday"><i class="fa fa-edit"></i></a>';
            // }
            // if (Auth::user()->can('delete_user')) {
            $actions .= '<form method="post" action="' . route('gazetted_holiday.destroy', $Holiday->id) . '" class="listing-form">
            ' . csrf_field() . '
            ' . method_field('delete') . '
            <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.HOLIDAY_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this User"><i class="fa fa-trash"></i></button>
            </form>';
            // }
            $actions .= "</div>";
            return $actions;
        })
        ->addIndexColumn()
        ->rawColumns(['actions'])
        ->make(TRUE);
    }

}
