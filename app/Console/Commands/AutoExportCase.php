<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use DB;
class AutoExportCase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:case {type} {ymd?} {end?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    /*
    public function handle()
    {
        #$fp = fopen("compress.zlib://".$tmpFile, "wb");

        #$name = $this->ask('What is your name?');
        #$fp = fopen("compress.zlib:///tmp/".date("Y-m-dTH:i:s",time().".txt.gz", "wb");
        $tmpFile = storage_path() . '/auto-case-' . microtime(true) . '.csv';
        $columns = array('Full Name', 'Username');
        $fp = fopen($tmpFile, "wb");
        if (!$fp) die("Unable to create file.");
        $str = "";
        fputcsv($fp, $columns);
        User::where('id',1)->chunk(5, function ($users) use($fp) {
            foreach ($users as $user) {
                $full_name = $user->first_name." ".$user->last_name;
                $username = $user->username;

                #fwrite($fp, $str);
                fputcsv($fp, array($full_name, $username));
            }
        });
//      fwrite($fp, $str);
        fclose($fp);
    }
*/
    public function handle()
    {
        ini_set("memory_limit", "1024M");
        $cmdType = $this->argument('type');
        $cmdDate = $this->argument('ymd');

        if(!isset($cmdDate))
            $currentDate = date('Y-m-d');
        else
            $currentDate = date('Y-m-d',strtotime($cmdDate));

        $startTime = '';
        $endTime = '';
        $fileNameType = '';
        $exportType = '';
        if($cmdType == 'd'){
            $exportType = 'daily';
            $startTime = strtotime(date('Y-m-d 00:00:00',strtotime('-1 Day',strtotime($currentDate))));
            $endTime = strtotime(date('Y-m-d 23:59:59',$startTime));
            $fileNameType = $exportType.'-'.date('dMY',$startTime);
        }
        elseif($cmdType == 'f'){
            $exportType = 'fortnightly';
            $startTime = strtotime(date('Y-m-16 00:00:00',strtotime('-14 Days',strtotime($currentDate))));
            $endTime = strtotime(date('Y-m-t 23:59:59',$startTime));
            if(date('d', strtotime($currentDate)) > 15){
                $startTime = strtotime(date('Y-m-01 00:00:00',strtotime('-14 Days',strtotime($currentDate))));
                $endTime = strtotime(date('Y-m-15 23:59:59',$startTime));
            }
            $fileNameType = $exportType.'-'.date('dMY',$startTime).'-'.date('dMY',$endTime);
        }
        elseif($cmdType == 'm'){
            $exportType = 'monthly';
            $startTime = strtotime(date('Y-m-01 00:00:00',strtotime('-1 Month',strtotime($currentDate))));
            $endTime = strtotime(date('Y-m-t 23:59:59',$startTime));
            $fileNameType = $exportType.'-'.date('MY',$startTime);
        }
        elseif($cmdType == 'q'){
            $exportType = 'quarterly';
            $startTime = strtotime(date('Y-m-01 00:00:00',strtotime('-3 Months',strtotime($currentDate))));
            $endTime = strtotime(date('Y-m-t 23:59:59',strtotime('+2 Months',$startTime)));
            $fileNameType = $exportType.'-'.date('MY',$startTime).'-'.date('MY',$endTime);
        }
        elseif($cmdType == 'u'){
            $exportType = 'updated';
            $startTime = strtotime('2019-03-01');
            $endTime = strtotime(date('Y-m-t 23:59:59',strtotime('-14 Days',strtotime($currentDate))));
            if(date('d', strtotime($currentDate)) > 15){
                $endTime = strtotime(date('Y-m-15 23:59:59',strtotime('-14 Days',strtotime($currentDate))));
            }

            $fileNameType = $exportType.'-'.date('dMY',$startTime).'-'.date('dMY',$endTime);
        }
	
        $params = array(
            'date_start'=>$startTime,
            'date_end'=>$endTime,
        );

//        $params = array(
//            'date_start'=>date('Y-m-d H:i:s',$startTime),
//            'date_end'=>date('Y-m-d H:i:s',$endTime),
//        );
//        var_dump($params);exit;
        echo "\n".$storeFileName = storage_path() . '/auto_export/15/case/'.$exportType.'/auto-case-'.$fileNameType.'-' . microtime(true) . '.csv';
//        exit;

        $dumpRecord = [
            'time_id' => time(),
            'export_type' => $exportType,
            'file_type'=>'case',
            'file_name'=>basename($storeFileName),
            'file_start_time'=>$params['date_start'],
            'file_end_time'=>$params['date_end'],
            'source_param'=>$cmdDate,
        ];
        $dumpLogId = DB::table('psca_15.auto_dump_file')->insertGetId($dumpRecord);
        $columns = $this->getCaseColumns();
        $fp = fopen($storeFileName, "wb");
        if ($fp)
        {
            @fputcsv($fp, $columns);

            $leads = DB::table(DB::raw('psca_15.leads_in force index(idx_time_id)'))
                ->where('time_id', '>=', $params['date_start'])
                ->where('time_id', '<=', $params['date_end'])
		->whereNotIn('queue', ['hoax-list'])
                ->where('parent_id',0)
                ->whereRaw("case_status is not null and case_status NOT IN ('invalid')")
                ->orderBy('time_id');
            //echo $leads->get()->count();exit;
            $leads->chunk(30000, function ($rows) use($fp,$columns) {
                foreach($rows as $row)
                {
                    $data = [];

                    foreach($columns as $colKey=>$colVal)
                    {
                        $val = $row->$colKey;
                        switch($colKey)
                        {
                            case "time_id":
                                $val = date("d-m-Y H:i:s", $val);
                                break;
                            case "first_dispatch_time":
                                $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                                break;
                            case  "breach":
                                if ($row->response_level_time > 0){

                                    if ($row->first_arrival_time > 0 )
                                    {
                                        $val = (($row->first_arrival_time - $row->first_dispatch_time ) > $row->response_level_time ? 'Yes' : 'No');
                                    }
                                    else
                                    {
                                        $val =  ( time() > ($row->first_dispatch_time + $row->response_level_time)  ? 'Yes' : '-');
                                    }

                                }else{
                                    $val ='-';
                                }
                                break;
                            case "first_arrival_time":
                                $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                                break;
                            case "feedback_time":
                                $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                                break;
                            case "feedback_comment_first":
                                $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,0);
                                break;
                            case "feedback_comment_last":
                                $val = $this->makeFeedbackCommentsFormat($row->feedback_comment,1);
                                break;
                            case "response_time":
                                $responseTime  = ($row->first_arrival_time>0 && $row->first_dispatch_time>0? $row->first_arrival_time-$row->first_dispatch_time:0);
                                $val = ($responseTime>0?gettime($responseTime):"00:00:00");
                                break;
                            case "case_status":
                                $val = ucfirst($val);
                                break;
                            case "caller_name":
                                $val = ucfirst($val);
                                break;
                            case "caller_feedback_modify_at":
                                $val = ($val!=""?date("d-m-Y H:i:s", $val):"-");
                                break;
                            case "call_type":
                                $val = ucfirst($val);
                                break;
                        }

                        $data[] = $val;
                    }

                    fputcsv($fp, $data);
                }
            });
            echo "\nDump Log ID: ".$dumpLogId." Script End:".time();
            DB::table('psca_15.auto_dump_file')
                ->where('id', $dumpLogId)
                ->update(['script_time' => time()]);
            fclose($fp);
        }
        else{
            die("Unable to create file.");
        }

    }
    private function getCaseColumns(){
        $colsNames = [
            'call_type' => 'Call Type',
            'case_number' => 'Case No.',
            'time_id' => 'Reporting Time',
            'case_status' => 'Status',
            'caller_name' => 'Caller Name',
            'police_circle' => 'Police Circle',
            'police_station' => 'Police Station',
            'cli' => 'Caller Number',
            'district' => 'District',
            'level1_case_nature' =>  'Case Nature',
            'level2_case_nature' => 'Level1',
            'level3_case_nature' => 'Level2',
            'dispatch_by' => 'Dispatch Owner',
            'caller_location' => 'Location',
            'reopen_count' => 'Re-Open Count',
            'first_dispatch_time' => 'First Dispatch Time',
            'first_arrival_time' => 'First Arrival Time',
            'feedback_time' => 'Last Feedback Time',
            'response_time' => 'Response Time',
            'response_level' =>'Response Level',
            'breach' =>'Breach',
            'caller_feedback' => 'Caller Feedback',
            'caller_feedback_comments' => 'Caller Feedback Comments',
            'caller_feedback_attempts' => 'Caller Feedback Attempts',
            'caller_feedback_modify_at' => 'Caller Feedback Time',
            'agent' => 'Agent',
            'caller_name' => 'Caller Name',
            'feedback_comment_first' => 'First Arrival Feedback Description',
            'feedback_comment_last'=> 'Last Feedback Description',
            'cro_comments' => 'Case Description'
        ];

        return $colsNames;
    }
    private function buildCaseReportQuery($request)
    {
        //$leads = DB::table('leads_in');
        $leads = DB::table(DB::raw('leads_in ignore index(idx_parent_id)'));
        /*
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
        */
        $leads->where('parent_id', '0');

        if ($request->has('date_start')&& !empty($request->get('date_start')) && $request->has('date_end')&& !empty($request->get('date_end')) )
        {
            $leads->where('time_id', '>=', strtotime($request->get('date_start')));
            $leads->where('time_id', '<=', strtotime($request->get('date_end')));
        }

        if ($request->has('case_number')&& !empty($request->get('case_number')))
        {
            $leads->where('case_number', 'like', $request->get('case_number').'%');
        }

        if ($request->has('case_status')&& is_array($request->get('case_status')) && count($request->get('case_status')) > 0 )
        {
            $leads->whereIn('case_status',  $request->get('case_status'));
        }

        if ($request->has('district_id')&& is_array($request->get('district_id') ) )
        {
            $leads->whereIn('district_id', $request->get('district_id'));
        }

        if ($request->has('level1_case_nature_id')&& !empty($request->get('level1_case_nature_id')))
        {
            $leads->where('level1_case_nature_id',  $request->get('level1_case_nature_id'));
        }

        if ($request->has('cli')&& !empty($request->get('cli')))
        {
            $leads->where('cli', 'like', $request->get('cli').'%');
        }

        if ($request->has('agent')&& !empty($request->get('agent')))
        {
            $leads->where('agent', 'like', $request->get('agent'));
        }

        if ($request->has('caller_location')&& !empty($request->get('caller_location')))
        {
            $leads->where('caller_location', 'like', '%'. $request->get('caller_location').'%');
        }


        $leads->whereRaw("case_status is not null and case_status NOT IN ('invalid')");
        return $leads;
    }

    private function makeFeedbackCommentsFormat($row_data,$index)
    {
        $data = '';
        if(empty($row_data))
        {
            $data = '-';
        }
        else
        {
            $row_data = json_decode($row_data);

            // this makes sure that the row_data contains only JSON
            if (json_last_error() === JSON_ERROR_NONE)
            {
                if ($index == 0) {// for first feedback
                    $i = 0;
                    foreach ($row_data as $single_feedback) {
                        if ($i == 0) {
                            return       $data = isset($single_feedback->feedback) ? $single_feedback->feedback : '-';
                        }
                        $i++;
                    }
                }elseif ($index == 1){ // for last feedback
                    $i = 0;
                    $len = count($row_data);
                    foreach ($row_data as $single_feedback) {
                        if ($i == $len - 1) {
                            return        $data = isset($single_feedback->feedback) ? $single_feedback->feedback : '-';

                        }
                        $i++;
                    }
                }
            }

        }
        return $data;
    }

}
