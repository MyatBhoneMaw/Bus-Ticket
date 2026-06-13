<?php

namespace App\Http\Requests;

use App\DTO\Route\StoreRouteDTO;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RouteStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'from_city' => ['required'],
            'to_city' => ['required'],
            'duration' => [
                'required',
                'regex:/^\d+\sHours$/'
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'duration.regex' => 'Duration format must be like: 5 Hours',
        ];
    }
    public function toDTO(): StoreRouteDTO
    {
        return StoreRouteDTO::fromRequest($this);
    }
}
