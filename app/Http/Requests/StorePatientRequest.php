<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'date_of_birth'     => 'required|date',
            'phone_number'      => 'required|string|max:20',
            'email'             => 'required|email|unique:patients,email',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'blood_type'        => 'required|in:A_POSITIVE,A_NEGATIVE,B_POSITIVE,B_NEGATIVE,AB_POSITIVE,AB_NEGATIVE,O_POSITIVE,O_NEGATIVE',

            // Optional initial visit
            'initial_visit'              => 'nullable|array',
            'initial_visit.visit_date'   => 'required_with:initial_visit|date',
            'initial_visit.doctor_name'  => 'required_with:initial_visit|string',
            'initial_visit.diagnosis'    => 'required_with:initial_visit|string',
            'initial_visit.notes'        => 'nullable|string',
        ];
    }
}