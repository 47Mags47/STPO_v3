<?php

namespace App\Http\Requests\Payment;

use App\Models\Administrate\Bank;
use App\Models\Administrate\Division;
use App\Models\Base\UploadFile;
use App\Models\Payment\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentFileStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'event_id'      => ['required', 'exists:' . Event::class . ',id'],
            'bank_id'       => ['required', 'exists:' . Bank::class . ',id'],
            'division_id'   => [
                Rule::requiredIf(fn () => !user()->hasPermission('payment_worker')),
                'exists:' . Division::class . ',id'
            ],
            'file_ids'      => ['required', 'array'],
            'file_ids.*'    => ['exists:' . UploadFile::class . ',id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'event' => 'Выплата',
            'file'  => 'Файлы на выплату'
        ];
    }
}
