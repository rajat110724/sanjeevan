<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleBillModel extends Model
{
    use HasFactory;
    public $table = "tbl_sale_bills";
    public $timestamps = false;
}
