<?php

namespace App\Http\Controllers;

use App\Actions\CreatePlantingAction;
use App\Actions\EndPlantingAction;
use App\DTO\PlantingData;
use App\Enums\PlantingOutcome;
use App\Http\Requests\EndPlantingRequest;
use App\Http\Requests\StorePlantingRequest;
use App\Http\Resources\PlantingResource;
use App\Models\GardenPlanting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlantingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $plantings = $request->user()
            ->gardenPlantings()
            ->with(['plant'])
            ->latest('planted_at')
            ->paginate(20);

        return response()->json([
            'data' => PlantingResource::collection($plantings),
        ]);
    }

    public function store(StorePlantingRequest $request, CreatePlantingAction $action): JsonResponse
    {
        $planting = $action->execute(PlantingData::fromRequest($request));

        return response()->json([
            'data' => new PlantingResource($planting->load('plant')),
        ], 201);
    }

    public function show(GardenPlanting $planting): JsonResponse
    {
        $this->authorize('view', $planting);

        return response()->json([
            'data' => new PlantingResource($planting->load(['plant', 'harvests'])),
        ]);
    }

    public function end(EndPlantingRequest $request, GardenPlanting $planting, EndPlantingAction $action): JsonResponse
    {
        $this->authorize('update', $planting);

        $planting = $action->execute(
            $planting,
            PlantingOutcome::from($request->validated('outcome')),
            $request->validated('ended_at'),
        );

        return response()->json([
            'data' => new PlantingResource($planting->load('plant')),
        ]);
    }
}
