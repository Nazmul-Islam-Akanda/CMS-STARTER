<?php

namespace App\Http\Requests;

use App\Models\BusinessSettings;
use App\Rules\MediaUrl;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Brian2694\Toastr\Facades\Toastr;

class UpdateBusinessSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $route = $this->route()->getName();

        // Files are chosen from the media library; the form sends the chosen file's URL.
        // Values already saved are accepted unchanged.
        $setting = BusinessSettings::query()->first();
        $currentLegalDocs = json_decode((string) $setting?->legal_docs, true) ?: [];

        switch ($route) {
            case 'business-settings.general':
                return [
                    'business_name' => 'required|string|max:255',
                    'business_email' => 'required|email',
                    'business_phone' => ['bail', 'required', 'string', 'regex:/^[+0-9\s().-]{7,30}$/'],
                    'website_url' => 'nullable|string|url',
                    'address' => 'nullable|string',
                    'logo' => ['nullable', new MediaUrl('image', $setting?->logo)],
                ];

            case 'business-settings.legal':
                return [
                    'tin_number' => 'nullable|string',
                    'bin_number' => 'nullable|string',
                    'trade_license' => 'nullable|string',
                    'certification_docs' => ['nullable', new MediaUrl(null, $setting?->certification_docs)],
                    'authorized_docs' => ['nullable', new MediaUrl(null, $setting?->authorized_docs)],
                    'legal_docs' => ['nullable', 'array'],
                    'legal_docs.*' => ['nullable', new MediaUrl(null, $currentLegalDocs)],
                ];

            case 'business-settings.social':
                return [
                    'facebook_url' => [
                        'nullable',
                        'url',
                        'regex:/^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i',
                    ],

                    'twitter_url' => [
                        'nullable',
                        'url',
                        'regex:/^(https?:\/\/)?(www\.)?(twitter\.com|x\.com)\/.+$/i',
                    ],

                    'linkedin_url' => [
                        'nullable',
                        'url',
                        'regex:/^(https?:\/\/)?(www\.)?linkedin\.com\/.+$/i',
                    ],

                    'youtube_url' => [
                        'nullable',
                        'url',
                        'regex:/^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/i',
                    ],

                    'instagram_url' => [
                        'nullable',
                        'url',
                        'regex:/^(https?:\/\/)?(www\.)?instagram\.com\/.+$/i',
                    ],

                    'favicon_icon' => ['nullable', new MediaUrl('image', $setting?->favicon_icon)],
                ];
            case 'business-settings.policies':
                return [
                    'privacy_policy' => 'nullable|string',
                    'terms_and_conditions' => 'nullable|string',
                    'return_policy' => 'nullable|string',
                ];

            default:
                return [];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        Toastr::error($validator->errors()->first());

        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
    }

    public function messages()
    {
        return [
            'business_name.required' => 'Please enter the business name.',
            'business_name.max' => 'The business name must not exceed 255 characters.',
            'business_email.required' => 'Please enter the business email address.',
            'business_email.email' => 'Please enter a valid business email address.',
            'business_phone.required' => 'Please enter the business phone number.',
            'business_phone.regex' => 'Please enter a valid phone number.',
            'website_url.url' => 'Please enter a complete website URL, such as https://example.com.',

            'facebook_url.regex' => 'Please enter a valid Facebook URL.',
            'twitter_url.regex' => 'Please enter a valid Twitter (X) URL.',
            'linkedin_url.regex' => 'Please enter a valid LinkedIn URL.',
            'youtube_url.regex' => 'Please enter a valid YouTube URL.',
            'instagram_url.regex' => 'Please enter a valid Instagram URL.',

            'facebook_url.url' => 'Please enter a valid URL.',
            'twitter_url.url' => 'Please enter a valid URL.',
            'linkedin_url.url' => 'Please enter a valid URL.',
            'youtube_url.url' => 'Please enter a valid URL.',
            'instagram_url.url' => 'Please enter a valid URL.',
        ];
    }

    public function attributes(): array
    {
        return [
            'business_name' => 'business name',
            'business_email' => 'business email',
            'business_phone' => 'business phone',
            'website_url' => 'website URL',
            'favicon_icon' => 'favicon',
        ];
    }
}
