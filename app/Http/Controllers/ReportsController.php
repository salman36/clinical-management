<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Validator;
use Yajra\DataTables\DataTables;
//use Yajra\Datatables\Datatables;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        /*$this->middleware('acl:manage_users')->except('login_to_quiz');
        $this->middleware('acl:view_users_list')->only('index');
        $this->middleware('acl:add_new_user')->only('create', 'store');
        $this->middleware('acl:edit_user')->only('edit', 'update');
        $this->middleware('acl:delete_user')->only('destroy');*/
    }

    protected function create_validator(array $data, $id = 0)
    {
        return Validator::make($data, [
            'username'   => 'required|unique:users',
            'email'      => 'required|email|max:255|unique:users' . ($id ? ",id,$id" : ''),
            'password'   => 'required|min:6|confirmed',
            'first_name' => 'required',
            'last_name'  => 'required',
            'roles'      => 'required'
        ]);
    }

    protected function update_validator(array $data, $id = 0)
    {
        return Validator::make($data, [
            'email'      => 'required|email|max:255|unique:users' . ($id ? ",id,$id" : ''),
            'first_name' => 'required',
            'last_name'  => 'required',
            'roles'      => 'required'
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		$list  = "callcenter_reports";
		
		$page_title = "Call Center Reports";
        return view('reports.index', compact('page_title','list'));
    }




    public function rb_reports()
    {
		$list  = "callcen_reports";
		
		$page_title = "Call Center Reports";
        return  view('reports.index', compact('page_title','list'));
    }

    public function rb_dashboards()
    {
		$list  = "callcen_dashboards";
		
		$page_title = "Call Center Dashboards";
        return view('reports.index', compact('page_title','list'));
    }

    public function recordings()
    {
        $list = "Call Center Recordings";

        $page_title = "Call Center Recordings";
        
        $user = Auth::user();

        $clients = DB::table('admin_client')->join('ccm_clients', 'ccm_clients.id', '=', 'admin_client.client_id')->where('admin_id', $user->id)->get();

        return view('reports.recordings', compact('page_title','list','clients'));
    }

    public function fetchCompaigns($client)
    {
        $user = Auth::user();
        $campaigns = DB::table('virtual_queues')->join('admin_campaign','admin_campaign.campaign','=','virtual_queues.virtual_queue')->where('virtual_queues.client',$client)->where('admin_campaign.supervisor',$user->id)->distinct('virtual_queues.virtual_queue')->select('virtual_queues.virtual_queue')->get();

        
        return   $campaigns;
    }

    public function fetchQueues($campaigns)
    {
        
        $queues = DB::table('virtual_queues')->where('active',"Y")->where('virtual_queue',$campaigns)->get();;
        // print_r($queues[0]->queue);
        return ($queues);
    }

    public function fetchAgents($queue,$campaign)
    {
        //echo $queue . " - " . $campaign;

        if(strtolower($queue) == 'all' && $campaign != 'none')
        {
            $agents = DB::table('ccm_campaign_members')->join('virtual_queues','ccm_campaign_members.queue_name', '=', 'virtual_queues.queue')->where('virtual_queues.virtual_queue' , $campaign)->select('ccm_campaign_members.extension','ccm_campaign_members.full_name')->distinct('extension')->orderBy('full_name', 'asc')->get();
        }
        else
        {
            $agents = DB::table('ccm_campaign_members')->where('ccm_campaign_members.queue_name' , $queue)->select('ccm_campaign_members.uniqueid','ccm_campaign_members.full_name')->get();
        }

        return ($agents);

    }

    public function fetchDispositions($campaign)
    {

        $get_dispostion_query = DB::table('ccm_campaigns')->where('campaign',$campaign)->get();
        
        $disposition_query = $get_dispostion_query[0]->disposition_query;
        if(!empty($disposition_query))
            $dispositions = DB::select($disposition_query);
        else
            $dispositions = array();



        return ($dispositions);

    }

    public function getRecordingReport()
    {   
        //Taking input from form
        $client = $_REQUEST['clients'];
        $campaign = $_REQUEST['campaign'];
        $queue = $_REQUEST['queue'];
        $agent = $_REQUEST['agent'];
        $type = $_REQUEST['type']; // Taking extra for inbound and manual call type both in one page
        $disposition = $_REQUEST['disposition'];
        $subDisposition = $_REQUEST['sub_disposition'];
        $cli = trim($_REQUEST['cli']);
        $callDuration = intval(trim($_REQUEST['duration']));
        $leadID = trim($_REQUEST['leadid']);
        $startDate = strtotime($_REQUEST['date_start']);
        $endDate = strtotime($_REQUEST['date_end']);


        

        //Initializing to take queue names from campaign. 
        $queues = array();

        //if queue is all then get all queues from virtual_queues
        if ($queue == "all")
        {
            //getting information from virtual queues 
            
            $result = DB::table('virtual_queues')->where('active','Y')->where('client',$client)->where('virtual_queue',$campaign)->select("queue","virtual_queue")->get();

            foreach($result as $key => $value)
            {
                
                // $dbQueues[] = "'" . $value->queue . "'" ;
                $queues[] =  $value->queue;
            }

          
        }
        else //user has given the specific queue
        {
            // $dbQueues[] = "'" .$queue . "'";
            $queues[] = $queue;
        }

        //getting campaign information
        $result = DB::table('ccm_campaigns')->whereIn('campaign', $queues)->get();


        $crmTable = array(); //initializing to take crm table name - it would be look like campaign.leads_in
        $serverIp = array(); //initializing to take sever ip where the recording files are
        $recordingPath = array(); //initializing to take path of call recording files on above server
        $fileFormat = array(); // initializing to take format of file recording file
        $dispositionCol = array(); //take column of dispostion
        $subDispositionCol = array();//take column of sub dispostion

        foreach($result as $key => $campaignInfo)
        {
            $kCampaign = strtolower($campaignInfo->campaign);

            $crmTable[$kCampaign] = $campaignInfo->crm_table;

            //These variables are used to make path of download path
            $serverIp[$kCampaign] = $campaignInfo->server_ip; //sever ip where the recording files are
            $recordingPath[$kCampaign] = $campaignInfo->recording_path; 
            $fileFormat[$kCampaign] = $campaignInfo->recording_file_format;
            $dispositionCol[$kCampaign] = $campaignInfo->disposition_field;
            $subDispositionCol[$kCampaign] = $campaignInfo->subdisposition_field;

        }

        if(strtolower($type) == 'inbound')
        {    $where_clause  = array(); //Collect all where clauses for laravel DB integration
            

            if (strtolower($disposition) != "all" ) // || strtolower($subDisposition) != "all" //This is removed but can be implemented anytime
            {
                //if disposition is given
                if (strtolower($disposition) != "all")
                    $where_clause[] =  array('disposition', '=' , $disposition); 

                //if subdisposition is given
                // if (strtolower($subDisposition) != "all" and $subDispositionCol != '')
                //     $where_clause[] =  array('sub_cat1', '=' , $subDisposition);
                
               
               //if cli is given
                if ($cli != "")
                $where_clause[] =  array('cli', '=' , $cli);

                //if $agent is given
                if(strtolower($agent) != 'all')
                {
                    $where_clause[] = array(function ($query) use ($agent) {
                        $query->where('agent', '=', $agent)
                                ->orWhere('agent', 'like', "%{$agent}%");
                            });           
                }
                else // if agent is selected as all
                {
                    $where_clause[] = array(function ($query) use ($agent) {
                        $query->where('agent', '!=', '')
                                ->orWhereNotNull('agent');
                            });   
                }

                //this will be extended later
                
                $sql = DB::table('agent_call_log')->where($where_clause)->whereBetween('time_id',[$startDate,$endDate])->orderBy('time_id','asc')->get();
            }  
            else
            {
                

                if(strtolower($agent) != 'all')
                {
                    $where_clause[] = array(function ($query) use ($agent) {
                        $query->where('agent', '=', $agent)
                                ->orWhere('agent', 'like', "%{$agent}%");
                            });           
                }

                //if cli is given
                if ($cli != "")
                $where_clause[] =  array('arg4', '=' , $cli);

                if ($callDuration > 0)
                {
                    $where_clause[] = array(function($query1) use ($callDuration) {
                        $query1->where(function($query2) use ($callDuration) {
                            $query2->where('event','Transfer')
                                    ->whereRaw("CAST(arg3 AS UNSIGNED) >= {$callDuration}");
                        })->orWhere(function($query2) use ($callDuration){
                            $query2->whereIn('event',array('COMPLETECALLER', 'COMPLETEAGENT'))
                                    ->whereRaw("CAST(arg2 AS UNSIGNED) >= {$callDuration}");
                        });
                    }); //end query1
                   
                }


                if($leadID > 0)
                {
                   
                    $CallerId_Query = DB::table('queue_log')
                    ->whereBetween('time_id',[$startDate,$endDate])
                    ->whereIn('queue',$queues)
                    ->Where('arg1', 'like', "%{$leadID}%")
                    ->where('event','ENTERQUEUE' )
                    ->orderBy('time_id')->get();
                    foreach($CallerId_Query as $key => $value)
                    {
                        $LeadIds[$value->call_id] = substr($value->arg1, strrpos($value->arg1, "_") + 1);
                        $CallIds[] = $value->call_id;
                    }
                    $where_clause[] = array(function ($query) use ($CallIds) {
                        $query->whereIn('call_id', $CallIds);
                            });
                    
                    //dd($CallerId_Query);
                   
                   

                }
                else
                {
                   
                    $CallerId_Query = DB::table('queue_log')
                    ->whereBetween('time_id',[$startDate,$endDate])
                    ->whereIn('queue',$queues)
                    ->where('event','ENTERQUEUE' )
                    ->orderBy('time_id')->get();

                    $LeadIds = array();
                    $CallIds = array();
                    foreach($CallerId_Query as $key => $value)
                    {
                        $LeadIds[$value->call_id] = substr($value->arg1, strrpos($value->arg1, "_") + 1);
                        $CallIds[] = $value->call_id;
                    }

                }


                
                $sql = DB::table('queue_log')
                ->whereBetween('time_id',[$startDate,$endDate])
                ->whereIn('queue',$queues)
                ->where($where_clause)
                ->whereIn('event',array('COMPLETECALLER', 'COMPLETEAGENT', 'TRANSFER') )
                ->orderBy('time_id')->get();
                
                // 
            }
        } // END inbound call script
        
        
        //Collecting agents
        $agentExtensions = array();
        foreach($sql as $key => $value)
        {
            $agentExtensions[] = substr($value->agent, strrpos($value->agent, "/") + 1);
        }
        
        $agentNameQuery = DB::table('ccm_agents')->whereIn('extension', $agentExtensions)->select('extension','full_name')->get();
        unset($agentExtensions);

        $agentNames = array();
        foreach($agentNameQuery as $key => $value)
        {
            $agentNames[$value->extension] = $value->full_name;
        }

       
        
        return  View('reports.call_recording',compact('sql','agentNames','LeadIds','campaign'))->render();

      
    }

    public function fetchLeadReport()
    {
        $leadID = $_REQUEST['leadid'];
        $queue = $_REQUEST['queue'];
        $campaign = $_REQUEST['campaign'];

        $result = DB::table('ccm_campaigns')->where('campaign', $queue)->get();


        $crmTable = array(); //initializing to take crm table name - it would be look like campaign.leads_in
        $serverIp = array(); //initializing to take sever ip where the recording files are
        $recordingPath = array(); //initializing to take path of call recording files on above server
        $fileFormat = array(); // initializing to take format of file recording file
        $dispositionCol = array(); //take column of dispostion
        $subDispositionCol = array();//take column of sub dispostion
       
        foreach($result as $key => $campaignInfo)
        {
    
            $kCampaign = strtolower($campaignInfo->campaign);
            $CAMPAIGN = $campaignInfo->form_name;
            $TABLE_NAME = $campaignInfo->crm_table;
            
        }

        $where_clause = array();

        if(preg_match('/(metro)/' , $CAMPAIGN ))
        {
            $where_clause[] = array(function($query){
                $query->where('field_report','!=','')
                    ->whereNotNull('field_report');
            });
        }

        if(preg_match( "/(cfm4)/" , $CAMPAIGN ))
        {
            $TABLE_NAME = " cfm_uat.cfm_leads_in ";
        }

        
        $q = DB::table('campaign_fields')->where('campaign_id',$CAMPAIGN)
            ->where('active','Y')
            ->where('type','!=','button')
            ->where($where_clause)
            ->select('id','question','type','options','q_other','q_other_field','q_field','question_name')
            ->orderBy('priority')->get();

        $Fields = array('manual_being_dialed','time_id','modify_time','agent','status','cli');
        $questionType = $question = array();
        foreach($q as $key => $value)
        {
            if($value->q_field != '_' && $value->q_field != '')
            {
                $Fields[] = $value->q_field;
                if($value->q_other == "Y")
                   $Fields[] = $value->q_other_field;
            }

            if($r["type"] != 'label')
            {
                $questionType[$value->q_field] = $value->type;
                $question[$value->q_field] = $value->question;	    
            }
            else
            {
                $questionType[$value->question_name] = $value->type;
                $question[$value->question_name] = $value->question;
            }
                
        }
        
        $q_data = DB::table($TABLE_NAME)->where('lead_id',$leadID)->select($Fields)->get();
       
        
      

       return  View('reports.lead_report_dialoge',compact('q_data' , 'questionType' , 'question'))->render();
       //return    $q_data;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Create New User";
        $breadcrumbs = ["Home","Users", 'Create New User'];
        $roles = Role::get();
        return view('users.create', compact('roles', 'page_title', 'breadcrumbs'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		$page_title = "Reports";
        return view('reports.index', compact('page_title'));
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
    public function edit(User $user)
    {
        $page_title = "Edit User: <span class='sub-heading'>" . $user->first_name . " " . $user->last_name . "</span>";
        if (Auth::user()->super_admin)
        {
            $roles = Role::orderBy('title')->get();
        }
        else
        {
            $roles = Role::where('super_admin', '0')->orderBy('title')->get();
        }

        return view('users.edit', compact('user', 'roles', 'page_title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $validator = $this->update_validator($request->all(), $user->id);
        if ($validator->fails())
        {
            flash(__('messages.USER_UPDATE_FAILED'), "danger", "error");
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {
            $user->email = $request->get('email');
            $user->first_name = $request->get('first_name');
            $user->last_name = $request->get('last_name');
            $user->contact_number = ($request->get('contact_number') != '' ? $request->get('contact_number') : '');
            if ($request->get('password') != '')
            {
                $user->password = bcrypt($request->get('password'));
            }

            $user->save();

            foreach ($user->roles as $role)
            {
                $user->roles()->detach($role->id);
            }

            foreach ($request->get('roles') as $role)
            {
                $user->roles()->attach($role);
            }
            DB::commit();
            log_activity('User', $user->id, 'updated', ['data' => $user->roles]);
            flash(__('messages.USER_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('users.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.USER_UPDATE_FAILED'), "danger", "error");

            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function ajaxUsersData()
    {
        if (Auth::user()->super_admin)
        {
            $users = User::with('roles')->get();
        }
        else
        {
            $users = User::where('super_admin', '0')->whereHas('roles', function ($query)
            {
                $query->where('super_admin', '==', '0');
            })->get();
        }

        return DataTables::of($users)
            ->editColumn('roles', function ($user)
            {
                $roles_data = '';
                foreach ($user->roles as $role)
                {
                    $roles_data .= "<span class='label label-default'>" . $role->title . "</span> ";
                }

                return $roles_data;
            })
            ->addColumn('actions', function ($role)
            {
                $actions = "<div class='btn-toolbar'>";
                if (Auth::user()->can('edit_user'))
                {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("users.edit", $role->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_user'))
                {
                    $actions .= '<form method="post" action="' . route('users.destroy', $role->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.USER_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this User"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= "</div>";
                return $actions;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
