<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level1CaseNature extends Model
{
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];

    function children()
    {
        return $this->hasMany(Level2CaseNature::class);
    }
}
