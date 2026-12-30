<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'group_id'      => $this->group->id,
            'name'          => $this->name,
            'route_name'    => $this->route_name,
        ];
    }
}
