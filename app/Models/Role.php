<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'super_admin'
    ];

    function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    function users()
    {
        return $this->belongsToMany(User::class);
    }

}
