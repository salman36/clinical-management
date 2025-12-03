<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObCS extends Model
{
    protected  $primaryKey = 'id';
    public $timestamps = false;
    public $table = 'tickets_ob_cs';
    protected  $guarded = [];
}
