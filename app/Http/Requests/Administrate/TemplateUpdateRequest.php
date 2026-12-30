<?php

namespace App\Http\Requests\Administrate;

use App\Models\Base\UploadFile;
use Illuminate\Foundation\Http\FormRequest;

class TemplateUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'description'   => ['required', 'string', 'min:1'],
            'writer'        => ['nullable', 'string', 'min:1', 'max:255'],
            'file_id'       => ['nullable', 'exists:' . UploadFile::class . ',id'],
        ];
    }
}
