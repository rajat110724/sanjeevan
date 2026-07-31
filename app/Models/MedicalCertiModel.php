<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalCertiModel extends Model
{
    use HasFactory;
    public $table = "tbl_medical_certificate";
    public $timestamps = false;
}
