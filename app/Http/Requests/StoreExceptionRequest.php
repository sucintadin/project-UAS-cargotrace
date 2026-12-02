<?php

namespace App\Http\Requests;

use App\Enums\DelaySeverity;
use App\Enums\ExceptionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'exception_type' => ['required', Rule::enum(ExceptionType::class)],
            'severity' => ['required', Rule::in([DelaySeverity::Low->value, DelaySeverity::Medium->value, DelaySeverity::High->value])],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'detected_at' => ['nullable', 'date'],
            'delay_impact_hours' => ['nullable', 'numeric', 'min:0', 'max:720'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ];
    }
}
