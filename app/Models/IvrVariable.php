<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IvrVariable extends Model
{
    protected  $table = 'vars';
    public $timestamps = false;

    protected  $guarded = [
        'id'
    ];

}
