<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurgeryNoteModel extends Model
{
    use HasFactory;
    public $table = "tbl_surgery_notes";
    public $timestamps = false;
}
