<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'first_name'        => $this->first_name,
            'last_name'         => $this->last_name,
            'date_of_birth'     => $this->date_of_birth,
            'phone_number'      => $this->phone_number,
            'email'             => $this->email,
            'address'           => $this->address,
            'emergency_contact' => $this->emergency_contact,
            'blood_type'        => $this->blood_type,
            'created_by'        => $this->created_by,
            'visits'            => VisitResource::collection(
                $this->whenLoaded('visits')
            ),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}