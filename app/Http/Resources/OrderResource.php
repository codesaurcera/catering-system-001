<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Nette\Utils\DateTime;

class OrderResource extends JsonResource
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
            'user_id' => $this->user_id,
            'sub_total' => $this->sub_total,
            'grand_total' => $this->grand_total,
            'receiver_name' => $this->receiver_name,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'type' => $this->type,
            'status' => $this->status,
            'created_at' => $this->formatDate($this->created_at),
            'user' => new UserResource($this->user),
            'order_items' => OrderItemResource::collection($this->order_items),
            'item_count' => $this->order_items ? count($this->order_items) : 0
        ];
    }

    private function formatDate($date)
    {
        $dateTime = DateTime::from($date);
        return $dateTime->format('d M Y');
    }
}
