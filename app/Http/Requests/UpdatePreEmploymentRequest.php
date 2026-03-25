<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreEmploymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_submitted'    => ['nullable', 'boolean'],
            'date_submitted'  => ['nullable', 'date'],
            'verified_by'     => ['nullable', 'string', 'max:150'],
            'remarks'         => ['nullable', 'string'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
