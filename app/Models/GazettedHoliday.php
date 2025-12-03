<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GazettedHoliday extends Model
{
    protected  $table = 'city_school.holidays';
	protected  $primaryKey = 'id';
	public $timestamps = false;
	protected  $guarded = [
		'id'
    ];
}
