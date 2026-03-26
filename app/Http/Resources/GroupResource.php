<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'currency' => $this->currency,
            'created_by' => $this->creator->id,
            'members' => UserResource::collection($this->members),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
