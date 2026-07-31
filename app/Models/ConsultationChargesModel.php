<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationChargesModel extends Model
{
    use HasFactory;
    public $table = "tbl_consultation_charges";
    public $timestamps = false;
}
