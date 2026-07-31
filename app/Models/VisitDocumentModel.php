<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitDocumentModel extends Model
{
    use HasFactory;

    public $table = 'tbl_visit_documents';

    public $timestamps = false;
}
