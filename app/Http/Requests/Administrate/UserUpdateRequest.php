<?php

namespace App\Http\Requests\Administrate;

use App\Models\Base\User;
use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name'        => ['required', 'string', 'min:1', 'max:255'],
            'last_name'         => ['nullable', 'string', 'min:1', 'max:255'],
            'middle_name'       => ['nullable', 'string', 'min:1', 'max:255'],
            'full_name'         => ['required', 'string', 'min:1', 'max:255'],
            'phone'             => ['nullable', 'string', 'regex:/\+7 \([0-9]{3}\) [0-9]{3} [0-9]{2}-[0-9]{2}/'],
            'phone_dob'         => ['nullable', 'string', 'min:1', 'max:10'],
            'login'             => ['required', 'string', 'min:1', 'max:255', 'unique:' . User::class . ',login,' . $this->route('user')->id]
        ];
    }
}
