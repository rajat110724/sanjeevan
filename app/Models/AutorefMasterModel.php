<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutorefMasterModel extends Model
{
    use HasFactory;

    public $table = 'tbl_autoref_master';

    public $timestamps = false;

    protected $fillable = ['Name', 'Status', 'CreatedBy', 'ModifiedBy'];
}
