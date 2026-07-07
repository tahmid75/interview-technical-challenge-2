<?php

namespace App\Http\Requests;

use App\Enums\VehicleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParkVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'licence_plate' => ['required', 'string', 'max:32'],
            'type' => ['required', Rule::enum(VehicleType::class)],
        ];
    }
}
