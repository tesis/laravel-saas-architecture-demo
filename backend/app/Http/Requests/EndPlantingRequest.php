<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EndPlantingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // "harvested" is excluded here on purpose — a successful
            // harvest is always recorded through the harvest endpoint
            // (StoreHarvestRequest), never through this generic ending.
            'outcome' => ['required', 'string', 'in:failed,removed'],
            'ended_at' => ['required', 'date'],
        ];
    }
}
