<?php

namespace App\Http\Requests\Buh\Deceased;

use Illuminate\Foundation\Http\FormRequest;

class RecipientUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'deceased_last_name'        => ['required', 'string', 'min:1', 'max:255'],
            'deceased_first_name'       => ['required', 'string', 'min:1', 'max:255'],
            'deceased_middle_name'      => ['required', 'string', 'min:1', 'max:255'],

            'famaly_member_last_name'   => ['required', 'string', 'min:1', 'max:255'],
            'famaly_member_first_name'  => ['required', 'string', 'min:1', 'max:255'],
            'famaly_member_middle_name' => ['required', 'string', 'min:1', 'max:255'],

            'recipient_last_name'       => ['nullable', 'required_if:is_recipient,false', 'string', 'min:1', 'max:255'],
            'recipient_first_name'      => ['nullable', 'required_if:is_recipient,false', 'string', 'min:1', 'max:255'],
            'recipient_middle_name'     => ['nullable', 'required_if:is_recipient,false', 'string', 'min:1', 'max:255'],

            'account'                   => ['required', 'string', 'digits:20'],
            'summ'                      => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'is_recipient'              => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_recipient' => $this->boolean('is_recipient'),
        ]);
    }
}
