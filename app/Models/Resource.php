<?php

namespace App\Models;
#use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
class Resource extends Model
{
	#use SoftDeletes;

	protected  $table = 'resources';
	protected  $primaryKey = 'id';
	public $timestamps = false;
	protected  $guarded = [
		'id'
	];
	protected  $fillable = [
		'district_id',
		'police_circle_id',
		'police_station_id',
		'resource_id',
		'resource_name',
		'resource_type',
		'phone_number',
		'imei',
		'created_by',
		'created_at',
		'updated_by',
		'updated_at',
                'lat',
                'long'
	];

	function district()
	{
		return $this->belongsTo(District::class, 'district_id','id');

	}
	function PoliceCircle()
	{
		return $this->belongsTo(PoliceCircle::class, 'police_circle_id','id');

	}
	function PoliceStation()
	{
		return $this->belongsTo(PoliceStation::class, 'police_station_id','id');

	}
	function ResourceType()
	{
		return $this->belongsTo(ResourceType::class, 'resource_type','id');

	}
	
}
