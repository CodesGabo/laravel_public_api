<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovementsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'category' => [
                   'id' => $this->product->category->id, 
                   'name' => $this->product->category->name, 
                ]
            ],
            'quantity' => $this->quantity,
            'movimentsType' => $this->movement_type,
            'createdAt' => $this->created_at,
        ];
    }
}
