<?php

namespace App\Models;
#use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
class DispatchFeedback extends Model
{
    #use SoftDeletes;

    protected  $table = 'dispatch_feedback';
    protected  $primaryKey = 'id';
    public $timestamps = false;
    protected  $guarded = [
        'id'
    ];
    protected  $fillable = [
        'lead_id',
        'case_dispatch_id',
        'feedback',
        'created_at',
        'arrival_time',
        'created_by_name',
        'created_by'
    ];
}