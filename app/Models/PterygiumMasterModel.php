<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PterygiumMasterModel extends Model
{
    use HasFactory;

    public $table = 'tbl_pterygium_master';

    public $timestamps = false;

    protected $fillable = ['Name', 'ShortName', 'Status', 'IsDefault', 'CreatedBy', 'ModifiedBy'];
}
