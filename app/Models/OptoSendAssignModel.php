<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptoSendAssignModel extends Model
{
    use HasFactory;

    public $table = 'tbl_opto_send_assign';

    public $timestamps = false;

    protected $guarded = [];
}
