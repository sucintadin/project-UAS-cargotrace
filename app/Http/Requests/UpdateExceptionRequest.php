<?php

namespace App\Http\Requests;

use App\Enums\DelaySeverity;
use App\Enums\ExceptionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExceptionRequest extends FormRequest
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
            'status' => ['sometimes', Rule::enum(ExceptionStatus::class)],
            'severity' => ['sometimes', Rule::in([DelaySeverity::Low->value, DelaySeverity::Medium->value, DelaySeverity::High->value])],
            'resolution_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
