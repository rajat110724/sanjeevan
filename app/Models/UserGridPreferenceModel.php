<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserGridPreferenceModel extends Model
{
    public $table = 'tbl_user_grid_preferences';

    public $timestamps = false;

    protected $guarded = [];
}
