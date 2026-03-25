<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date'          => ['nullable', 'date'],
            'assigned_to'         => ['nullable', 'string', 'max:150'],
            'is_completed'        => ['nullable', 'boolean'],
            'completion_date'     => ['nullable', 'date'],
            'onboarding_status_id'=> ['nullable', 'exists:onboarding_statuses,id'],
            'remarks'             => ['nullable', 'string'],
            'attachment_file'     => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
