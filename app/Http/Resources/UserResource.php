<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Nette\Utils\DateTime;

class UserResource extends JsonResource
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
            'name' => $this->name,  
            'type' => $this->type,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'image' => $this->image ? URL::to('/assets/media/images/avatars/'.$this->picture) : URL::to('http://ssl.gstatic.com/accounts/ui/avatar_2x.png'),
            'status' => $this->status,
            'deleted_flag' => $this->status,
            'created_at' => $this->formatDate($this->created_at)
        ];
    }
    private function formatDate($date)
    {
        $dateTime = DateTime::from($date);
        return $dateTime->format('d M Y');
    }
}
