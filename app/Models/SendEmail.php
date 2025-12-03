<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SendEmail extends Model
{
    public $table = 'city_school.send_emails';
    public $primaryKey = "id";
    public $timestamps = false;
}