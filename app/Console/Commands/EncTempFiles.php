<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RecordingTempFiles;

class EncTempFiles extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enc:clear';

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
    public function handle()
    {
        //echo public_path();exit;
        $yesterday = date("Y-m-d 00:00:00");
        $files = RecordingTempFiles::where("created_at", "<=", $yesterday)
                ->get();
        $datesArr = [];
        $delIds = [];
        
        foreach($files as $file)
        {
            echo $file->mpd_file_path . "\n";
            
            if(file_exists($file->mpd_file_path))
            {
                unlink($file->mpd_file_path);
                $crDt = date("Y-m-d", strtotime($file->created_at));
                $datesArr[$crDt] = "";
                $delIds[] = $file->id;
            }
        }
        
        $datesArr = array_keys($datesArr);
        
        foreach($datesArr as $date)
        {
            //echo "rm -rf " . storage_path() . "/recordings/" . $date . "\n";
            //echo "rm -rf " . public_path() . "/recording_stream/" . $date . "\n";
            shell_exec("rm -rf " . storage_path() . "/recordings/" . $date);
            shell_exec("rm -rf " . public_path() . "/recording_stream/" . $date);
        }
        
        foreach($delIds as $delId)
        {
            //echo $delId . "\n";
            RecordingTempFiles::where("id", $delId)->delete();
        }
        
    }

}
