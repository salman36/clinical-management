<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level3CaseNature extends Model
{
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];

    function parent_case_nature()
    {
        return $this->belongsTo(Level2CaseNature::class, 'level2_case_nature_id','id');
    }
}
