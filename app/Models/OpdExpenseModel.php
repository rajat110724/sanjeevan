<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpdExpenseModel extends Model
{
    use HasFactory;
    public $table = "tbl_opd_expenses";
    public $timestamps = false;
}
