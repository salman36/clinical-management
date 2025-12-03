<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected  $fillable = [
        'title',
        'slug',
        'description',
        'parent_id',
        'super_admin'
    ];

    public function permissions()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function module()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
}
