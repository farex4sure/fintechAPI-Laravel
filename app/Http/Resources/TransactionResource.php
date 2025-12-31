<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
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
            'wallet_id' => $this->wallet_id,
            'type' => $this->type,
            'amount' => (float) $this->amount,
            'fee' => $this->fee ? (float) $this->fee : null,
            'status' => $this->status,
            'reference' => $this->reference,
            'description' => $this->description,
            'metadata' => $this->metadata,
            'related_transaction_id' => $this->related_transaction_id,
            'related_transaction' => new TransactionResource($this->whenLoaded('relatedTransaction')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
