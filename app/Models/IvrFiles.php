<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvrFiles extends Model
{
    protected  $table = 'ivr_file';
    public $timestamps = false;



    protected  $guarded = [
        'id'
    ];


    function client()
    {
        return $this->belongsTo(\App\Modules\CallCenter\Models\Client::class, 'client_id', 'Id' );
    }

//    function campaign()
//    {
//        return $this->belongsTo(\App\CallCenter\Models\Campaign::class, 'campaign', 'campaign_name' );
//    }

}
