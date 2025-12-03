<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\DataTables;
//use Yajra\Datatables\Datatables;

class PermissionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_permissions');
        $this->middleware('acl:view_permissions_list')->only('index');
        $this->middleware('acl:add_new_permission')->only('create', 'store');
        $this->middleware('acl:edit_permission')->only('edit', 'update');
        $this->middleware('acl:delete_permission')->only('destroy');
    }

    protected function validator(array $data, $id = 0)
    {
        $v = Validator::make($data, [
            'title'                => 'required|max:255|unique:permissions' . ($id ? ",id,$id" : ""),
            'slug'                 => 'sometimes|required|max:255|unique:permissions' . ($id ? ",id,$id" : ""),
            'description'          => 'required|min:4'
        ]);

        $v->sometimes('module_title', 'required|max:100', function ($input) {
            return $input->is_new == 'on';
        });
        $v->sometimes('module_slug', 'required|max:100', function ($input) {
            return $input->is_new == 'on';
        });
        $v->sometimes('module_description', 'required|max:100', function ($input) {
            return $input->is_new == 'on';
        });
        $v->sometimes('module', 'required', function ($input) {
            return $input->is_new != 'on';
        });

        return $v;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Permissions";
        return view('permissions.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Create New Permission";
        $modules = Permission::where('parent_id', '0')->orderBy('title')->get();
        return view('permissions.create', compact('modules', 'page_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $this->validator($request->all());
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            $module_id = '';
            if($request->input('is_new') == 'on')
            {
                if($request->input('module_super_admin') == 'on')
                {
                    $module_super_admin = true;
                }
                else
                {
                    $module_super_admin = false;
                }
                $module = Permission::create([
                    'title' => $request->input('module_title'),
                    'slug' => $request->input('module_slug'),
                    'description' => $request->input('module_description'),
                    'super_admin' => $module_super_admin
                ]);
                $module_id = $module->id;
            }
            else
            {
                $module_id = $request->input('module');
            }

            if($request->input('super_admin') == 'on')
            {
                $super_admin = true;
            }
            else
            {
                 $super_admin = false;
            }

            $permission = Permission::create([
                'title' => $request->input('title'),
                'slug' => $request->input('slug'),
                'description' => $request->input('description'),
                'parent_id' => $module_id,
                'super_admin' => $super_admin
            ]);

            DB::commit();
            log_activity('Permission', $permission->id, 'created', ['data' => $permission]);
            flash(__('messages.PERMISSION_CREATION_SUCCESS'), "success", "success");

            return redirect(route('permissions.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.PERMISSION_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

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
    public function edit(Permission $permission)
    {
        $page_title = "Edit Permission: <span class='sub-heading'>" . $permission->title . "</span>";
        $modules = Permission::where('parent_id', '0')->get();
        return view('permissions.edit', compact('modules', 'permission', 'page_title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Permission $permission)
    {
        $validator = $this->validator($request->all(), $permission->id);

        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try
        {
            $module_id = '';
            if($request->input('is_new') == 'on')
            {
                if($request->input('module_super_admin') == 'on')
                {
                    $module_super_admin = true;
                }
                else
                {
                    $module_super_admin = false;
                }
                $module = Permission::create([
                    'title' => $request->input('module_title'),
                    'slug' => $request->input('module_slug'),
                    'description' => $request->input('module_description'),
                    'super_admin' => $module_super_admin
                ]);
                $module_id = $module->id;
            }
            else
            {
                $module_id = $request->input('module');
            }

            if($request->input('super_admin') == 'on')
            {
                $super_admin = true;
            }
            else
            {
                $super_admin = false;
            }

            $permission->title = $request->input('title');
            $permission->slug = $request->input('slug');
            $permission->description = $request->input('description');
            $permission->parent_id = $module_id;
            $permission->super_admin = $super_admin;
            $permission->update();

            DB::commit();
            log_activity('Permission', $permission->id, 'created', ['data' => $permission]);
            flash(__('messages.PERMISSION_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('permissions.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.PERMISSION_UPDATE_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permission $permission)
    {
        DB::beginTransaction();
        try
        {
            $permission->delete();
            DB::commit();
            flash(__('messages.PERMISSION_DELETE_SUCCESS'), "success", "success");

            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.PERMISSION_DELETE_FAILED'), "danger", "error");

            return back();
        }
    }

    public function ajaxPermissionsData()
    {
        if(Auth::user()->super_admin)
        {
            $permissions = Permission::where('parent_id','!=','0')->with('module')->get();
        }
        else
        {
            $permissions = Permission::where('super_admin','0')->where('parent_id','!=','0')->with('module')->get();
        }

        return DataTables::of($permissions)
            ->addColumn('module', function ($permission)
            {
                $actions = '';
                $actions .= $permission->module->title;

                return $actions;
            })
            ->addColumn('actions', function ($permission)
            {
                $actions = '<div class="btn-toolbar">';
                if (Auth::user()->can('edit_permission'))
                {
                    $actions .= '<a class="btn btn-info btn-sm" href="' . route("permissions.edit", $permission->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_permission'))
                {
                    $actions .= '<form method="post" action="' . route('permissions.destroy', $permission->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'' . __('messages.PERMISSION_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this Role"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= ' </div>';

                return $actions;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
