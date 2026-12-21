<?php

namespace App\Http\Requests;

use App\Models\CoursesOfferedSetting;
use Illuminate\Foundation\Http\FormRequest;

class CoursesOfferedSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return CoursesOfferedSetting::validationRules();
    }
}
