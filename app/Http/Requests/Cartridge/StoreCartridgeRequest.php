<?php

namespace App\Http\Requests\Cartridge;

use App\Http\Requests\Cartridge\StoreCartridgeRequest; 

use Illuminate\Foundation\Http\FormRequest;

class StoreCartridgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand' => [
                'required',
                'string',
                'max:100',
            ],

            'model' => [
                'required',
                'string',
                'max:100',
            ],

            'serial_number' => [
                'required',
                'string',
                'max:100',
                'unique:cartridges,serial_number',
            ],

            'condition_status' => [
                'sometimes',
                'in:working,broken',
            ],
        ];
    }
}