<?php

namespace App\Http\Requests\SFR\FSD;

use App\Models\SFR\FSD\TransitCategory;
use Illuminate\Foundation\Http\FormRequest;

class TransitEquivalentStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'   => ['required', 'exists:'. TransitCategory::class .',id'],
            'equivalent'    => ['required', 'min:0', 'max:500000', 'decimal:0,2'],
            'date_start'    => ['required', 'date'],
            'date_end'      => ['nullable', 'date'],
        ];
    }
}
