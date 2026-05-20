<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Http\Resources\VisitResource;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index(Request $request, Patient $patient)
    {
        $visits = $patient->visits()->latest()->paginate(15);

        return VisitResource::collection($visits);
    }

    public function store(StoreVisitRequest $request, Patient $patient): JsonResponse
    {
        $visit = $patient->visits()->create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return response()->json([
            'data' => new VisitResource($visit),
        ], 201);
    }

    public function show(Visit $visit): JsonResponse
    {
        return response()->json([
            'data' => new VisitResource($visit),
        ]);
    }

    public function update(UpdateVisitRequest $request, Visit $visit): JsonResponse
    {
        $visit->update($request->validated());

        return response()->json([
            'data' => new VisitResource($visit),
        ]);
    }

    public function destroy(Visit $visit): JsonResponse
    {
        $visit->delete();

        return response()->json([
            'data' => ['message' => 'Visit deleted successfully.'],
        ]);
    }

    public function restore(Visit $visit): JsonResponse
    {
        $visit = Visit::withTrashed()->findOrFail($visit->id);
        $visit->restore();

        return response()->json([
            'data' => new VisitResource($visit),
        ]);
    }
}