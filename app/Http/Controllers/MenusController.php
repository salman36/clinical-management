<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Permission;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Route;
use Validator;
use Yajra\DataTables\DataTables;
//use Yajra\Datatables\Datatables;

class MenusController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_menus');
        $this->middleware('acl:view_menus_list')->only('index');
        $this->middleware('acl:add_new_menu')->only('create', 'store', 'updateMenuOrder');
        $this->middleware('acl:edit_menu')->only('edit', 'update', 'updateMenuOrder');
        $this->middleware('acl:delete_menu')->only('destroy');
    }

    protected function validator(array $data, $id = 0)
    {
        $v = Validator::make($data, [
            'title'                => 'required|max:255|unique:menus' . ($id ? ",id,$id" : ""),
            'display_name'         => 'required|max:255',
            'route_name'           => 'required',
            'permission'           => 'required',
            'active'               => 'required'
        ]);

        return $v;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Menus";
        return view('menus.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Manage Menus";
        $icons = get_fa_icons();
        $all_routes = array_sort(Route::getRoutes());
        $all_menus = Menu::where('active', '1')->orderBy('title')->get();
        $menus =  Menu::where('parent_id', '0')->where('active', '1')->orderBy('order')->get();
        $permissions = Permission::orderBy('title')->get();
        return view('menus.create', compact('menus', 'page_title', 'permissions', 'icons', 'all_menus', 'all_routes'));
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
            $menu = $request->all();
            if(empty($menu['parent_id']))
            {
                $menu['parent_id'] = 0;
            }
            if(empty($menu['route_name']))
            {
                $menu['route_name'] = '#';
            }
            Menu::create($menu);
            DB::commit();
            flash(__('messages.MENU_CREATION_SUCCESS'), "success", "success");

            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.MENU_CREATION_FAILED'), "danger", "error");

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
     * @param  Menu  $menu_item
     * @return \Illuminate\Http\Response
     */
    public function edit(Menu $menu)
    {
        $page_title = "Manage Menus";
        $icons = str_replace("-", " ", get_fa_icons());
        $all_routes = array_sort(Route::getRoutes());
        $all_menus = Menu::where('active', '1')->orderBy('title')->get();
        $menus =  Menu::where('parent_id', '0')->where('active', '1')->orderBy('order')->get();
        $permissions = Permission::orderBy('title')->get();
        return view('menus.edit', compact(['menus', 'menu', 'page_title', 'permissions', 'icons', 'all_menus', 'all_routes']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Menu $menu)
    {
        $validator = $this->validator($request->all(), $menu->id);
        if ($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            $menu->title = $request->input('title');
            $menu->display_name = $request->input('display_name');
            $menu->icon = $request->input('icon');
            $menu->description = $request->input('description');
            $menu->route_name = $request->input('route_name');
            $menu->permission = $request->input('permission');
            if(empty($request->input('parent_id')))
            {
                $menu->parent_id = 0;
            }
            else
            {
                $menu->parent_id = $request->input('parent_id');
            }
            if(empty($request->input('route_name')))
            {
                $menu->route_name = '#';
            }
            else
            {
                $menu->route_name = $request->input('route_name');
            }
            $menu->active = $request->input('active');
            if($request->input('active') == 0){
                $menu->order = 0;
            }
            $menu->update();

            $child_menus =  Menu::where('parent_id', $menu->id)->with('children')->get();
            $child_menus_array =  create_menus_array($child_menus);
            if(count($child_menus_array) > 0 && $menu->active == 0) {
                foreach ($child_menus_array as $cm) {
                    $chile_menu_item = Menu::find($cm["id"]);
                    $chile_menu_item->active = 0;
                    $chile_menu_item->parent_id = 0;
                    $chile_menu_item->order = 0;
                    $chile_menu_item->update();
                }
            }

            DB::commit();
            flash(__('messages.MENU_UPDATE_SUCCESS'), "success", "success");

            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.MENU_UPDATE_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Update Menu Order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateMenuOrder(Request $request)
    {
        DB::beginTransaction();
        try
        {
            $menus = json_decode($request->input('menus'));
            $menus_array =  create_menus_array($menus);
            foreach ($menus_array as $menu)
            {
                $menu_item = Menu::find($menu["id"]);
                $menu_item->parent_id = $menu["parent_id"];
                $menu_item->order = $menu["order"];
                $menu_item->update();

            }
            DB::commit();
            flash(__('messages.MENU_REORDER_SUCCESS'), "success", "success");

            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.MENU_REORDER_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Menu $menu)
    {
        DB::beginTransaction();
        try
        {
            $child_menus =  Menu::where('parent_id', $menu->id)->with('children')->get();
            if(count($child_menus) > 0){
                DB::rollback();
                flash(__('messages.MENU_DELETED_EXCEPTION'), "danger", "error");
            } else {
                $menu->delete();
                DB::commit();
                flash(__('messages.MENU_DELETED_SUCCESS'), "success", "success");
            }
            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.MENU_DELETED_FAILED'), "danger", "error");

            return back();
        }
    }

    public function ajaxMenusData()
    {
        if(Auth::user()->super_admin)
        {
            $menus = Menu::get();
        }
        else
        {
            $menus = Menu::where('super_admin','0')->get();
        }

        return DataTables::of($menus)
            ->editColumn('active', function ($menu)
            {
                if($menu->active == 0)
                {
                    $actions = "No";
                }
                else
                {
                    $actions = "Yes";
                }

                return $actions;
            })
            ->addColumn('actions', function ($menu)
            {
                $actions = '<div class="btn-toolbar">';
                if (Auth::user()->can('edit_menu'))
                {
                $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("menus.edit", $menu->id) . '" data-toggle="tooltip" title="Edit Menu"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_menu'))
                {
                    $actions .= '<form method="post" action="' . route('menus.destroy', $menu->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.MENU_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this Menu Item"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= "</div>";
                return $actions;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
