<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'min' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'max' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'q'   => $this->filled('q')   ? (string) $this->q   : null,
            'min' => $this->filled('min') ? (int)    $this->min : null,
            'max' => $this->filled('max') ? (int)    $this->max : null,
        ]);
    }

    public function filters(): array
    {
        $filters = $this->validated();

        if (isset($filters['min'], $filters['max']) && $filters['min'] > $filters['max']) {
            [$filters['min'], $filters['max']] = [$filters['max'], $filters['min']];
        }

        return $filters;
    }
}
