<?php

namespace App\Http\Requests\SFR\FSD;

use App\Models\SFR\FSD\TransitCategory;
use Illuminate\Foundation\Http\FormRequest;

class TransitCategoryUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'wp_category_id'    => ['required', 'integer', 'min:0', 'max:1000000', 'unique:'. TransitCategory::class .',wp_category_id,' . $this->route('transit_category')->id],
            'name'              => ['required', 'string', 'min:1', 'max:255']
        ];
    }
}
