<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{

    protected  $table = 'ccm.dispositions';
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
            $data[$row->status] = $row->status_name;
        }

        return $data;
    }


}
