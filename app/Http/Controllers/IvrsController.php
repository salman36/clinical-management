<?php

namespace App\Http\Controllers;

use App\Models\Ivr;
use App\Models\IvrVariable;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\Facades\DataTables;

class IvrsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('acl:manage_ivrs');
        $this->middleware('acl:view_ivrs_list')->only('index');
        $this->middleware('acl:add_ivr')->only('create', 'store');
        $this->middleware('acl:edit_ivr')->only('edit', 'update');
        $this->middleware('acl:delete_ivr')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $clients = \App\Modules\CallCenter\Models\Client::all();
        $page_title = 'IVR Flows';
        return view('ivr.index', compact('page_title', 'clients'));
    }

    public function syncDialplan(Request $request, $id = 0)
    {
        $serverIp = $request->input('server_ip');
        $ivr = Ivr::findOrFail($id);
        $filename = $ivr->ivr_file_name;
        $ivrFilesPath = realpath(dirname(__FILE__) . "/../../../public/ivr_files");
        $ivrAsteriskPath = env('IVR_BUILDER_FILES_PATH', false);
        if (file_exists($ivrFilesPath . "/$filename"))
        {
            $astFilePath = preg_replace('#/+#', '/', $ivrAsteriskPath . "/" . $filename);
            $output = shell_exec(" cp $ivrFilesPath/$filename $astFilePath > /dev/null 2>&1 ");
            //$output = shell_exec( "/usr/local/sync/fwd_ivr_sync_231 > /var/log/sync/fwd_ivr_sync_231.log" );
            $output = shell_exec("echo 1 >> /var/log/ccm/fwd_ivr_sync_231");
        }
        return "Dialplan has been synced on " . $serverIp . " Please Reload after 1 min.";
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dialplanReload(Request $request, $id = 0)
    {
        $serverIp = $request->input('server_ip');
        if (filter_var($serverIp, FILTER_VALIDATE_IP))
        {
            $socket = fsockopen($serverIp, "5038", $errno, $errstr, 10);
            if (!$socket)
            {
                return "Dialplan could not be reloaded on " . $serverIp;
                echo "$errstr ($errno)\n";
            }
            else
            {
                fputs($socket, "Action: Login\r\n");
                fputs($socket, "UserName: call_monitor\r\n");
                fputs($socket, "Secret: call321\r\n\r\n");

                fputs($socket, "Action: Command\r\n");
                //fputs($socket, "Command: sip reload\r\n\r\n");
                fputs($socket, "Command: dialplan reload\r\n\r\n");
                //fputs($socket, "Command: sip show peers\r\n\r\n");
                fputs($socket, "Action: Logoff\r\n\r\n");
                while (!feof($socket))
                {
                    fgets($socket);
                }
                fclose($socket);
            }
        }
        else
        {
            return "Dialplan could not be reloaded on " . $serverIp;
        }
        return "Dialplan has been reloaded successfully on " . $serverIp;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addContext(Ivr $ivr)
    {
        $page_title = "Add Context";
        $clients = \App\Modules\CallCenter\Models\Client::all();
        return view('ivr.add_context', compact('page_title', 'clients', 'ivr'));
    }

    public function storeContext(Request $request, Ivr $ivr)
    {
        $request->validate([
            'context_name' => 'required'
        ]);

        DB::beginTransaction();
        try
        {

            $record = [];
            $record['ivr_name'] = $request->input('context_name');
            $record['parent_id'] = $ivr->id;
            $record['client_id'] = $ivr->client_id;
            $record['create_time'] = time('U');

            Ivr::create($record);
            DB::commit();
            flash(__('messages.IVR_CONTEXT_CREATION_SUCCESS'), "success", "success");
            return redirect(route('ivrs.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.IVR_CONTEXT_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

    public function create()
    {
        $page_title = "Add New IVR Flow ";
        $clients = \App\Modules\CallCenter\Models\Client::all();
        return view('ivr.create', compact('page_title', 'clients'));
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
            flash(__("messages.IVR_CREATION_FAILED"), "danger", "error");
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try
        {

            $record = [];
            $record['ivr_name'] = $request->input('ivr_name');
            $record['ivr_file_name'] = $record['ivr_name'] . ".conf";
            $record['client_id'] = $request->input('client_id');
            $record['create_time'] = time('U');

            Ivr::create($record);
            DB::commit();
            flash(__('messages.IVR_CREATION_SUCCESS'), "success", "success");
            return redirect(route('ivrs.index'));
        }
        catch (Exception $e)
        {
            DB::rollback();
            flash(__('messages.IVR_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Ivr $ivr)
    {
        $page_title = 'IVR Flow - ' . $ivr->ivr_name;
        $sqlivr_row = json_decode(json_encode($ivr), true);
        $ivr_filename = $sqlivr_row['ivr_file_name'];
        $ivr_clientId = $sqlivr_row['client_id'];

        $sql_ivr_files = "SELECT        file_name, GROUP_CONCAT(`language`) as `language`,
                                    file_with_lang_path,
                                    file_detail, campaign
                        FROM        `ivr_file`
                        WHERE       client_id = '$ivr_clientId'
                        GROUP BY file_with_lang_path, campaign";

        $sql_ivr_files = DB::select($sql_ivr_files);
        $ivr_files_arr = [];


        foreach ($sql_ivr_files as $row_ivr_files)
        {
            $ivr_files_arr[] = json_decode(json_encode($row_ivr_files), true);
        }


        $var_slect_option_file = '';

        foreach ($ivr_files_arr as $row)
        {

            $ext = pathinfo($row['file_with_lang_path'], PATHINFO_EXTENSION);
            $row['file_with_lang_path'] = str_replace(".$ext", "", $row['file_with_lang_path']);

            $opt_label = '[' . $row['campaign'] . '] ' . $row['file_detail'] . ' - ' . $row['file_name'] . ' (' . $row['language'] . ')';
            $var_slect_option_file .= '<option value="' . $row['file_with_lang_path'] . '">' . $opt_label . '</option>';
        }




        $sql = "select      *
                from    ivr_chart
                where   parent_id='" . $ivr->id . "'";
        $rs = DB::select($sql);
        $child_context = [];

        foreach ($rs as $row)
        {
            $row = json_decode(json_encode($row), true);
            $child_context[] = $row['ivr_name'];
        }


        $sql = "select * from ivr_language where active = 1";
        $rs_lang = DB::select($sql);
        $langOpts = "";

        foreach ($rs_lang as $row_lang)
        {
            $row_lang = json_decode(json_encode($row_lang), true);
            $langOpts .= '<option value="' . $row_lang['name'] . '/">' . $row_lang['name'] . '</option>';
        }


        $sql = "select * from vars";
        $sql_res = DB::select($sql);
        $var_slect_option = '';

        foreach ($sql_res as $row)
        {
            $row = json_decode(json_encode($row), true);
            $varname = $row['var_name'];
            $var_slect_option .= '<option value="' . $varname . '">' . $varname . '</option>';
        }


        $sql_context = "select ivr_name from ivr_chart";
        $sql_context_res = DB::select($sql_context);
        $ivrNamesOpts = "";

        foreach ($sql_context_res as $ivr_context_row)
        {
            $ivr_context_row = json_decode(json_encode($ivr_context_row), true);
            $ivrNamesOpts .= '<option value="' . $ivr_context_row['ivr_name'] . '">' . $ivr_context_row['ivr_name'] . '</option>';
        }
        

        $sql_get_ivr = "select * from agi_files order by agi_file_name";
        $sql_get_ivr_res = DB::select($sql_get_ivr);
        $agiFilesOpts = "";

        foreach ($sql_get_ivr_res as $row_agis)
        {
            $row_agis = json_decode(json_encode($row_agis), true);
            $agiFilesOpts .= '<option value="' . $row_agis['id'] . '">' . $row_agis['agi_file_name'] . '</option>';
        }




        return view('ivr.show', compact('ivr', 'page_title', 'sqlivr_row', 'ivr_filename', 'ivr_clientId', 'ivr_files_arr', 'var_slect_option_file', 'child_context', 'langOpts', 'var_slect_option', 'ivrNamesOpts', 'agiFilesOpts'));
    }

    /**
     * 
     * @param type $agiId
     * @return type
     */
    public function getAgiParams($agiId)
    {
        $sql = "select      * "
                . " from    agi_param "
                . " where   agi_id = ? "
                . " order by param_order ";
        $params = DB::select($sql, [$agiId]);
        $retParams = [];

        foreach ($params as $param)
        {
            $retParams[] = json_decode(json_encode($param), true);
        }

        return $retParams;
    }

    public function saveIvr(Request $request)
    {
        //echo "here";exit;
        error_reporting(0);
        $postData = $request->all();
        $ivrFilesPath = realpath(dirname(__FILE__) . "/../../../public/ivr_files");

        $sql_agi_server = "select   * "
                . " from    agi_servers_config";
        $sql_agi_server_res = DB::select($sql_agi_server);

        foreach ($sql_agi_server_res as $agi_server_row)
        {
            $agi_server_row = json_decode(json_encode($agi_server_row), true);

            if ($agi_server_row['server_type'] == 'primary')
            {

                $agi_primary_serv = $agi_server_row['server_ip'];
            }
            else
            {
                $agi_secondary_serv = $agi_server_row['server_ip'];
            }
        }


        $ivr_id = (int) $postData['ivr_id'];
        $sql_file = "select     * "
                . " from    ivr_chart "
                . " where   id = '" . $ivr_id . "' ";
        $sql_file_res = DB::select($sql_file);
        $sql_file_row = array_pop($sql_file_res);
        $sql_file_row = json_decode(json_encode($sql_file_row), true);
        $filname = $sql_file_row['ivr_file_name'];
        $create_time = $sql_file_row['create_time'];
        $ivr_name = $sql_file_row['ivr_name'];
        $client_id = $sql_file_row['client_id'];

        if ((int) $sql_file_row['parent_id'] > 0) // setting temp file name, overwriting db file name
        {
            $filname = "tmp_" . rand(1, 100) . "_" . time() . ".tmp";
        }

        if (file_exists($ivrFilesPath . "/$filname"))
        {
            unlink($ivrFilesPath . "/$filname");
        }

        $time = time();
        $ivr_data = $postData['ivr_chart'];
        $sql = "update  ivr_chart "
                . "set  ivr_chart = ?, " .
                " update_time='$time'
            where id='$ivr_id'";
        DB::update($sql, [$ivr_data]);

        //$myFile = "../public/ivr_files/$filname";
        $myFile = $ivrFilesPath . "/$filname";
        $fh = fopen($myFile, 'w');
        $answerarr = array();

        $nodes = json_decode($ivr_data);
        $entities = $nodes->nodes;
        $connections = $nodes->connections;
        $data = array();
        $index = array();
        $dial_plan_arr = array();
        $agi_arr = array();

        foreach ($connections as $connection)
        {

            $nodechildarr[$connection->pageSourceId][] = $connection->pageTargetId;
            $nodeparentarr[$connection->pageTargetId][] = $connection->pageSourceId;
        }


        $all_method_arr = array();

        foreach ($entities as $entity)
        {

            $id = $entity->blockId;

            $all_method_arr[] = $entity->method;

            if ($entity->method == 'get_start')
            {
                $parent_id = $entity->method === 'get_start' ? "get_start" : $nodeparentarr[$entity->blockId][0];
                $data[$id] = array('id' => $id, 'parent_id' => $parent_id, 'name' => $entity->method);
                $index[$parent_id][] = $id;
            }
            else
            {
                foreach ($nodeparentarr[$entity->blockId] as $parent)
                {
                    $parent_id = $entity->method === 'get_start' ? "get_start" : $parent;
                    $data[$id] = array('id' => $id, 'parent_id' => $parent_id, 'name' => $entity->method);
                    $index[$parent_id][] = $id;
                }
            }

            if ($entity->method == 'get_hangup')
            {
                $hangup_context = $entity->context;
            }

            if ($entity->method == 'get_agi')
            {


                $agi_arr[$entity->blockId]['agi_file'] = $entity->agi_file;
                $agi_arr[$entity->blockId]['total_agi_input'] = $entity->total_agi_input;
                for ($i = 1; $i <= $entity->total_agi_input; $i++)
                {
                    $subindex = "agi_param$i";
                    $agi_arr[$entity->blockId][$subindex] = $entity->$subindex;
                }
            }


            ///  $nodesarr[$nodeselements->blockId]=$nodeselements->divlbl;
            $nodesmethodarr[$entity->blockId] = $entity->method;
            $nodescontext[$entity->blockId] = $entity->context;
            $nodesannounces[$entity->blockId] = $entity->announce_path;
            $nodesannounces_param[$entity->blockId] = $entity->prompt_param;
            $nodes_vararr[$entity->blockId] = $entity->var_name;
            $nodes_condarr[$entity->blockId] = $entity->condtionvalues;
            $nodes_watcharr[$entity->blockId] = $entity->watch_prompt_param;
            $user_input_node_arr[$entity->blockId] = array("prompt_path_user_input" => $entity->prompt_path_user_input,
                "wrong_entry_file" => $entity->wrong_entry_file,
                "min_digits" => $entity->min_digits,
                "max_digits" => $entity->max_digits,
                "expected_digits" => $entity->expected_digits,
                "retries" => $entity->retries,
                "retry_timeout" => $entity->retry_timeout,
                "input_var" => $entity->input_var,
                "nodepath" => $entity->nodepath);
            //$context_path_arr[$entity -> blockId] = $entity -> context_path;
            $context_path_arr[$entity->blockId] = array(
                'context_path' => $entity->context_path,
                'context_exten' => $entity->context_exten,
                'context_priority' => $entity->context_priority
            );

            $local_context_path_arr[$entity->blockId] = $entity->local_context_name;

            $set_header_arr[$entity->blockId] = array("set_header_varname" => $entity->set_header_varname,
                "set_header_varvalue" => $entity->set_header_varvalue
            );
            $set_voicemail_arr[$entity->blockId] = array("voicemail_path" => $entity->voicemail_path,
                "voicemail_field" => $entity->voicemail_field,
                "voicemail_files" => $entity->voicemail_files
            );
            $set_saydigit_arr[$entity->blockId] = array("saydigits_lang" => $entity->saydigits_lang,
                "saydigits_digit" => $entity->saydigits_digit
            );
            $getdata_arr[$entity->blockId] = array("getdata_prompt_path" => $entity->getdata_prompt_path,
                "getdata_wrong_entry_file" => $entity->getdata_wrong_entry_file,
                "getdata_min_digits" => $entity->getdata_min_digits,
                "getdata_max_digits" => $entity->getdata_max_digits,
                "getdata_expected_digits" => $entity->getdata_expected_digits,
                "getdata_retries" => $entity->getdata_retries,
                "getdata_retry_timeout" => $entity->getdata_retry_timeout,
                "getdata_input_var" => $entity->getdata_input_var
            );

            $set_lang_arr[$entity->blockId] = array("set_lang" => $entity->set_lang);

            $getdial[$entity->blockId] = array('dial_dial_string' => $entity->dial_dial_string);
        }


        $nodes_freq = array();
        $itr = 0;

        $uniqe_nodes = array();

        //$this -> display_child_nodes('get_start', 0);
        $this->display_child_nodes('get_start', 0, $data, $index, $dial_plan_arr, $uniqe_nodes);


        for ($i = 0; $i < count($dial_plan_arr); $i++)
        {
            $curdiv = $dial_plan_arr[$i];

            if (array_key_exists($curdiv, $nodes_freq))
            {
                $nodes_freq[$curdiv] = $nodes_freq[$curdiv] + 1;
                //echo "The 'first' element is in the array";
            }
            else
            {
                $nodes_freq[$curdiv] = 1;
            }
        }


        $is_hangup_agi = '';
        $curnodes_freq = array();

        for ($i = 0; $i < count($dial_plan_arr); $i++)
        {
            // global $nodesmethodarr, $fh, $nodescontext, $agi_primary_serv, $agi_secondary_serv;
            $curdiv = $dial_plan_arr[$i];

            if ($nodesmethodarr[$curdiv] == 'get_hangup_agi')
            {
                $is_hangup_agi = 'yes';
                continue;
            }

            if ($nodesmethodarr[$curdiv] == 'get_hangup')
            {
                $brannode = $nodesmethodarr[$dial_plan_arr[$i - 1]];
                if ($brannode == 'user_input' || $brannode == 'get_ifelse')
                {
                    continue;
                }

                if ($i + 1 == count($dial_plan_arr) && $nodes_freq[$curdiv] > 1 && in_array($curdiv, $curnodes_freq))
                {
                    continue;
                }
            }



            if ($nodes_freq[$curdiv] > 1 && in_array($curdiv, $curnodes_freq) && $nodesmethodarr[$curdiv] != 'get_hangup')
            {

                $write_go_to = 1;
                $parent_nodes = ($nodeparentarr[$curdiv]);

                foreach ($parent_nodes as $parent_node_div)
                {
                    if ($nodesmethodarr[$parent_node_div] == 'user_input' || $nodesmethodarr[$parent_node_div] == 'get_ifelse')
                    {
                        $brannode = $nodesmethodarr[$dial_plan_arr[$i - 1]];
                        if ($brannode == 'user_input' || $brannode == 'get_ifelse')
                        {
                            $write_go_to = 0;
                        }
                    }
                }

                if ($write_go_to)
                {
                    $curdiv_context = $nodescontext[$curdiv];
                    fwrite($fh, "exten => s,n,Goto($curdiv_context)\n");
                }
            }
            elseif ($nodes_freq[$curdiv] > 1 && !in_array($curdiv, $curnodes_freq))
            {
                if ($nodesmethodarr[$curdiv] == 'get_hangup_agi')
                {
                    $is_hangup_agi = 'yes';
                }
                if ($nodesmethodarr[$curdiv] != 'get_hangup_agi')
                {
                    $this->take_action($dial_plan_arr[$i], $dial_plan_arr[$i + 1], $ivr_name, $nodesannounces, $nodesmethodarr, $nodescontext, $nodes_vararr, $nodes_condarr, $fh, $user_input_node_arr, $hangup_context, $context_path_arr, $set_header_arr, $nodesannounces_param, $nodes_watcharr, $set_voicemail_arr, $set_saydigit_arr, $getdata_arr, $set_lang_arr, $local_context_path_arr, $getdial, $agi_arr);
                }
                $curnodes_freq[] = $dial_plan_arr[$i];
            }
            else
            {
                $this->take_action($dial_plan_arr[$i], $dial_plan_arr[$i + 1], $ivr_name, $nodesannounces, $nodesmethodarr, $nodescontext, $nodes_vararr, $nodes_condarr, $fh, $user_input_node_arr, $hangup_context, $context_path_arr, $set_header_arr, $nodesannounces_param, $nodes_watcharr, $set_voicemail_arr, $set_saydigit_arr, $getdata_arr, $set_lang_arr, $local_context_path_arr, $getdial, $agi_arr);
                $curnodes_freq[] = $dial_plan_arr[$i];
            }
        }


        fwrite($fh, "\n");
        fwrite($fh, "exten => s,n($hangup_context),Hangup\n");

        //global $fh, $agi_primary_serv, $agi_secondary_serv, $all_method_arr;
        if ($is_hangup_agi == 'yes')
        {
            # if get local context is used then delete db variable on hangup
            if (in_array('get_local_context', $all_method_arr))
            {
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,1,DBdeltree(${family})');
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,n,AGI(leads_log_new.php,update_hangup,${CDR(duration)},${DIALEDTIME},${IVRLOC},${CALLBAK_NO},${Table},${LeadID})');
            }
            else
            {
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,1,AGI(leads_log_new.php,update_hangup,${CDR(duration)},${DIALEDTIME},${IVRLOC},${CALLBAK_NO},${Table},${LeadID})');
            }



            fwrite($fh, "\n");
            fwrite($fh, "exten => h,n,Set(__AGI_CONNECTION_RESPONSE=0)\n");
            fwrite($fh, 'exten => h,n,AGI(agi://${PRIMARY_IP}/hangup.agi)');
            fwrite($fh, "\n");
            fwrite($fh, 'exten => h,n,GotoIF($[ "${AGI_CONNECTION_RESPONSE}"="1" ]?continue)');
            fwrite($fh, "\n");
            fwrite($fh, "exten => h,n,Set(__AGI_CONNECTION_RESPONSE=1)\n");
            fwrite($fh, 'exten => h,n,AGI(agi://${SECONDARY_IP}/hangup.agi)');
            fwrite($fh, "\n");
            fwrite($fh, 'exten => h,n(continue),AGI(billing_cdr.php,${CALLERID(num)},${SKILL},${UNIQUEID},${hangupparty},INBOUND)');
            fwrite($fh, "\n");
            fwrite($fh, "exten => h,n,Hangup\n");
        }


        // this should be added in the end of file.
        if ((int) $sql_file_row['parent_id'] == 0)
        {
            $this->add_child_context($ivr_id, $fh);
        }


        //$file_content = file_get_contents("ivr_files/$filname");
        $file_content = file_get_contents($ivrFilesPath . "/$filname");
        $sql = "update ivr_chart "
                . "set file_content=?"
                . " where id='$ivr_id'";
        DB::update($sql, [$file_content]);

        $sql_log = "insert into ivr_chart_log
                        set
                        id=" . (int) $sql_file_row['id'] . ",
                        ivr_chart=?,
                        ivr_file_name=?,
                        create_time = ?,
                        ivr_name=?,
                        file_content=?,
                        client_id=?,
                        parent_id=?,
                           update_time=?";
        DB::insert($sql_log, [$ivr_data, $filname,
            $create_time, $ivr_name,
            $file_content, $client_id,
            intval($sql_file_row['parent_id']), $time]);


        if ((int) $sql_file_row['parent_id'] > 0)
        {
            //unlink("ivr_files/$filname");
            unlink($ivrFilesPath . "/$filname");
        }

        return "IVR Flow has been saved successfully.";
    }

    /*     * ******************************************************************************** */

    private function take_action($curnode, $nexnode, &$ivr_name, &$nodesannounces, &$nodesmethodarr, &$nodescontext, &$nodes_vararr, &$nodes_condarr, &$fh, &$user_input_node_arr, &$hangup_context, &$context_path_arr, &$set_header_arr, &$nodesannounces_param, &$nodes_watcharr, &$set_voicemail_arr, &$set_saydigit_arr, &$getdata_arr, &$set_lang_arr, &$local_context_path_arr, &$getdial, &$agi_arr)
    {
        //global $ivr_name, $nodesannounces, $nodesmethodarr, $nodescontext, $nodes_vararr, $nodes_condarr, $fh, $user_input_node_arr, $hangup_context, $context_path_arr, $set_header_arr, $nodesannounces_param, $nodes_watcharr, $set_voicemail_arr, $set_saydigit_arr, $getdata_arr;
        //global $set_lang_arr, $local_context_path_arr, $getdial;

        $current_method = $nodesmethodarr[$curnode];
        $srccontext = $nodescontext[$curnode];
        $trgtcontext = $nodescontext[$nexnode];

        switch (trim($current_method))
        {

            case 'get_start':
                fwrite($fh, "[$ivr_name]\n");
                fwrite($fh, "exten => s,1,NoOp\n");
                fwrite($fh, "exten => s,n({$srccontext}),NoOp\n");
                break;

            case 'get_dial':
                $dial_dial_string = $getdial[$curnode]['dial_dial_string'];
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),Dial(SIP/" . $dial_dial_string . ")" . "\n");
                break;

            case 'get_wait':
                $wait_in_sec = $nodes_vararr[$curnode];
                fwrite($fh, "exten => s,n({$srccontext}),Wait($wait_in_sec)\n");
                break;


            case 'get_watch':
                fwrite($fh, "\n");
                $watch_param = $nodes_watcharr[$curnode];
                fwrite($fh, "exten => s,n({$srccontext}),NoOp($watch_param)\n");
                break;
            case 'get_answer':
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n,Answer()\n");

                break;
            case 'get_hangup':
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n,Goto({$hangup_context})\n");
                break;
            case 'get_announce':
                $announcepath = $nodesannounces[$curnode];
                $anounce_param = $nodesannounces_param[$curnode];

                if ($anounce_param != '')
                {
                    $anounce_param_var = ",$anounce_param";
                }
                else
                {
                    $anounce_param_var = '';
                }
                fwrite($fh, "\n");
                fwrite($fh, 'exten => s,n(' . $srccontext . '),PlayBack("' . $announcepath . $anounce_param_var . '")' . "\n");
                break;

            case 'set_var':
                $varnamevalue = $nodes_vararr[$curnode];
                $varnamevaluearr = explode(',', $varnamevalue);
                $variable_name = $varnamevaluearr[0];
                $variable_value = $varnamevaluearr[1];
                fwrite($fh, "\n");

                $total_var = (count($varnamevaluearr) - 1);
                //alert(total_var);

                for ($i = 0; $i < $total_var; $i = $i + 2)
                {
                    //curdiv=i+1;   
                    $variable_value = $varnamevaluearr[$i + 1];
                    $variable_namearr = explode('-', $varnamevaluearr[$i]);
                    $variable_name = $variable_namearr[0];
                    //alert(curdiv);
                    //$("#varname"+curdiv[1]).val(curdiv[0]);
                    if ($i == 0)
                    {
                        $var_goto = "s,n($srccontext)";
                    }
                    else
                    {

                        $var_goto = "s,n";
                    }

                    if (substr($variable_name, 0, 3) == 'DB(')
                    {
                        fwrite($fh, "exten => " . $var_goto . ",Set($variable_name=$variable_value)\n");
                    }
                    else
                    {
                        fwrite($fh, "exten => " . $var_goto . ",Set(__$variable_name=$variable_value)\n");
                    }
                }

                break;
            case 'get_ifelse':
                // condtionvalues
                $j = 0;
                $nodes_condarr[$curnode];
                fwrite($fh, "\n");
                $currconditions = explode(',', $nodes_condarr[$curnode]);

                foreach ($currconditions as $currcondition)
                {
                    if (substr($currcondition, 0, 5) == 'else&')
                    {
                        $else_con = $currcondition;
                        continue;
                    }

                    $currconditionarr = explode('&', $currcondition);
                    $curcontext = $currconditionarr[1];
                    // $currvararr=explode('=',$currconditionarr[0]);

                    $ifelse_operator_arr = array('>=', '<=', '!=', '=', '>', '<'); // here order of array matters, >= and = both get match but we need to match first >=
                    $operator = '';
                    preg_match('/(' . implode('|', $ifelse_operator_arr) . ')/', $currconditionarr[0], $matches);
                    if (count($matches) > 0)
                    {
                        $operator = $matches[0];
                    }

                    if ($operator != '')
                    {
                        $currvararr = explode($operator, $currconditionarr[0]);
                        //print_r($currvararr);
                    }


                    if (count($currvararr) > 1)
                    {
                        if ($j == 0)
                        {
                            $var_goto = "s,n($srccontext)";
                        }
                        else
                        {

                            $var_goto = "s,n";
                        }
                        $curvar = $currvararr[0];
                        $curvarval = $currvararr[1];
                        $curifconditon = 'exten => ' . $var_goto . ',Gotoif($["${' . $curvar . '}"' . $operator . '"' . $curvarval . '"]?' . "$curcontext)";
                        fwrite($fh, "$curifconditon\n");
                        $j++;
                    }
                }
                if ($else_con != '')
                {
                    $currconditionarr = explode('&', $else_con);
                    $curcontext = $currconditionarr[1];
                    fwrite($fh, "exten => s,n,Goto({$curcontext})\n");
                }

                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n,Goto({$hangup_context})\n");

                break;
            case 'user_input':
                $prompt_path_user_input = $user_input_node_arr[$curnode]["prompt_path_user_input"];
                $wrong_entry_file = $user_input_node_arr[$curnode]["wrong_entry_file"];
                $min_digits = $user_input_node_arr[$curnode]["min_digits"];
                $max_digits = $user_input_node_arr[$curnode]["max_digits"];
                $expected_digits = $user_input_node_arr[$curnode]["expected_digits"];
                $retries = $user_input_node_arr[$curnode]["retries"];
                $retry_timeout = $user_input_node_arr[$curnode]["retry_timeout"];
                $input_var = $user_input_node_arr[$curnode]["input_var"];
                $nodepath = $user_input_node_arr[$curnode]["nodepath"];
                $newnodepath = explode(',', $nodepath);
                $loop = 'loop' . $srccontext;
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),Set(iCounter=0)\n");
                fwrite($fh, "exten => s,n,Set(tCounter=0)\n");
                fwrite($fh, "exten => s,n,Set($input_var=-1)\n");
                fwrite($fh, "exten => s,n(loopback$srccontext),Read($input_var,$prompt_path_user_input,$max_digits,,,$retry_timeout)\n");
                fwrite($fh, 'exten => s,n,GotoIf($["${LEN("${' . $input_var . '}")}"<"' . $min_digits . '"]?' . $loop . ')' . "\n");

                foreach ($newnodepath as $nodepaths)
                {

                    $nodepathsarr = explode('&', $nodepaths);
                    $tag = $nodepathsarr[1];
                    $tag_val = $nodepathsarr[0];
                    if ($tag != '' && $tag_val != '')
                    {
                        if ($tag_val != 'i')
                        {
                            fwrite($fh, 'exten => s,n,GotoIf($["${' . $input_var . '}"="' . $tag_val . '"]?' . $tag . ')');
                            fwrite($fh, "\n");
                        }
                        else
                        {
                            $itag = $tag;
                            $itagval = $tag_val;
                        }
                    }
                }
                fwrite($fh, "exten => s,n,Goto(loop$srccontext)\n");
                fwrite($fh, "exten => s,n(loop$srccontext),NoOP(Invalid extension Dialed--too bad--Increment security variable)\n");
                fwrite($fh, 'exten => s,n,SET(iCounter=$[${iCounter} + 1])' . "\n");
                if ($wrong_entry_file != '')
                    fwrite($fh, 'exten => s,n,Playback("' . $wrong_entry_file . '")' . "\n");
                if ($itagval != 'i')
                {
                    fwrite($fh, 'exten => s,n,Gotoif($["${iCounter}" >= "' . $retries . '"]?' . $hangup_context . ')' . "\n");
                }
                else
                {
                    fwrite($fh, 'exten => s,n,Gotoif($["${iCounter}" >= "' . $retries . '"]?' . $itag . ')' . "\n");
                }
                fwrite($fh, "exten => s,n,Goto(s,loopback$srccontext)\n");
                break;
            case 'set_queue':
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext)," . 'AGI(leads_log_new.php,insert,${CONTEXT},${SKILL})');
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n,Macro(SKILLROUTE,s,1)\n");
                break;
            case 'get_context':
                //$context_path = $context_path_arr[$curnode];
                $context_path = $context_path_arr[$curnode]['context_path'];
                $context_exten = trim($context_path_arr[$curnode]['context_exten']);
                $context_priority = trim($context_path_arr[$curnode]['context_priority']);

                fwrite($fh, "\n");

                if ($context_exten != '')
                {
                    fwrite($fh, "exten => s,n($srccontext),Goto($context_path,$context_exten,$context_priority)\n");
                }
                else
                {
                    fwrite($fh, "exten => s,n($srccontext),Goto($context_path,s,1)\n");
                }

                //fwrite($fh, "exten => s,n($srccontext),Goto($context_path,s,1)\n");
                break;

            case 'get_local_context':
                $local_context_name = $local_context_path_arr[$curnode];
                fwrite($fh, "\n");
                //fwrite($fh, "exten => s,n($srccontext),Dial($local_context_name)\n");
                fwrite($fh, 'exten => s,n,Set(__family=${UNIQUEID})' . "\n");
                fwrite($fh, 'exten => s,n,Dial(Local/s@' . $local_context_name . ',9999,dm(${MOH})g)' . "\n");

                break;

            case 'set_header':
                $set_header_varname = $set_header_arr[$curnode]['set_header_varname'];
                $set_header_varvalue = $set_header_arr[$curnode]['set_header_varvalue'];
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),SIPAddHeader(X-$set_header_varname: $set_header_varvalue)\n");
                break;
            case 'get_hangup_agi':
                //global $agi_primary_serv, $agi_secondary_serv;
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,1,AGI(leads_log_new.php,update_hangup,${CDR(duration)},${DIALEDTIME},${IVRLOC},${CALLBAK_NO},${Table},${LeadID})');
                fwrite($fh, "\n");
                fwrite($fh, "exten => h,n,Set(__AGI_CONNECTION_RESPONSE=0)\n");
                fwrite($fh, 'exten => h,n,AGI(agi://${PRIMARY_IP}/hangup.agi)');
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,n,GotoIF($[ "${AGI_CONNECTION_RESPONSE}"="1" ]?continue)');
                fwrite($fh, "\n");
                fwrite($fh, "exten => h,n,Set(__AGI_CONNECTION_RESPONSE=1)\n");
                fwrite($fh, 'exten => h,n,AGI(agi://${SECONDARY_IP}/hangup.agi)');
                fwrite($fh, "\n");
                fwrite($fh, 'exten => h,n(continue),AGI(billing_cdr.php,${CALLERID(num)},${SKILL},${UNIQUEID},${hangupparty},INBOUND)');
                fwrite($fh, "\n");
                fwrite($fh, "exten => h,n,Hangup\n");
                break;
            case 'get_agi':
                //global $agi_arr;
                //print_r($agi_arr);
                $id = $agi_arr[$curnode]['agi_file'];
                $total_param = $agi_arr[$curnode]['total_agi_input'];
                $sql = "select * from agi_files where id='$id' ";
                $sql_res = DB::select($sql);
                $agi_row = array_pop($sql_res);
                $agi_row = json_decode(json_encode($agi_row), true);
                $agi_file_name = $agi_row['agi_file_name'];
                $params_str = '';
                for ($cur_total_var = 1; $cur_total_var <= $total_param; $cur_total_var++)
                {
                    $curvr = 'agi_param' . $cur_total_var;
                    $params_str .= $agi_arr[$curnode][$curvr] . ',';
                }
                $params = substr($params_str, 0, -1);

                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),AGI($agi_file_name," . $params . ")\n");
                break;
            case 'get_voicemail':
                $voicemail_path = $set_voicemail_arr[$curnode]['voicemail_path'];
                $voicemail_field = $set_voicemail_arr[$curnode]['voicemail_field'];
                $voicemail_files = $set_voicemail_arr[$curnode]['voicemail_files'];
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),AGI(voicemail.php," . '${' . $voicemail_path . '},' . '${' . $voicemail_field . '}' . '${' . $voicemail_files . '}' . ")\n");
                break;
            case 'get_saydigit':
                $saydigits_lang = $set_saydigit_arr[$curnode]['saydigits_lang'];
                $saydigits_digit = $set_saydigit_arr[$curnode]['saydigits_digit'];
                if ($saydigits_digit == '')
                {
                    $saydigit_val = "''";
                }
                else
                {
                    $saydigit_val = '${' . $saydigits_digit . '}';
                }


                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),Set(CHANNEL(language)=" . '${' . $saydigits_lang . '}' . ")\n");
                fwrite($fh, "exten => s,n($srccontext),SayDigits(" . $saydigit_val . ")\n");

                break;
            case 'get_getdata':
                $getdata_prompt_path = $getdata_arr[$curnode]["getdata_prompt_path"];
                $getdata_wrong_entry_file = $getdata_arr[$curnode]["getdata_wrong_entry_file"];
                $min_digits = $getdata_arr[$curnode]["getdata_min_digits"];
                $max_digits = $getdata_arr[$curnode]["getdata_max_digits"];
                $expected_digits = $getdata_arr[$curnode]["getdata_expected_digits"];
                $retries = $getdata_arr[$curnode]["getdata_retries"];
                $retry_timeout = $getdata_arr[$curnode]["getdata_retry_timeout"];
                $input_var = $getdata_arr[$curnode]["getdata_input_var"];
                $nodepath = $getdata_arr[$curnode]["nodepath"];
                $newnodepath = explode(',', $nodepath);
                $loop = 'loop' . $srccontext;
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),Set(iCounter=0)\n");
                fwrite($fh, "exten => s,n,Set(tCounter=0)\n");
                fwrite($fh, "exten => s,n,Set($input_var=-1)\n");
                fwrite($fh, "exten => s,n(loopback$srccontext),Read($input_var,$getdata_prompt_path,$max_digits,,,$retry_timeout)\n");
                fwrite($fh, 'exten => s,n,GotoIf($["${LEN("${' . $input_var . '}")}"<"' . $min_digits . '"]?' . $loop . ')' . "\n");
                fwrite($fh, 'exten => s,n,Goto(' . $trgtcontext . ')');
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n,Goto(loop$srccontext)\n");
                fwrite($fh, "exten => s,n(loop$srccontext),NoOP(Invalid extension Dialed--too bad--Increment security variable)\n");
                fwrite($fh, 'exten => s,n,SET(iCounter=$[${iCounter} + 1])' . "\n");
                if ($getdata_wrong_entry_file != '')
                    fwrite($fh, 'exten => s,n,Playback("' . $getdata_wrong_entry_file . '")' . "\n");
                if ($itagval != 'i')
                {
                    fwrite($fh, 'exten => s,n,Gotoif($["${iCounter}" >= "' . $retries . '"]?' . $hangup_context . ')' . "\n");
                }
                else
                {
                    fwrite($fh, 'exten => s,n,Gotoif($["${iCounter}" >= "' . $retries . '"]?' . $itag . ')' . "\n");
                }
                fwrite($fh, "exten => s,n,Goto(s,loopback$srccontext)\n");
                break;

            case 'set_lang':
                $variable_value = $set_lang_arr[$curnode]['set_lang'];
                fwrite($fh, "\n");
                fwrite($fh, "exten => s,n($srccontext),Set(__MyLangSelection=$variable_value)\n");
                break;

            default:
            //$this->logger->debug('unsupprted');
        }
        return '';
    }

    private function add_child_context($id, &$fh)
    {
        //global $fh, $DBMysql;
        $sql = "select * from ivr_chart where parent_id='$id' ";
        $rs = DB::select($sql);

        if (count($rs) > 0)
        {
            foreach ($rs as $row)
            {
                $row = json_decode(json_encode($row), true);
                fwrite($fh, "\n");
                fwrite($fh, "\n");
                fwrite($fh, $row['file_content'] . "\n");
            }
        }
    }

    private function display_child_nodes($parent_id, $level, $data, $index, &$dial_plan_arr, &$uniqe_nodes)
    {
        //global $data, $index, $dial_plan_arr, $uniqe_nodes;
        $parent_id = $parent_id === 'get_start' ? "get_start" : $parent_id;

        if (isset($index[$parent_id]))
        {

            $uniqe_nodes['nod_id_' . $parent_id] = (isset($uniqe_nodes['nod_id_' . $parent_id])) ? $uniqe_nodes['nod_id_' . $parent_id] + 1 : 1;
            foreach ($index[$parent_id] as $id)
            {

                if ($uniqe_nodes['nod_id_' . $parent_id] > 1)
                {
                    continue;
                }

                $curarr[] = $id;

                // $data[$id]["id"];
                //echo "\n";
                $dial_plan_arr[] = $data[$id]["id"];
                $this->display_child_nodes($id, $level + 1, $data, $index, $dial_plan_arr, $uniqe_nodes);
            }
        }
    }

    /*     * ******************************************************************************************************* */


    public function play_file(Request $request)
    {

        if($request['path'] != '') {
            #$filePath = 'D:\test.wav';
            $filePath = $request['path'];
        } else {
            return $filePath = '';
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($filePath));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));

        $fileContent = file_get_contents($filePath);
        return  $fileContent;
    }


    public function view(Ivr $ivr)
    {
        $page_title = 'IVR Flow - ' . $ivr->ivr_name;
        $sqlivr_row = json_decode(json_encode($ivr), true);
        $ivr_filename = $sqlivr_row['ivr_file_name'];
        $ivr_clientId = $sqlivr_row['client_id'];

        $sql_ivr_files = "SELECT        file_name, GROUP_CONCAT(`language`) as `language`,
                                    file_with_lang_path,
                                    file_detail, campaign
                        FROM        `ivr_file`
                        WHERE       client_id = '$ivr_clientId'
                        GROUP BY file_with_lang_path, campaign";

        $sql_ivr_files = DB::select($sql_ivr_files);
        $ivr_files_arr = [];


        foreach ($sql_ivr_files as $row_ivr_files)
        {
            $ivr_files_arr[] = json_decode(json_encode($row_ivr_files), true);
        }

        ## -------------- Use to assign javascript variable, don't change -----------------
        $ivr_language_files = [];
        foreach ($ivr_files_arr as $row)
        {
            $file_with_lang_path = explode(".", $row["file_with_lang_path"]); // removing extension
            $ivr_language_files[] =  array("lang_file"=> $file_with_lang_path[0], "lang" =>explode(",",$row['language']));
        }
        $ivr_language_files = json_encode($ivr_language_files);
        ## -------------- Use to assign javascript variable, don't change -----------------

        return view('ivr.view', compact('ivr', 'page_title', 'sqlivr_row', 'ivr_filename', 'ivr_clientId', 'ivr_files_arr', 'ivr_language_files'));
    }

    public function loadIvr($id)
    {
        $sql = "select * from ivr_chart where id=? ";
        $ivr = DB::select($sql, [$id]);
        $ivr = array_pop($ivr);

        return $ivr->ivr_chart;

        //return json_decode(json_encode($ivr), true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Ivr $ivr)
    {
        $page_title = 'Edit IVR';
        return view('ivrs.edit', compact('ivr', 'page_title'));
    }

    protected function validator(array $data, $id = 0)
    {
        $rules = [
            'ivr_name' => 'required|unique:ivr_chart,ivr_name',
            'client_id' => 'required',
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
    public function update(Request $request, Ivr $ivr)
    {
        // IVR flow is not updated, currently it is done using
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroyContext(Ivr $ivr)
    {
        if ($ivr->delete())
        {
            flash(__('messages.IVR_DELETED_SUCCESS'), "success", "success");
        }
        else
        {
            flash(__('messages.IVR_DELETED_FAILED'), "danger", "error");
        }
        return redirect(route('ivrs.view_context', $ivr->parent_id));
    }

    public function destroy(Ivr $ivr)
    {
        if ($ivr->ivr_file_name <> '')
        {
            $file_path = "../storage/ivr_files/" . $ivr->ivr_file_name;
            if (file_exists($file_path))
            {
                unlink($file_path);
            }
        }

        if ($ivr->delete())
        {
            flash(__('messages.IVR_DELETED_SUCCESS'), "success", "success");
        }
        else
        {
            flash(__('messages.IVR_DELETED_FAILED'), "danger", "error");
        }

        log_activity('IVR', $ivr->id, 'deleted', ['data' => $ivr]);

        return redirect(route('ivrs.index'));
    }

    public function viewContext(Ivr $ivr)
    {
        $contexts = $ivr->children;
        $page_title = 'Local Context';
        return view('ivr.view_context', compact('ivr', 'page_title', 'contexts'));
    }

    public function ajaxList(Request $request)
    {
        $ivrs = Ivr::where('parent_id', 0)->with('client');
//        if ($request->get('client_id') <> '') {
//            $ivrs->where('client_id',$request->get('client_id'));
//        }
//        if ($request->get('ivr_name') <> '') {
//            $ivrs->where('ivr_name', 'like', $request->get('ivr_name'));
//        }

        return DataTables::of($ivrs)
                        ->addColumn('actions', function ($ivr)
                        {

                            //
                            $actions = "<div class='btn-toolbar'>";

                            if (Auth::user()->can('view_ivr')) {
                                $actions .= '<a class="btn btn-info btn-sm action-btn"  href="' . route("ivrs.view", $ivr->id) . '" data-toggle="tooltip" title="View IVR"><i class="fa fa-eye"></i></a>';
                            }

                            $actions .= '<a class="btn btn-info btn-sm action-btn"  href="' . route("ivrs.show", $ivr->id) . '" data-toggle="tooltip" title="Show IVR"><i class="fa fa-cog"></i></a>';


                            if ($ivr->parent_id == 0)
                            {
                                $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("ivrs.add_context", $ivr->id) . '" data-toggle="tooltip" title="Add Context"><i class="fa fa-plus"></i></a>';
                            }

                            if ($ivr->children && count($ivr->children) > 0)
                            {
                                $actions .= '<a class="btn btn-info btn-sm action-btn" data-fancybox="context" data-type="iframe" href="' . route("ivrs.view_context", $ivr->id) . '" data-toggle="tooltip" title="View Context"><i class="fa fa-sitemap"></i></a>';
                            }

//                if (Auth::user()->can('edit_ivrvariable')) {
//                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("ivrvariables.edit", $ivr->id) . '" data-toggle="tooltip" title="Edit IVR"><i class="fa fa-edit"></i></a>';
//                }
                            if (Auth::user()->can('delete_ivr'))
                            {
                                $actions .= '<form method="post" action="' . route('ivrs.destroy', $ivr->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.IVR_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this ' . (($ivr->parent_id == 0) ? "IVR Flow" : "Context") . ' "><i class="fa fa-trash"></i></button>
                                            </form>';
                            }
                            $actions .= '</div>';

                            return $actions;
                        })
                        ->editColumn('create_time', function ($ivr)
                        {
                            return date('Y-m-d H:i:s', $ivr->create_time);
                        })
                        ->editColumn('update_time', function ($ivr)
                        {
                            $modified_at = '-';
                            if ($ivr->update_time > 0)
                            {
                                $modified_at = date('Y-m-d H:i:s', $ivr->update_time);
                            }
                            return $modified_at;
                        })
                        ->rawColumns(['actions'])
                        ->make(TRUE);
    }

}
