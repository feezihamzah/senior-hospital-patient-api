<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Patient::query()->with('visits');

        if ($request->user()->isStaff()) {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->boolean('with_trashed') && $request->user()->isAdmin()) {
            $query->withTrashed();
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if ($bloodType = $request->input('blood_type')) {
            $query->where('blood_type', $bloodType);
        }

        if ($from = $request->input('date_of_birth_from')) {
            $query->whereDate('date_of_birth', '>=', $from);
        }

        if ($to = $request->input('date_of_birth_to')) {
            $query->whereDate('date_of_birth', '<=', $to);
        }

        $sortField     = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');
        $allowedSorts  = ['first_name', 'last_name', 'date_of_birth', 'created_at', 'blood_type'];

        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection === 'asc' ? 'asc' : 'desc');
        }

        return PatientResource::collection($query->paginate($request->input('per_page', 15)));
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = DB::transaction(function () use ($request) {
            $patient = Patient::create([
                ...$request->safe()->except('initial_visit'),
                'created_by' => $request->user()->id,
            ]);

            if ($request->filled('initial_visit')) {
                $patient->visits()->create([
                    ...$request->input('initial_visit'),
                    'created_by' => $request->user()->id,
                ]);
            }

            return $patient->load('visits');
        });

        return response()->json([
            'data' => new PatientResource($patient),
        ], 201);
    }

    public function show(Request $request, Patient $patient): JsonResponse
    {
        if ($request->boolean('include_visits')) {
            $patient->load('visits');
        }

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }

    public function update(UpdatePatientRequest $request, Patient $patient): JsonResponse
    {
        $patient->update([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }

    public function destroy(Request $request, Patient $patient): JsonResponse
    {
        $patient->visits()->each(fn($visit) => $visit->delete());
        $patient->delete();

        return response()->json([
            'data' => ['message' => 'Patient deleted successfully.'],
        ]);
    }

    public function restore(Request $request, Patient $patient): JsonResponse
    {
        $patient = Patient::withTrashed()->findOrFail($patient->id);
        $patient->restore();
        $patient->visits()->withTrashed()->restore();

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }
}