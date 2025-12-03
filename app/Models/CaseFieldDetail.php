<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CaseFieldDetail extends Model
{
	protected  $table = 'case_field_details';
	protected  $primaryKey = 'id';
	public $timestamps = false;
	protected  $guarded = [
		'id'
	];
	protected  $fillable = [
		'time_id',
		'lead_id',
		'case_number',
		'resource_id',
		'resource_phone_number',
		'resource_imei',
		'notes',
		'file_name',
		'file_type',
		'lat',
		'long'

	];
	function lead()
	{
		return $this->belongsTo(Lead::class, 'lead_id','lead_id');

	}
	function resource()
	{
		return $this->belongsTo(Resource::class, 'resource_id','id');

	}
}
