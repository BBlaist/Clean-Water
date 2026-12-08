<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'image_path',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
