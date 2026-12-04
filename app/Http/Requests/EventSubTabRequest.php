<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class EventSubTabRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'event_tab_id' => 'required|integer|exists:event_tabs,id',
            'name' => 'required|string|max:190',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:10240',
            'existing_images' => 'nullable|array',
            'existing_images.*' => 'nullable|string|max:500',
            'videos' => 'nullable|array',
            'videos.*' => 'nullable|file|mimes:mp4,webm,ogg,mov,mkv,m4v,avi,wmv|max:102400',
            'video_urls' => 'nullable|array',
            'video_urls.*' => 'nullable|string|max:500',
            'existing_videos' => 'nullable|array',
            'existing_videos.*' => 'nullable|string|max:500',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'event_tab_id.required' => 'Please select a parent tab.',
            'event_tab_id.exists' => 'The selected parent tab does not exist.',
            'name.required' => 'The sub-tab name is required.',
            'images.*.image' => 'Each uploaded image must be a valid image file.',
            'images.*.mimes' => 'Images must be in jpeg, png, jpg, webp, or svg format.',
            'images.*.max' => 'Each image cannot exceed 10MB.',
            'videos.*.mimes' => 'Videos must be in mp4, webm, ogg, mov, mkv, m4v, avi, or wmv format.',
            'videos.*.max' => 'Each video file cannot exceed 100MB.',
        ];
    }

    /**
     * Handle failed validation for API vs Web requests.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson() || $this->is('api/*')) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Event sub-tab validation error',
                'errors' => $validator->errors(),
            ], 422));
        }

        parent::failedValidation($validator);
    }
}
