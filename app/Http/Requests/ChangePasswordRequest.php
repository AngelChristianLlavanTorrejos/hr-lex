<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if (! Hash::check($this->current_password, auth()->user()->password)) {
                $v->errors()->add('current_password', 'The current password is incorrect.');
            }
        });
    }
}
