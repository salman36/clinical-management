<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{

    protected $table = 'leads_in';
    protected $primaryKey = 'lead_id';
    public $timestamps = false;
    protected $fillable  = [
        'time_id',
        'modify_time',
        'agent',
        'extension',
        'queue',
        'disconnection_cause',
        'call_id',
        'cli',
        'call_type',
        'duration',
        'call_duration',
        'status',
        'name',
        'contact_number',
        'response_time',
        'first_call_time',
        'selected_option',
        'acd_status',
        'cro_comments',
        'reference',
        'complaint_type',
        'complaint_sub_type',
        'manual_being_dialed',
        'call_channel',
        'status_complaint',
        'dnis',
        'call_back_datetime',
        'callback_no',
        'entry_date',
        'modify_date',
        'is_complaint',
        'confirmed_resolved_time',
        'flag_call',
        'complaint_status',
        'complaint_comments',
        'call_back_time',
        'ref_tray',
        'user_id',
        'is_search',
        'wrapup_time',
        'show_callback',
        'set_callback',
        'lead_status',
        'is_dialed',
        'batch',
        'gender',
        'land_line_number',
        'fwd_callid',
        'opportunity_id',
        'field1',
        'field2',
        'field3',
        'field4',
        'field5',
        'field6',
        'field7',
        'field8',
        'field9',
        'field10',
	'parent_type',
        'is_offhour_call',
        'attempts',
        'call_cate',
        'caller_type',
        'location_address',
        'uploaded_by',
        'uploaded_at',
        'file_name',
        'vm_path',
        'is_vm',
        'avaya_call_id',
        'csat_valid_input',
        'nps_valid_input',
        'csat_input',
        'csat_fdbk_time',
        'nps_input',
        'nps_fdbk_time',
        'customer_id',
        'channel_type',
        'customer_name',
        'customer_sentiment',
        'customer_tags'
    ];

    // function district_relation()
    // {
    //     return $this->belongsTo(District::class, 'district_id','id');

    // }
   public function complaint(){
       return $this->belongsTo('App\Models\ComplaintType', 'complaint_type_id');
   }
    public function province(){
        return $this->belongsTo('App\Models\Province', 'province_id');
    }

   


}
