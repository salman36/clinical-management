<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected  $primaryKey = 'id';
    public $timestamps = false;

    protected  $fillable = [
        'complaint_status',
        'feedback_status',
        'updated_at',
        'updated_by',
        'updated_by_name'
    ];
}
