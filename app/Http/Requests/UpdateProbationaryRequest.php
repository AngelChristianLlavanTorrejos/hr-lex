<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProbationaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'third_month_evaluation'  => ['nullable', 'string', 'max:100'],
            'fifth_month_evaluation'  => ['nullable', 'string', 'max:100'],
            'regularization_date'     => ['nullable', 'date'],
            'evaluation_result'       => ['nullable', 'string', 'max:100'],
            'current_status'          => ['nullable', 'string', 'max:100'],
            'remarks'                 => ['nullable', 'string'],
        ];
    }
}
