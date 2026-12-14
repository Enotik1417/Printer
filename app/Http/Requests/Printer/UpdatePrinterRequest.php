<?php

namespace App\Http\Requests\Printer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePrinterRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

     
    public function rules(): array

    {
        $printerId = (int) $this->route('id');

        return [
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],

            'serial_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('printers', 'serial_number')
                    ->ignore($printerId),
            ],

            'status' => ['required', 'in:occupied,in_stock'],
            'condition_status' => ['required', 'in:working,broken'],

            'office' => ['nullable', 'string', 'max:50'],
            'workplace_number' => ['nullable', 'integer'],
        ];
    }
}
