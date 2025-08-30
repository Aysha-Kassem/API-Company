<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'order_number'  => $this->order_number,
            'customer_name' => $this->customer_name,
            'customer_email'=> $this->customer_email,
            'customer_phone'=> $this->customer_phone,
            'message'       => $this->message,
            'total_amount'  => $this->total_amount,
            'state'         => $this->state,
            'service'       => new ServiceResource($this->whenLoaded('service')),
            'created_at'    => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}

