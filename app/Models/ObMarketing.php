<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObMarketing extends Model
{
    protected  $primaryKey = 'id';
    public $timestamps = false;
    public $table = 'tickets_ob_markt';
    protected  $guarded = [];
}
