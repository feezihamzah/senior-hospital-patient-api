<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visit_date'  => 'sometimes|date',
            'doctor_name' => 'sometimes|string|max:255',
            'diagnosis'   => 'sometimes|string',
            'notes'       => 'nullable|string',
        ];
    }
}