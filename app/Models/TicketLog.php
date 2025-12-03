<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketLog extends Model
{
    protected  $primaryKey = 'id';
    public $timestamps = false;
    public $table = 'tickets_log';
    protected  $guarded = [];
}
