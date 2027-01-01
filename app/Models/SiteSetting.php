<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'logo_path',
        'about_title',
        'about_text',
        'announcement_enabled',
        'announcement_image_path',
    ];

    protected $casts = [
        'announcement_enabled' => 'boolean',
    ];
}
