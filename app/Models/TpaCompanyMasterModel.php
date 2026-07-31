<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TpaCompanyMasterModel extends Model
{
    use HasFactory;

    public $table = 'tbl_tpa_company_master';

    public $timestamps = false;

    protected $fillable = ['Name', 'Status', 'CreatedBy', 'ModifiedBy'];
}
