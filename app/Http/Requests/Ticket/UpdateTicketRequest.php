<?php

namespace App\Http\Requests\Ticket;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketRequest extends FormRequest
{
   
    public function authorize(): bool
    {
        return true;
    }

    
    
    public function rules(): array
    {
        return [
            'applicant_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'specialist_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'printer_id' => [
                'required',
                'integer',
                'exists:printers,id',
            ],

            'installed_cartridge_id' => [
                'nullable',
                'integer',
                'exists:cartridges,id',
            ],

            'removed_cartridge_id' => [
                'nullable',
                'integer',
                'exists:cartridges,id',
            ],

            'broken_at' => [
                'required',
                'date',
            ],

            'closed_at' => [
                'nullable',
                'date',
                'after_or_equal:broken_at',
            ],

            'problem_description' => [
                'required',
                'string',
            ],

            'work_done' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:new,in_progress,completed',
            ],
        ];
    }
}