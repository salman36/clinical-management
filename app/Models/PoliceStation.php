<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliceStation extends Model
{

    protected  $table = 'police_stations';
    protected  $primaryKey = 'id';
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];


}
