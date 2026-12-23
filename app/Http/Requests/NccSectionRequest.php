<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NccSectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare input before validation (drop completely empty feature rows and re-index).
     */
    protected function prepareForValidation(): void
    {
        $features = $this->input('features');

        if (is_array($features)) {
            $cleaned = [];
            foreach ($features as $feature) {
                if (!is_array($feature)) {
                    continue;
                }

                $title = isset($feature['title']) ? trim((string) $feature['title']) : '';
                $icon = isset($feature['icon']) ? trim((string) $feature['icon']) : '';

                if ($title === '' && $icon === '') {
                    continue;
                }

                $cleaned[] = [
                    'icon' => $icon !== '' ? $icon : 'bi bi-check-circle',
                    'title' => $title,
                ];
            }

            $this->merge([
                'features' => array_values($cleaned),
            ]);
        }

        if ($this->has('image_path')) {
            $imagePath = trim((string) $this->input('image_path'));
            $this->merge([
                'image_path' => $imagePath !== '' ? $imagePath : null,
            ]);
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
            'heading' => 'required|string|max:255',
            'highlighted_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_path' => 'nullable|string|max:500',
            'remove_image' => 'nullable|boolean',
            'features' => 'nullable|array',
            'features.*.icon' => 'nullable|string|max:120',
            'features.*.title' => 'required_with:features|string|max:255',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'heading.required' => 'Please enter the main heading.',
            'image.image' => 'The uploaded file must be a valid image.',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, or WEBP format.',
            'image.max' => 'Image size cannot exceed 5MB.',
            'features.*.title.required_with' => 'Each feature must have a title.',
        ];
    }
}
