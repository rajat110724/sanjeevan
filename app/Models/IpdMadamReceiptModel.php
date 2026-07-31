<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpdMadamReceiptModel extends Model
{
    use HasFactory;
    public $table = "tbl_ipd_madam_receipts";
    public $timestamps = false;
}
