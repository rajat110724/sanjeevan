<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtScheduledModel extends Model
{
    use HasFactory;
    public $table = "tbl_otscheduled";
    public $timestamps = false;
}
