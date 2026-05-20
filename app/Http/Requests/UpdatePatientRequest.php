<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('patient'));
    }

    public function rules(): array
    {
        return [
            'first_name'        => 'sometimes|string|max:255',
            'last_name'         => 'sometimes|string|max:255',
            'date_of_birth'     => 'sometimes|date',
            'phone_number'      => 'sometimes|string|max:20',
            'email'             => 'sometimes|email|unique:patients,email,'.$this->route('patient')->id,
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'blood_type'        => 'sometimes|in:A_POSITIVE,A_NEGATIVE,B_POSITIVE,B_NEGATIVE,AB_POSITIVE,AB_NEGATIVE,O_POSITIVE,O_NEGATIVE',
        ];
    }
}