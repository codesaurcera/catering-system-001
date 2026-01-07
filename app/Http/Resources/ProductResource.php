<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Nette\Utils\DateTime;

class ProductResource extends JsonResource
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
            'name' => $this->name,
            'category_id' => $this->category_id,
            'category' => $this->category,
            'price' => $this->price,
            'description' => $this->description,
            'stock' => $this->stock,
            'image' => $this->image ? URL::to('/assets/media/images/products/'.$this->image) : URL::to('/assets/media/no-image-available.jpeg'),
            'status' => $this->status,
            'deleted_flag' => $this->deleted_flag,
            'created_at' => $this->formatDate($this->created_at)
        ];
    }

    private function formatDate($date)
    {
        $dateTime = DateTime::from($date);
        return $dateTime->format('d M Y');
    }
}
