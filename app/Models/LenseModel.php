<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LenseModel extends Model
{
    use HasFactory;
    public $table = "tbl_lense_ledger";
    public $timestamps = false;
}
