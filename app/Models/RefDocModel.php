<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefDocModel extends Model
{
    use HasFactory;
    public $table = "tbl_referedby_dr";
    public $timestamps = false;
}
