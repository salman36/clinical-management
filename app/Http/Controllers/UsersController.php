<?php

namespace App\Http\Controllers;

use App\Models\Reason;
use App\Models\UserAssignment;
use App\Models\userCategories;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_users');
        $this->middleware('acl:view_users_list')->only('index');
        $this->middleware('acl:add_new_user')->only('create', 'store');
        $this->middleware('acl:edit_user')->only('edit', 'update');
        $this->middleware('acl:delete_user')->only('destroy');
    }

    protected function create_validator(array $data, $id = 0)
    {
        $messages = [
            'email.unique' => 'The email has already been taken',
//            'contact_number.unique' => 'Contact Number must be unique',
//            'contact_number.digits' => 'Contact Number must be contain 11 characters',
//            'contact_number.required' => 'Contact Number is Required',
        ];
        return Validator::make($data, [
            'username' => 'required|unique:users',
            'email' => 'required|email|max:255|unique:users' . ($id ? ",id,$id" : ''),
            //'contact_number' => 'required|numeric|digits:11|unique:users' . ($id ? ",id,$id" : ''),
            'password' => 'required|min:6|confirmed',
            'first_name' => 'required',
            'last_name' => 'required',
            'roles' => 'required'
        ], $messages);
    }

    protected function update_validator(array $data, $id = 0)
    {
        $messages = [
            'email.unique' => 'The email has already been taken',
            'contact_number.unique' => 'Contact Number must be unique',
            'contact_number.digits' => 'Contact Number must be contain 11 characters',
            // 'contact_number.required' => 'Contact Number is Required',
        ];
        return Validator::make($data, [
            'email' => 'required|email|max:255|unique:users' . ($id ? ",email,$id" : ''),
            'contact_number' => 'numeric|digits:11|unique:users' . ($id ? ",contact_number,$id" : ''),
            'first_name' => 'required',
            'last_name' => 'required',
            'roles' => 'required'
        ], $messages);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Users";
        return view('users.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $user_designations = DB::table('designations')->get();
        $page_title = "Create New User";
        $breadcrumbs = ["Home", "Users", 'Create New User'];
        $roles = Role::get();
        $twofa_types = ["" => "Default", "google2fa" => "Google Authenticator", "email" => "Email", "sms" => "SMS"];
        return view('users.create', compact('roles', 'page_title', 'breadcrumbs','twofa_types'));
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
        DB::beginTransaction();
        try {

            $user = new User();
            $user->username = $request->get('username');
            $user->email = $request->get('email');
            $user->first_name = $request->get('first_name');
            $user->last_name = $request->get('last_name');
            $user->contact_number = ($request->get('contact_number') != '' ? $request->get('contact_number') : '');
            if ($request->get('password') != '') {
                $user->password = bcrypt($request->get('password'));
            }
            $user->twofa_type = $request->get('twofa_type');
            $user->save();

            foreach ($request->get('roles') as $role) {
                $user->roles()->attach($role);
            }
            unset($complaints);
            //$queries = DB::getQueryLog();
            DB::commit();
            //log_activity('User', $user->id, 'created', ['data' => $user->roles]);
            flash(__('messages.USER_CREATION_SUCCESS'), "success", "success");
            return redirect(route('users.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

    public function getRealQuery($query, $dumpIt = false)
    {
        $params = array_map(function ($item) {
            return "'{$item}'";
        }, $query->getBindings());
        $result = str_replace_array('\?', $params, $query->toSql());
        if ($dumpIt) {
            dd($result);
        }
        return $result;
    }

    /**
     * Show the form for creating a new virtual resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function assignVirtualQueue(User $user)
    {
        $page_title = "Assign Virtual Queue: <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        $assign_virtual_queues = $user->virtualQueues()->get();
        $virtual_queues = VirtualQueue::groupBy('virtual_queue')->select('virtual_queue', DB::raw('count(*) as total'))->where('active', 'Y')->get();

        $arr_assign_virtual_queues = [];
        foreach ($assign_virtual_queues as $vq) {
            $arr_assign_virtual_queues[] = $vq->virtual_queue;
        }

        return view('users.assign_virtual_queue', compact('user', 'page_title', 'breadcrumbs', 'virtual_queues', 'arr_assign_virtual_queues'));
    }


    /**
     * add assign client
     */

    public function addVirtualQueue(Request $request, User $user)
    {
        DB::beginTransaction();
        try {
            foreach ($user->virtualQueues() as $vq) {
                $user->virtualQueues()->detach($vq->virtual_queue);
            }

            foreach ($request->get('virtual_queue_assigned') as $virtual_queue) {
                $vq = VirtualQueue::where('virtual_queue', $virtual_queue)->first();

                $vqAttach = [
                    $virtual_queue => [
                        'active' => 'Y',
                        'campaign_type' => $vq->virtual_queue_type,
                        'campaign_id' => $vq->ccm_campaign_id,
                        'client_id' => $vq->client_id
                    ]
                ];

                $user->virtualQueues()->attach($vqAttach);
            }

            DB::commit();
            //log_activity('User', $user->id, 'client_updated', ['data' => $user->virtualQueues()->get()]);
            flash(__('messages.USER_VQ_ASSIGN_SUCCESS'), "success", "success");

            return redirect(route('users.assign_virtual_queue', $user->id));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_VQ_ASSIGN_FAILED'), "danger", "error");
            return back();
        }
    }


    /**
     * add assign client
     */

    public function addClient(Request $request, User $user)
    {
        DB::beginTransaction();
        try {
            //$user->ccmClient()->sync($request->get('clients_assigned'));
            foreach ($user->ccmClients() as $client) {
                $user->ccmClients()->detach($client->Id);
            }

            foreach ($request->get('clients_assigned') as $client_id) {
                $user->ccmClients()->attach($client_id);
            }

            DB::commit();
            log_activity('User', $user->id, 'client_updated', ['data' => $user->ccmClients()->get()]);
            flash(__('messages.USER_CLIENT_ASSIGN_SUCCESS'), "success", "success");

            return redirect(route('users.assign_client', $user->id));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_CLIENT_ASSIGN_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * display assign client
     */

    public function assignCampaign(User $user)
    {

        $page_title = "Assign Campaign : <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        $assignCampaign = $user->campaignRelation()->get();

        //print_r($assignClients ); exit;

        $campaigns = Campaign::get()->where('active', 'Y');
        $assign_campaign_arr = [];
        foreach ($assignCampaign as $campaign) {
            $assign_campaign_arr[] = $campaign->id; //$client->client_name;
        }

        return view('users.assign_campaign', compact('user', 'page_title', 'breadcrumbs', 'assign_campaign_arr', 'campaigns'));
    }


    /**
     * display assign client
     */
    public function addCampaign(Request $request, User $user)
    {
        DB::beginTransaction();
        try {
            //$user->ccmClient()->sync($request->get('clients_assigned'));
            foreach ($user->campaignRelation() as $campaign) {
                $user->campaignRelation()->detach($campaign->id);
            }

            foreach ($request->get('campaign_assigned') as $campaign_id) {
                $user->campaignRelation()->attach($campaign_id);
            }

            DB::commit();
            log_activity('User', $user->id, 'client_updated', ['data' => $user->campaignRelation()->get()]);
            flash(__('messages.USER_CLIENT_ASSIGN_SUCCESS'), "success", "success");

            return redirect(route('users.assign_campaign', $user->id));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_CLIENT_ASSIGN_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * display assign client
     */

    public function assignClient(User $user)
    {

        $page_title = "Assign Clients : <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        $assignClients = $user->ccmClients()->get();
        $clients = Client::get()->where('active', 'Y');
        $assign_client_arr = [];
        foreach ($assignClients as $client) {
            $assign_client_arr[] = $client->Id; //$client->client_name;
        }

        return view('users.assign_client', compact('user', 'page_title', 'breadcrumbs', 'assign_client_arr', 'clients'));
    }

    /**
     * display assign client
     */

    public function assignReport(User $user)
    {

        $page_title = "Assign Reports : <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        $assignReports = $user->reports()->get();

        $reports = Report::get()->where('active', 'Y');
        $assign_report_arr = [];
        foreach ($assignReports as $report) {
            $assign_report_arr[] = $report->report_id;
        }

        return view('users.assign_report', compact('user', 'page_title', 'breadcrumbs', 'assign_report_arr', 'reports'));
    }

    /**
     * add assign client
     */

    public function addReport(Request $request, User $user)
    {
        DB::beginTransaction();
        try {
            //$user->ccmClient()->sync($request->get('clients_assigned'));
            foreach ($user->reports() as $report) {
                $user->reports()->detach($report->report_id);
            }

            foreach ($request->get('reports_assigned') as $report) {
                $user->reports()->attach($report);
            }

            DB::commit();
            log_activity('User', $user->id, 'report_updated', ['data' => $user->reports()->get()]);
            flash(__('messages.USER_REPORT_ASSIGN_SUCCESS'), "success", "success");

            return redirect(route('users.assign_report', $user->id));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_REPORT_ASSIGN_FAILED'), "danger", "error");
            return back();
        }
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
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
    public function edit(User $user)
    {
        $page_title = "Edit User: <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        if (Auth::user()->super_admin) {
            $roles = Role::orderBy('title')->get();
        } else {
            $roles = Role::where('super_admin', '0')->orderBy('title')->get();
        }
        $twofa_types = ["" => "Default", "google2fa" => "Google Authenticator", "email" => "Email", "sms" => "SMS"];
        return view('users.edit', compact('user', 'roles', 'page_title','twofa_types'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {

        $validator = $this->update_validator($request->all(), $user->id);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $user->email = $request->get('email');
            $user->first_name = $request->get('first_name');
            $user->last_name = $request->get('last_name');
            $user->contact_number = ($request->get('contact_number') != '' ? $request->get('contact_number') : '');
            if ($request->get('password') != '') {
                $user->password = bcrypt($request->get('password'));
            }
            $user->twofa_type = $request->get('twofa_type');

            if($request->has('reset_google_authenticator')){
                $user->g2fa_secret = null;
            }
            $user->save();

            foreach ($user->roles as $role) {
                $user->roles()->detach($role->id);
            }

            foreach ($request->get('roles') as $role) {
                $user->roles()->attach($role);
            }

            DB::commit();
            //log_activity('User', $user->id, 'updated', ['data' => $user->roles]);
            flash(__('messages.USER_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('users.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_UPDATE_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            log_activity('Client', $user->id, 'deleted', ['data' => $user]);
            flash(__('messages.USER_DELETED_SUCCESS'), "success", "success");

            return back();
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_DELETED_FAILED'), "danger", "error");

            return back();
        }
    }

    /* get sub reasons */
    public function getSubReasons(Request $request)
    {
        $selected_values = $request->post('selected_values');
        $sub_reasons = DB::table('sub_reasons')->whereIn('reason_id' , $selected_values)->orderBy('name' , 'asc')->get();
        $html = "<select multiple='multiple' name=\"user_sub_reasons[]\" id=\"user_sub_reasons\" class=\"form-control\"
                                size=\"20\">";
        $ul = "";
        if ($sub_reasons->count()>0){
            foreach ($sub_reasons as $sub_reason) {
                $html .= "<option value='" . $sub_reason->id . "' " . ">" . $sub_reason->name . "</option>";
                $ul .= '<li class="ms-elem-selectable" ms-value="'.$sub_reason->id.'">'.$sub_reason->name.' </li>';
            }
        }
        $html .= '</select>';
        return [
            'html' =>$html,
            'ul' =>$ul,
        ];
    }

    public function userAssignment(Request $request, $id)
    {
        $page_title = "User Assignments";
        $reasons = Reason::get();
        return view('users.assignments', compact('page_title', 'reasons', 'id'));
    }

    public function userAssignmentStore(Request $request , $id)
    {
        $validator =  Validator::make($request->all(), [
            'user_reasons' => 'required'
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {

            $user_reasons = $request->post('user_reasons');
            $user_sub_reasons = $request->post('user_sub_reasons');

            $user_reasons = implode(', ', $user_reasons);

            if (count($user_sub_reasons)>0){
                $user_sub_reasons = implode(', ', $user_sub_reasons);
            }else{
                $user_sub_reasons = 0;
            }

            $data = [
                    'user_id' =>$id,
                    'reasons_id' =>$user_reasons,
                    'sub_reasons_id' =>$user_sub_reasons,
                    'escalation_level' =>1,
                    'created_by' => Auth::id(),
                    'created_at' =>  time(),
            ];
            //dd($data);
            $user = UserAssignment::firstOrCreate(
                [
                    'user_id' => $id
                ]
                ,$data
            );

            DB::commit();
            flash(__('messages.USER_UPDATE_SUCCESS'), "success", "success");
            return redirect(route('users.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.USER_UPDATE_FAILED'), "danger", "error");
            return back();
        }
    }

    public function ajaxUsersData()
    {
        if (Auth::user()->super_admin) {
            $users = User::with('roles');
        } else {
            $users = User::where('super_admin', '0')->whereHas('roles', function ($query) {
                $query->where('super_admin', '==', '0');
            });
        }
        return DataTables::of($users)
            ->editColumn('roles', function ($user) {
                $roles_data = '';
                foreach ($user->roles as $role) {
                    $roles_data .= "<span class='label label-default'>" . $role->title . "</span> ";
                }

                return $roles_data;
            })
            ->addColumn('user_assignment', function ($user) {
                $actions = ' <div class="btn-toolbar"><a class="btn btn-success btn-sm action-btn" href="' . route("users.assignment", $user->id) . '" data-toggle="tooltip" title="Add/Edit User Assignments"><i class="fa fa-gears"></i></a> </div>';
                return $actions;
            })
            ->addColumn('actions', function ($role) {
                $actions = "<div class='btn-toolbar'>";
                if (Auth::user()->can('edit_user')) {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("users.edit", $role->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_user')) {
                    $actions .= '<form method="post" action="' . route('users.destroy', $role->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.USER_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this User"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= "</div>";
                return $actions;
            })
            ->addColumn('actions', function ($role) {
                $actions = "<div class='btn-toolbar'>";
                if (Auth::user()->can('user_assign_clients')) {
                    $actions .= '<a class="btn btn-primary btn-sm action-btn" href="' . route("users.assign_client", $role->id) . '" data-toggle="tooltip" title="Assign Clients">Clients</a>';
                }
                if (Auth::user()->can('user_assign_reports')) {
                    $actions .= '<a class="btn btn-primary btn-sm action-btn" href="' . route("users.assign_report", $role->id) . '" data-toggle="tooltip" title="Assign Reports">Reports</a>';
                }
                if (Auth::user()->can('user_assign_campaigns')) {
                    $actions .= '<a class="btn btn-primary btn-sm action-btn" href="' . route("users.assign_campaign", $role->id) . '" data-toggle="tooltip" title="Assign Reports">Campaigns</a>';
                }
                if (Auth::user()->can('assign_virtual_queues')) {
                    $actions .= '<a class="btn btn-primary btn-sm action-btn" href="' . route("users.assign_virtual_queue", $role->id) . '" data-toggle="tooltip" title="Assign Virtual Queues">Virtual Queues</a>';
                }
                if (Auth::user()->can('edit_user')) {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("users.edit", $role->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_user')) {
                    $actions .= '<form method="post" action="' . route('users.destroy', $role->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.USER_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this User"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                if(Auth::user()->can('reset_g2fa')){
                    $actions .= '<form method="post" action="' . route('users.reset_key', ['id'=>$role->id]) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                <button type="submit" class="btn btn-primary btn-sm action-btn" onclick="return confirm(\'' . __('messages.USER_Google_Authenticator_ASK') . '\');" data-toggle="tooltip" title="Reset Google Authenticator Secret" '
                                                . ($role->g2fa_secret ? "" : "disabled")
                                                . '><i class="fa fa-undo"></i></button>
                                            </form>';
                }
                $actions .= "</div>";
                return $actions;
            })
            ->rawColumns(['actions', 'roles', 'user_assignment'])
            ->make(TRUE);
    }

    public function getSkills(Request $request)
    {
        $processed = [];
        $response = get_client_campaign($request['client_id'], true);
        $skills = array_pluck($response, 'skills');
        foreach ($skills as $skill) {
            if (count($skill) > 0) {
                foreach ($skill as $s) {
                    $processed[] = $s;
                }
            }
        }
        $html = "<option>Select Skill(s)</option>";
        foreach ($processed as $skill) {
            $html .= "<option value='" . $skill['campaign_id'] . "' " . (isset($request['selected']) && $request['selected'] != "" && in_array($skill["campaign_id"], explode(",", $request['selected'])) ? 'selected="selected"' : '') . ">" . $skill['name'] . "</option>";
        }
        return $html;
    }

    public function getCampaignsOptions(Request $request)
    {
        $skills = Skills::where('client_id', $request['client_id'])->get();
        $selected = json_decode($request->input('selected', []));
        $html = "";
        foreach ($skills as $skill) {
            $html .= "<option " . (in_array($skill->campaign_id, $selected) ? 'selected="selected"' : '') . " value='" . $skill->campaign_id . "'>" . $skill->name . "</option>";
        }
        return $html;
    }

    public function resetGoogleSecretKey(Request $request)
    {
        $user_id = $request->id;
        $user = User::find($user_id);
        DB::beginTransaction();
        try
        {
            $user->g2fa_secret = null;
            $user->save();
            DB::commit();
            log_activity('Client', $user->id, 'g2fa_reset', ['data' => $user]);
            flash(__('messages.USER_Google_Authenticator_SUCCESS'), "success", "success");
            return back();
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.USER_Google_Authenticator_FAIL'), "danger", "error");
            return back();
        }
    }
}
