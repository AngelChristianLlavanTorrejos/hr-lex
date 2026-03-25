<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_date'               => ['required', 'date'],
            'position_id'                    => ['nullable', 'exists:positions,id'],
            'first_name'                     => ['required', 'string', 'max:100'],
            'middle_name'                    => ['nullable', 'string', 'max:100'],
            'last_name'                      => ['required', 'string', 'max:100'],
            'source'                         => ['nullable', 'string', 'max:100'],
            'contact_no'                     => ['nullable', 'string', 'max:50'],
            'email'                          => ['nullable', 'email', 'max:150'],
            'viber_account'                  => ['nullable', 'string', 'max:100'],
            'ms_teams_account'               => ['nullable', 'string', 'max:150'],
            'initial_screening_status_id'    => ['nullable', 'exists:statuses,id'],
            'initial_exam_status_id'         => ['nullable', 'exists:statuses,id'],
            'initial_exam_score'             => ['nullable', 'numeric', 'min:0', 'max:100'],
            'technical_assessment_status_id' => ['nullable', 'exists:statuses,id'],
            'final_interview_status_id'      => ['nullable', 'exists:statuses,id'],
            'application_status_id'          => ['nullable', 'exists:application_statuses,id'],
            'remarks'                        => ['nullable', 'string'],
            'resume_file'                    => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
