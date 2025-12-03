<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceType extends Model
{

    protected  $table = 'resource_types';
    protected  $primaryKey = 'id';
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];


}
