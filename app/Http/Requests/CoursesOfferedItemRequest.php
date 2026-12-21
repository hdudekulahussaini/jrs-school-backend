<?php

namespace App\Http\Requests;

use App\Models\CoursesOfferedItem;
use Illuminate\Foundation\Http\FormRequest;

class CoursesOfferedItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('courses_offered') ? (int) $this->route('courses_offered') : null;
        return CoursesOfferedItem::validationRules($id);
    }
}
