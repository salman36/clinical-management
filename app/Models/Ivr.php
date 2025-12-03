<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ivr extends Model
{
    protected  $table = 'ivr_chart';
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];

    function client()
    {
        return $this->belongsTo(\App\Modules\CallCenter\Models\Client::class, 'client_id', 'Id' );
    }

    function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

}
