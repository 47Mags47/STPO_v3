<?php

namespace App\Http\Resources\Payment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankContractResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'number'    => $this->number,
            'signed_at' => $this->signed_at,
            'bank'      => [
                'id'    => $this->bank?->id,
                'name'  => $this->bank?->name,
            ],
            'template'  => [
                'id'            => $this->template->id,
                'description'   => $this->template->description,
            ],
        ];
    }
}
