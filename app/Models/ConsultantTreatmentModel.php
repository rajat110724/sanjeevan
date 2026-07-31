<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultantTreatmentModel extends Model
{
    use HasFactory;
    public $table = "tbl_consultant_treatments";
    public $timestamps = false;
}
