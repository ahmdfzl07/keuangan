<?php

namespace App\Http\Requests;

use App\Models\Envelope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnvelopeFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', Rule::in(array_keys(Envelope::CATEGORIES))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ];
    }
}
