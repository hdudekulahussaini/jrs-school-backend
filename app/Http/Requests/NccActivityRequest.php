<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NccActivityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'images.required' => 'Please select at least one image to upload.',
            'images.array' => 'Please select valid image files.',
            'images.min' => 'Please select at least one image to upload.',
            'images.*.image' => 'Each selected file must be a valid image.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, JPG, or WEBP format.',
            'images.*.max' => 'Each image size cannot exceed 5MB.',
        ];
    }
}
