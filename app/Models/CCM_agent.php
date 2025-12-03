<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CCM_agent extends Model
{

    protected  $table = 'ccm.ccm_agents';
	protected  $primaryKey = 'id';
	public $timestamps = false;
	protected  $guarded = [
		'id'
    ];
    
    public static function getinArray()
    {   
        //->whereRaw('campaign is null')
        $query = self::get();
        $data = array();
        foreach($query as $row)
        {
            $data[$row->membername] = $row->full_name;
            $data[$row->interface] = $row->full_name;
            $data[$row->extension] = $row->full_name;
        }

        return $data;
    }


}
