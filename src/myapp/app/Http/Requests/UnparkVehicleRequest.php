<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnparkVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'licence_plate' => ['required', 'string', 'max:32'],
        ];
    }
}
