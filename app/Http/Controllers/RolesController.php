<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\Facades\DataTables;
//use Yajra\Datatables\Facades\Datatables;

class RolesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
//        $this->middleware('acl:manage_roles');
//        $this->middleware('acl:view_roles_list')->only('index');
//        $this->middleware('acl:add_new_role')->only('create', 'store');
//        $this->middleware('acl:edit_role')->only('edit', 'update');
//        $this->middleware('acl:delete_role')->only('destroy');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'title'                => 'required|max:255',
            'slug'                 => 'sometimes|required|max:255|unique:roles',
            'description'          => 'required|min:4',
            'selected_permissions' => 'required'
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Roles";
        return view('roles.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Add New Role";
        if(Auth::user()->super_admin)
        {
            $permissions = Permission::where('parent_id', '0')->orderBy('parent_id')->with('permissions')->get();
        }
        else
        {
            $permissions = Permission::where(['parent_id' => '0', 'super_admin' => '0'])->orderBy('parent_id')->with(['permissions' => function ($query) {
                $query->where('super_admin', '0');
            }])->get();
        }

        return view('roles.create', compact('permissions', 'page_title'));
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
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            if($request->input('super_admin') == 'on')
            {
                $super_admin = true;
            }
            else
            {
                $super_admin = false;
            }

            $role = Role::create([
                'title' => $request->input('title'),
                'slug' => $request->input('slug'),
                'description' => $request->input('description'),
                'super_admin' => $super_admin
            ]);

            $selected_permissions = explode(',', $request->get('selected_permissions'));

            foreach ($selected_permissions as $permission)
            {
                $role->permissions()->attach($permission);
            }
            DB::commit();
            log_activity('Role', $role->id, 'created', ['data' => $role->permissions]);
            flash(__('messages.ROLE_CREATION_SUCCESS'), "success", "success");

            return redirect(route('roles.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.ROLE_CREATION_FAILED'), "danger", "error");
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
    public function edit(Role $role)
    {
        $page_title = "Edit Role: <span class='sub-heading'>" . $role->title . "</span>";
        if(Auth::user()->super_admin)
        {
            $permissions = Permission::where('parent_id', '0')->orderBy('parent_id')->with('permissions')->get();
        }
        else
        {
            $permissions = Permission::where(['parent_id' => '0', 'super_admin' => '0'])->orderBy('parent_id')->with(['permissions' => function ($query) {
                $query->where('super_admin', '0');
            }])->get();
        }

        return view('roles.edit', compact('role', 'permissions', 'page_title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int                      $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Role $role)
    {
        $validator = $this->validator($request->all());
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        $super_admin_context = false;
        if(Auth::user()->super_admin)
        {
            $super_admin_context = true;
        }
        DB::beginTransaction();
        try
        {
            if($request->input('super_admin') == 'on')
            {
                $super_admin = true;
            }
            else
            {
                $super_admin = false;
            }

            $role->title = $request->get('title');
            $role->description = $request->get('description');
            $role->super_admin = $super_admin;
            $role->save();

            foreach ($role->permissions as $permission)
            {
                if($super_admin_context)
                {
                    $role->permissions()->detach($permission->id);
                }
                else
                {
                    if(!$permission->super_admin)
                    {
                        $role->permissions()->detach($permission->id);
                    }
                }
            }

            $selected_permissions = explode(',', $request->get('selected_permissions'));

            foreach ($selected_permissions as $permission)
            {
                $role->permissions()->attach($permission);
            }
            DB::commit();
            log_activity('Role', $role->id, 'updated', ['data' => $role->permissions]);
            flash(__('messages.ROLE_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('roles.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.ROLE_UPDATE_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        $role->delete();
        log_activity('Role', $role->id, 'deleted', ['data' => $role]);
        flash(__('messages.ROLE_DELETED_SUCCESS'), "success", "success");

        return redirect(route('roles.index'));
    }

    public function ajaxRolesData()
    {
        if(Auth::user()->super_admin)
        {
            $roles = Role::get();
        }
        else
        {
            $roles = Role::where('super_admin','0')->get();
        }

        return DataTables::of($roles)
            ->addColumn('actions', function ($role)
            {
                $actions = '<div class="btn-toolbar">';
                if (Auth::user()->can('edit_role'))
                {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("roles.edit", $role->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_role'))
                {
                    $actions .= '<form method="post" action="' . route('roles.destroy', $role->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.ROLE_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this Role"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= "</div>";
                return $actions;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
