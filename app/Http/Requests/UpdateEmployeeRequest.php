<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employment_status_id' => ['nullable', 'exists:employment_statuses,id'],
            'contact_no'           => ['nullable', 'string', 'max:50'],
            'email'                => ['nullable', 'email', 'max:150'],
            'hired_date'           => ['nullable', 'date'],
            'immediate_supervisor' => ['nullable', 'string', 'max:150'],
            'payroll_bank_no'      => ['nullable', 'string', 'max:100'],
            'sss_no'               => ['nullable', 'string', 'max:50'],
            'philhealth_no'        => ['nullable', 'string', 'max:50'],
            'pagibig_no'           => ['nullable', 'string', 'max:50'],
            'tin'                  => ['nullable', 'string', 'max:50'],
        ];
    }
}
