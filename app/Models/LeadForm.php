<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadForm extends Model
{
    protected  $primaryKey = 'lead_id';
    public $timestamps = false;
    public $table = 'leads_in';
    protected  $guarded = [];
}