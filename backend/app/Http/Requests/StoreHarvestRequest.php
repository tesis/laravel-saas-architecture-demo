<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHarvestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Exactly one of quantity/weight_kg — enforced again, more
            // strictly, by HarvestQuantity::fromArray() when the DTO is
            // built. The validation rule here gives a friendly per-field
            // error message; the value object is what actually guarantees
            // the invariant can't be bypassed by any other caller.
            'quantity' => ['nullable', 'integer', 'min:1', 'required_without:weight_kg'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.01', 'required_without:quantity'],
            'harvested_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
