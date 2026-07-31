<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempBillChargeModel extends Model
{
    use HasFactory;
    public $table = "tbl_temp_bill_charges";
    public $timestamps = false;
}
