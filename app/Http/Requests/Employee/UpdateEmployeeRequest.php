<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = (int) $this->route('id');

        $required = $this->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        return [
            'login' => [
                $required,
                'string',
                'max:100',
                Rule::unique('employees', 'login')->ignore($employeeId),
            ],

            'password' => [
                'sometimes',
                'nullable',
                'string',
                'min:6',
                'max:255',
            ],

            'full_name' => [
                $required,
                'string',
                'max:255',
            ],

            'role' => [
                $required,
                'in:user,specialist',
            ],

            'office' => [
                $required,
                'string',
                'max:50',
            ],

            'workplace_number' => [
                $required,
                'integer',
            ],
        ];
    }
}