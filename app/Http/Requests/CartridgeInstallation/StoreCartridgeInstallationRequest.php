<?php

namespace App\Http\Requests\CartridgeInstallation;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\CartridgeInstallation;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class StoreCartridgeInstallationRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
     
    public function rules(): array
    {
        return [
            'printer_id' => [
                'required',
                'integer',
                'exists:printers,id',
            ],

            'cartridge_id' => [
                'required',
                'integer',
                'exists:cartridges,id',
            ],

            'installed_at' => [
                'required',
                'date',
            ],

            'removed_at' => [
                'nullable',
                'date',
                'after_or_equal:installed_at',
            ],
        ];
    }
}

