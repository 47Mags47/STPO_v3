<?php

namespace App\Http\Resources\Buh\Deceased;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                            => $this->id,
            'deceased_last_name'            => $this->deceased_last_name,
            'deceased_first_name'           => $this->deceased_first_name,
            'deceased_middle_name'          => $this->deceased_middle_name,
            'famaly_member_last_name'       => $this->famaly_member_last_name,
            'famaly_member_first_name'      => $this->famaly_member_first_name,
            'famaly_member_middle_name'     => $this->famaly_member_middle_name,
            'recipient_last_name'           => $this->recipient_last_name,
            'recipient_first_name'          => $this->recipient_first_name,
            'recipient_middle_name'         => $this->recipient_middle_name,
            'is_recipient'                  => $this->is_recipient,
            'account'                       => $this->account,
            'summ'                          => $this->summ,
            'report_id'                     => $this->report_id,
        ];
    }
}
