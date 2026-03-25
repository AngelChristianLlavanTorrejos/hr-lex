<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id'         => ['required', 'exists:employees,id'],
            'start_date'          => ['nullable', 'date'],
            'onboarding_task_id'  => ['nullable', 'exists:onboarding_tasks,id'],
            'assigned_to'         => ['nullable', 'string', 'max:150'],
            'is_completed'        => ['nullable', 'boolean'],
            'completion_date'     => ['nullable', 'date'],
            'onboarding_status_id'=> ['nullable', 'exists:onboarding_statuses,id'],
            'remarks'             => ['nullable', 'string'],
        ];
    }
}
