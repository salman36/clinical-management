<?php

namespace App\Models;
#use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
class CaseDispatch extends Model
{
    #use SoftDeletes;

    protected  $table = 'case_dispatch';
    protected  $primaryKey = 'id';
    public $timestamps = false;
    protected  $guarded = [
        'id'
    ];
    protected  $fillable = [
        'lead_id',
        'resource_id',
        'resource_name',
        'resource_phone_number',
        'resource_imei',
        'arrival_time',
        'feedback',
        'feedback_time',
        'feedback_by',
        'created_by',
        'created_at'
    ];



}
