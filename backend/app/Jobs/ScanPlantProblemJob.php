<?php

namespace App\Jobs;

use App\Models\PlantProblem;
use App\Services\PlantHealthService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Runs the provider call off the request/response cycle — an image-analysis
 * API can take seconds, and the frontend polls PlantProblemController::show
 * for the result instead of holding the upload request open. See
 * docs/architecture.md for the async flow.
 */
class ScanPlantProblemJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(
        public readonly PlantProblem $plantProblem,
    ) {}

    public function handle(PlantHealthService $plantHealthService): void
    {
        $plantHealthService->scan($this->plantProblem);
    }
}
