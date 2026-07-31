<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpdReceiptModel extends Model
{
    use HasFactory;
    public $table = "tbl_opd_receipts";
    public $timestamps = false;
}
