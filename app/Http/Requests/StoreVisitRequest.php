<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visit_date'  => 'required|date',
            'doctor_name' => 'required|string|max:255',
            'diagnosis'   => 'required|string',
            'notes'       => 'nullable|string',
        ];
    }
}