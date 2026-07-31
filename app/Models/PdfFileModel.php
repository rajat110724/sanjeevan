<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfFileModel extends Model
{
    use HasFactory;
    public $table = "tbl_pdf_files";
    public $timestamps = false;
}
