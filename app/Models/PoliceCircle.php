<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliceCircle extends Model
{

    protected  $table = 'police_circles';
    protected  $primaryKey = 'id';
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];


}
