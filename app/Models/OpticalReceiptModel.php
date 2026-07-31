<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpticalReceiptModel extends Model
{
    use HasFactory;
    public $table = "tbl_optical_receipts";
    public $timestamps = false;
}
