<?php

namespace App\Http\Resources\Base;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"                => $this->id,
            'first_name'        => $this->first_name,
            'last_name'         => $this->last_name,
            'middle_name'       => $this->middle_name,
            'full_name'         => $this->full_name,
            'phone'             => $this->phone,
            'phone_dob'         => $this->phone_dob,
            'email'             => $this->email,
            'avatar'            => $this->avatar_id !== null
                ? asset('storage/' . $this->avatar->localPath)
                : asset('storage/avatars/default.png'),
            'divisions'         => $this->divisions->map(fn($division) => [
                'id'    => $division->id,
                'name'  => $division->name,
            ]),
        ];
    }
}
