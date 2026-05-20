<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function patientSummary(): JsonResponse
    {
        $totalPatients = Patient::count();

        $patientsByBloodType = Patient::selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->pluck('total', 'blood_type');

        $averageAge = Patient::selectRaw('AVG(TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE())) as avg_age')
            ->value('avg_age');

        $recentVisits = Visit::with('patient')
            ->latest('visit_date')
            ->take(5)
            ->get()
            ->map(fn($v) => [
                'id'          => $v->id,
                'patient'     => $v->patient->first_name . ' ' . $v->patient->last_name,
                'doctor_name' => $v->doctor_name,
                'visit_date'  => $v->visit_date,
            ]);

        return response()->json([
            'data' => [
                'total_patients'       => $totalPatients,
                'patients_by_blood_type' => $patientsByBloodType,
                'average_age'          => round($averageAge, 1),
                'recent_visits'        => $recentVisits,
            ],
        ]);
    }

    public function auditLogs(Request $request): JsonResponse
    {
        $query = AuditLog::query()->latest('created_at');

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($model = $request->input('model')) {
            $query->where('loggable_type', 'like', "%{$model}%");
        }

        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return response()->json($query->paginate(15));
    }
}