<?php

namespace App\Http\Requests\Cartridge;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCartridgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        $cartridgeId = (int) $this->route('id');

        return [
            'brand' => [
                $required,
                'string',
                'max:100',
            ],

            'model' => [
                $required,
                'string',
                'max:100',
            ],

            'serial_number' => [
                $required,
                'string',
                'max:100',
                Rule::unique('cartridges', 'serial_number')
                    ->ignore($cartridgeId),
            ],

            'status' => [
                $required,
                'in:occupied,in_stock',
            ],

            'condition_status' => [
                $required,
                'in:working,broken',
            ],
        ];
    }
}