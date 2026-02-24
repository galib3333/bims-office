<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\IncidentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Incident;

class IncidentController extends Controller
{
    protected IncidentService $incidentService;

    public function __construct(IncidentService $incidentService)
    {
        $this->incidentService = $incidentService;
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'severity'     => 'required|integer|min:1|max:5',
            'category'     => 'required|string|max:100',
            'division'     => 'nullable|string|max:100',
            'district'     => 'nullable|string|max:100',
            'occurred_at'  => 'nullable|date'
        ]);

        $incident = $this->incidentService->create($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $incident
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'severity'    => 'nullable|integer|min:1|max:5',
            'division'    => 'nullable|string|max:100',
            'district'    => 'nullable|string|max:100',
            'category'    => 'nullable|string|max:100',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'sort'        => 'nullable|in:latest,oldest,severity_high,severity_low'
        ]);

        $query = Incident::query();

        $query->when($validated['severity'] ?? null, fn($q, $v) => $q->where('severity', $v));
        $query->when($validated['division'] ?? null, fn($q, $v) => $q->where('division', $v));
        $query->when($validated['district'] ?? null, fn($q, $v) => $q->where('district', $v));
        $query->when($validated['category'] ?? null, fn($q, $v) => $q->where('category', $v));
        $query->when($validated['start_date'] ?? null, fn($q, $v) => $q->whereDate('occurred_at', '>=', $v));
        $query->when($validated['end_date'] ?? null, fn($q, $v) => $q->whereDate('occurred_at', '<=', $v));

        match ($validated['sort'] ?? 'latest') {
            'oldest'        => $query->orderBy('occurred_at', 'asc'),
            'severity_high' => $query->orderBy('severity', 'desc'),
            'severity_low'  => $query->orderBy('severity', 'asc'),
            default         => $query->orderBy('occurred_at', 'desc'),
        };

        return response()->json([
            'status' => 'success',
            'data'   => $query->get()
        ]);
    }

    public function map(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'severity'    => 'nullable|integer|min:1|max:5',
            'division'    => 'nullable|string|max:100',
            'district'    => 'nullable|string|max:100',
            'category'    => 'nullable|string|max:100',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
        ]);

        $data = $this->incidentService->getForMap($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $data
        ]);
    }
}
