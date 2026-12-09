<?php

namespace App\Http\Requests\Payment;

use App\Models\Administrate\Bank;
use App\Models\Administrate\Template;
use Illuminate\Foundation\Http\FormRequest;

class BankContractUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'number'        => ['required', 'string', 'min:1', 'max:255'],
            'signed_at'     => ['required', 'date'],
            'bank_id'       => ['required', 'exists:' . Bank::class . ',id'],
            'template_id'   => ['required', 'exists:' . Template::class . ',id'],
        ];
    }
}
