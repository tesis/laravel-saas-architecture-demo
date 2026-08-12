<?php

namespace App\Http\Requests;

use App\Enums\PlantProblemType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ConfirmPlantDiagnosisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Always required — the client may pre-fill this with the top
            // provider suggestion, but the server never assumes it; see
            // ConfirmPlantDiagnosisAction.
            'confirmed_type' => ['required', new Enum(PlantProblemType::class)],
        ];
    }
}
