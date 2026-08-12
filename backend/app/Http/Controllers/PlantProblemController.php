<?php

namespace App\Http\Controllers;

use App\Actions\ConfirmPlantDiagnosisAction;
use App\Enums\PlantProblemStatus;
use App\Enums\PlantProblemType;
use App\Http\Requests\ConfirmPlantDiagnosisRequest;
use App\Http\Requests\ScanPlantProblemRequest;
use App\Http\Resources\PlantDiagnosisResource;
use App\Jobs\ScanPlantProblemJob;
use App\Models\GardenPlanting;
use App\Models\PlantProblem;
use Illuminate\Http\JsonResponse;

class PlantProblemController extends Controller
{
    /**
     * Uploads an image and queues the provider scan — returns immediately
     * with a "pending" resource; the frontend polls show() for the result.
     */
    public function store(ScanPlantProblemRequest $request, GardenPlanting $planting): JsonResponse
    {
        $this->authorize('update', $planting);

        $path = $request->file('image')->store('plant-problems');

        $plantProblem = $planting->plantProblems()->create([
            'image_path' => $path,
            'status' => PlantProblemStatus::Pending,
        ]);

        ScanPlantProblemJob::dispatch($plantProblem);

        return response()->json([
            'data' => new PlantDiagnosisResource($plantProblem),
        ], 202);
    }

    public function show(PlantProblem $plantProblem): JsonResponse
    {
        $this->authorize('view', $plantProblem->planting);

        return response()->json([
            'data' => new PlantDiagnosisResource($plantProblem),
        ]);
    }

    public function confirm(
        ConfirmPlantDiagnosisRequest $request,
        PlantProblem $plantProblem,
        ConfirmPlantDiagnosisAction $action,
    ): JsonResponse {
        $this->authorize('update', $plantProblem->planting);

        $plantProblem = $action->execute(
            $plantProblem,
            PlantProblemType::from($request->validated('confirmed_type')),
        );

        return response()->json([
            'data' => new PlantDiagnosisResource($plantProblem),
        ]);
    }
}
