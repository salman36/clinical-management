<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

/**
 * Description of RecordingTempFiles
 *
 * @author waqas.badar
 */
class RecordingTempFiles extends Model
{

    protected $fillable = [
        'mpd_file_path',
        'user_id',
        'mpd_file_deletd',
        'skill',
        'type',
        'agent',
        'caller_id',
        'call_id',
        'rec_file_name',
        'enc_pass'
    ];
    
    protected $table = 'admin_ccms.recording_temp_files';
    //protected $connection = 'mysql2';

}
