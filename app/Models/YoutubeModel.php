<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeModel extends Model
{
    use HasFactory;
    public $table = "tbl_youtube_links";
    public $timestamps = false;
}
