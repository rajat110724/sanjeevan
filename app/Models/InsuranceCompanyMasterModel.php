<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsuranceCompanyMasterModel extends Model
{
    use HasFactory;

    public $table = 'tbl_insurance_company_master';

    public $timestamps = false;

    protected $fillable = ['Name', 'Status', 'CreatedBy', 'ModifiedBy'];
}
