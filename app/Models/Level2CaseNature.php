<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level2CaseNature extends Model
{
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];

    function parent_case_nature()
    {
        return $this->belongsTo(Level1CaseNature::class, 'level1_case_nature_id','id');
    }

    function children()
    {
        return $this->hasMany(Level3CaseNature::class);
    }


}
