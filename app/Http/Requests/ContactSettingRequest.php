<?php

namespace App\Http\Requests;

use App\Models\ContactSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ContactSettingRequest extends FormRequest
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
            'address'                   => ['required', 'string'],
            'phone'                     => ['required', 'string', 'max:50'],
            'phone_2'                   => ['nullable', 'string', 'max:50'],
            'email'                     => ['required', 'email', 'max:255'],
            'map_link'                  => ['nullable', 'string'],
            'facebook_url'              => ['nullable', 'url:http,https', 'max:255'],
            'instagram_url'             => ['nullable', 'url:http,https', 'max:255'],
            'twitter_url'               => ['nullable', 'url:http,https', 'max:255'],
            'youtube_url'               => ['nullable', 'url:http,https', 'max:255'],
            'linkedin_url'              => ['nullable', 'url:http,https', 'max:255'],
            'social_links_submitted'    => ['nullable', 'boolean'],
            'social_links'              => ['nullable', 'array'],
            'social_links.*.platform'   => ['required', 'string', 'max:100'],
            'social_links.*.icon'       => ['nullable', 'string', 'max:100'],
            'social_links.*.url'        => ['required', 'url:http,https', 'max:255'],
            'social_links.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'social_links.*.is_active'  => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom validation messages for social media fields.
     */
    public function messages(): array
    {
        return [
            'social_links.*.platform.required' => 'Each social media link must have a platform name.',
            'social_links.*.url.required'      => 'Each social media link must have a valid URL.',
            'social_links.*.url.url'           => 'Please enter a valid HTTP or HTTPS URL (e.g., https://facebook.com/yourpage).',
        ];
    }

    /**
     * Prevent duplicate platforms or duplicate URLs in social_links.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $links = $this->input('social_links');
            if (!is_array($links)) {
                return;
            }

            $seenPlatforms = [];
            $seenUrls = [];

            foreach ($links as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $platform = trim((string) ($item['platform'] ?? ''));
                $icon = trim((string) ($item['icon'] ?? ''));
                $url = trim((string) ($item['url'] ?? ''));

                if ($platform !== '') {
                    $platformKey = ContactSetting::normalizePlatformKey($platform, $icon);
                    if (isset($seenPlatforms[$platformKey])) {
                        $validator->errors()->add(
                            "social_links.{$index}.platform",
                            "Duplicate social media platform \"{$platform}\" is not allowed."
                        );
                    } else {
                        $seenPlatforms[$platformKey] = true;
                    }
                }

                if ($url !== '') {
                    $normalizedUrl = rtrim(strtolower($url), '/');
                    if (isset($seenUrls[$normalizedUrl])) {
                        $validator->errors()->add(
                            "social_links.{$index}.url",
                            'Duplicate social media URLs are not allowed.'
                        );
                    } else {
                        $seenUrls[$normalizedUrl] = true;
                    }
                }
            }
        });
    }
}
