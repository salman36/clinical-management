<?php

namespace App\Http\Controllers;

use App\Models\IvrVariable;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
//use Yajra\Datatables\Facades\Datatables;
use Yajra\DataTables\Facades\DataTables;

class IvrVariablesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_ivrvariables');
        $this->middleware('acl:view_ivrvariables_list')->only('index');
        $this->middleware('acl:add_ivrvariable')->only('create', 'store');
        $this->middleware('acl:edit_ivrvariable')->only('edit', 'update');
        $this->middleware('acl:delete_ivrvariable')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $page_title = 'IVR Variables';
        return view('ivrvariables.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Add New IVR Variable";
        return view('ivrvariables.create', compact('page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $this->validator($request->all());
        if ($validator->fails()) {
            flash(__("messages.IVRVARIABLE_CREATION_FAILED"), "danger", "error");
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {

            $record = [];
            $record['var_name'] = $request->input('var_name');
            $record['var_value'] = $request->input('var_value');
            $record['var_is_changeable'] = $request->input('var_is_changeable');
            $record['var_created_on'] = time('U');

            IvrVariable::create($record);
            DB::commit();
            flash(__('messages.IVRVARIABLE_CREATION_SUCCESS'), "success", "success");
            return redirect(route('ivrvariables.index'));

        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.IVRVARIABLE_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(IvrVariable $ivrvariable)
    {
        $page_title = 'Edit IVR Variable';
        return view('ivrvariables.edit', compact('ivrvariable', 'page_title'));
    }

    protected function validator(array $data, $id = 0)
    {
        $rules = [
            'var_name' => 'required|max:255',
            'var_value' => 'required|max:255',
            'var_is_changeable' => 'required'
        ];

        $v = Validator::make($data, $rules);
        return $v;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, IvrVariable $ivrvariable)
    {
        $validator = $this->validator($request->all(), $ivrvariable->id);
        if ($validator->fails()) {
            flash(__('messages.IVRVARIABLE_UPDATE_FAILED'), "danger", "error");
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {

            $ivrvariable->var_name = $request->input('var_name');
            $ivrvariable->var_value = $request->input('var_value');
            $ivrvariable->var_is_changeable = $request->input('var_is_changeable');
            $ivrvariable->var_modified_on = date('U');
            $ivrvariable->update();

            DB::commit();
            log_activity('IvrVariable', $ivrvariable->id, 'updated');
            flash(__('messages.IVRVARIABLE_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('ivrvariables.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.IVRVARIABLE_UPDATE_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(IvrVariable $ivrvariable)
    {
        if ($ivrvariable->delete()) {
            flash(__('messages.IVRVARIABLE_DELETED_SUCCESS'), "success", "success");
        } else {
            flash(__('messages.IVRVARIABLE_DELETED_FAILED'), "danger", "error");
        }

        log_activity('IVRVariable', $ivrvariable->id, 'deleted', ['data' => $ivrvariable]);

        return redirect(route('ivrvariables.index'));
    }

    public function ajaxList()
    {

        $ivrvariables = IvrVariable::all();

        return DataTables::of($ivrvariables)
            ->addColumn('actions', function ($ivrvariable) {

                $actions = "<div class='btn-toolbar'>";
                if (Auth::user()->can('edit_ivrvariable')) {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("ivrvariables.edit", $ivrvariable->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_ivrvariable')) {
                    $actions .= '<form method="post" action="' . route('ivrvariables.destroy', $ivrvariable->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.IVRVARIABLE_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this IVR variable"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= '</div>';
                return $actions;
            })
            ->editColumn('var_created_on', function ($ivrvariable) {
                return date('Y-m-d H:i:s', $ivrvariable->var_created_on);
            })
            ->editColumn('var_modified_on', function ($ivrvariable) {
                $modified_at = '-';
                if ($ivrvariable->var_modified_on > 0) {
                    $modified_at = date('Y-m-d H:i:s', $ivrvariable->var_modified_on);
                }
                return $modified_at;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
