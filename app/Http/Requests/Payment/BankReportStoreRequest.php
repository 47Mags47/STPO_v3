<?php

namespace App\Http\Requests\Payment;

use App\Models\Administrate\Bank;
use Illuminate\Foundation\Http\FormRequest;

class BankReportStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bank_id' => ['required', 'exists:' . Bank::class . ',id'],
        ];
    }
}
