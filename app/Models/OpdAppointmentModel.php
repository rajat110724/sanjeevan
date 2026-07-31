<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpdAppointmentModel extends Model
{
    use HasFactory;
    public $table = "tbl_opd_appointments";
    public $timestamps = false;
}
