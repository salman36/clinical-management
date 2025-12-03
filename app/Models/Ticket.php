<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected  $primaryKey = 'id';
    public $timestamps = false;
    public $table = 'tickets';
    protected  $guarded = [];
}
