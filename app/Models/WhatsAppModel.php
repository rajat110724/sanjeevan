<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsAppModel extends Model
{
    use HasFactory;
    public $table = "tbl_whatsapp_details";
    public $timestamps = false;
}
