<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreOptTreatmentModel extends Model
{
    use HasFactory;
    public $table = "tbl_pre_opt_treatments";
    public $timestamps = false;
}
