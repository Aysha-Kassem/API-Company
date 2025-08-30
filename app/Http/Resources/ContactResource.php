<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'full_name' => $this->full_name,
            'email'     => $this->email,
            'mobile'    => $this->mobile,
            'message'   => $this->message,
            'created_at'=> $this->created_at->format('Y-m-d H:i'),
        ];
    }
}

