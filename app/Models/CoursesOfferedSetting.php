<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoursesOfferedSetting extends Model
{
    use HasFactory;

    protected $table = 'courses_offered_settings';

    protected $fillable = [
        'title',
        'subtitle',
        'badge_title',
        'badge_subtitle',
        'badge_icon',
        'classes_heading',
        'classes_badge',
        'classes_icon',
        'streams_heading',
        'streams_badge',
        'streams_icon',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Validation rules for updating Courses Offered section settings.
     */
    public static function validationRules(): array
    {
        return [
            'title' => 'required|string|max:190',
            'subtitle' => 'nullable|string|max:255',
            'badge_title' => 'nullable|string|max:150',
            'badge_subtitle' => 'nullable|string|max:190',
            'badge_icon' => 'nullable|string|max:100',
            'classes_heading' => 'required|string|max:150',
            'classes_badge' => 'nullable|string|max:150',
            'classes_icon' => 'nullable|string|max:100',
            'streams_heading' => 'required|string|max:150',
            'streams_badge' => 'nullable|string|max:150',
            'streams_icon' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ];
    }
}
