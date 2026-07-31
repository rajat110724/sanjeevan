<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpdReceiptModel extends Model
{
    use HasFactory;
    public $table = "tbl_ipd_receipts";
    public $timestamps = false;
}
