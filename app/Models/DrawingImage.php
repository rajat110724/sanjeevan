<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrawingImage extends Model
{
    protected $table = 'drawing_images';

    protected $fillable = [
        'module_name',
        'reference_id',
        'title',
        'image_path',
        'canvas_json',
        'image_width',
        'image_height',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'reference_id' => 'integer',
        'image_width' => 'integer',
        'image_height' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /**
     * Public URL – served via controller so storage:link is not required.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->id)) {
            return null;
        }

        return url('drawing/file/' . $this->id);
    }
}
