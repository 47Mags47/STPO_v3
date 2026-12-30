<?php

namespace App\Http\Requests\Administrate;

use App\Models\Administrate\Law;
use App\Models\Administrate\Payment;
use Illuminate\Foundation\Http\FormRequest;

class PaymentUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code'      => ['required', 'string', 'min:1', 'max:255', 'unique:'. Payment::class .',code,' . $this->route('payment')->id],
            'name'      => ['required', 'string', 'min:1', 'max:255', 'unique:'. Payment::class .',name,' . $this->route('payment')->id],
            'kbk'       => ['required', 'string', 'regex:/[0-9]{20}/'],
            'law_id'    => ['required', 'exists:' . Law::class .',id']
        ];
    }
}
