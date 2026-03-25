<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id'        => ['required', 'exists:employees,id'],
            'start_date'         => ['nullable', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'training_status_id'  => ['nullable', 'exists:statuses,id'],
            'remarks'             => ['nullable', 'string'],
            'evaluation_remarks'  => ['nullable', 'string'],
        ];
    }
}
