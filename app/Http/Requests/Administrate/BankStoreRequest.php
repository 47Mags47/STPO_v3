<?php

namespace App\Http\Requests\Administrate;

use App\Models\Administrate\Bank;
use Illuminate\Foundation\Http\FormRequest;

class BankStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code'      => ['required', 'string', 'min:1', 'max:255', 'unique:'. Bank::class .',code'],
            'name'      => ['required', 'string', 'min:1', 'max:255'],
            'number'    => ['required', 'string', 'min:1', 'max:15']
        ];
    }
}
