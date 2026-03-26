<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettlementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'group_id' => $this->group_id,
            'payer' => new UserResource($this->payer),
            'payee' => new UserResource($this->payee),
            'amount' => $this->amount,
            'note' => $this->note,
            'settled_at' => $this->settled_at,
            'created_at' => $this->created_at,
        ];
    }
}
