<?php

namespace App\Http\Resources\Payment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at,
            'bank' => [
                'id' => $this->bank->id,
                'name' => $this->bank->name,
            ],
            'event' => [
                'id' => $this->bank->id,
                'in_date' => $this->bank->in_date,
            ],
            'file'=> $this->file->toResource(),
        ];
    }
}
