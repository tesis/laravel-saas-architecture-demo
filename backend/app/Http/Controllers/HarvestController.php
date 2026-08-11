<?php

namespace App\Http\Controllers;

use App\Actions\RecordHarvestAction;
use App\DTO\HarvestData;
use App\Http\Requests\StoreHarvestRequest;
use App\Http\Resources\HarvestResource;
use App\Http\Resources\PlantingResource;
use App\Models\GardenPlanting;
use Illuminate\Http\JsonResponse;

class HarvestController extends Controller
{
    public function index(GardenPlanting $planting): JsonResponse
    {
        $this->authorize('view', $planting);

        return response()->json([
            'data' => HarvestResource::collection($planting->harvests()->latest('harvested_at')->get()),
        ]);
    }

    public function store(StoreHarvestRequest $request, GardenPlanting $planting, RecordHarvestAction $action): JsonResponse
    {
        $this->authorize('update', $planting);

        $action->execute($planting, HarvestData::fromRequest($request));

        return response()->json([
            'data' => new PlantingResource($planting->fresh(['plant', 'harvests'])),
        ], 201);
    }
}
