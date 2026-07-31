<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherReceiptModel extends Model
{
    use HasFactory;
    public $table = "tbl_other_receipts";
    public $timestamps = false;
}
