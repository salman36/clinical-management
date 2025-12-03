<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ComplaintNote extends Model
{

    // protected  $table = 'case_notes';
    protected  $primaryKey = 'id';
    public $timestamps = false;
    public static $name = 'names here';

    protected  $guarded = [
        'id'
    ];

    public static function NotesAsComments($complaint_id)
    {
        $notesDetails = self::where('complaint_id',$complaint_id)->orderBy('time_id','desc')->get();
        $notes = '';
        if(!empty($notesDetails))
        {
            foreach($notesDetails as $noteRow)
            {
                if($notes != '')
                    $notes .= "<hr>";
                $notes .= "Comment By: <strong>" . $noteRow->created_by_name ."</strong> at: " . date("d-m-Y h:i a",$noteRow->time_id) . " | Status: <strong>". ucwords(str_replace("_"," ",$noteRow->complaint_status) ) ."</strong><br/>" . $noteRow->note;
            }
        }
        return $notes;
    }
}
