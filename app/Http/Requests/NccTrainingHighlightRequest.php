<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NccTrainingHighlightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize optional inputs before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('icon')) {
            $icon = trim((string) $this->input('icon'));
            $this->merge(['icon' => $icon !== '' ? $icon : null]);
        }

        if ($this->has('image_path')) {
            $imagePath = trim((string) $this->input('image_path'));
            $this->merge(['image_path' => $imagePath !== '' ? $imagePath : null]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_path' => 'nullable|string|max:500',
            'remove_image' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a training highlight title.',
            'image.image' => 'The uploaded file must be a valid image.',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, or WEBP format.',
            'image.max' => 'Image size cannot exceed 5MB.',
        ];
    }
}
