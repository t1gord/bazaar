<?php

namespace App\Http\Resources;

use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var UserNotification $this */
        return [
            'id' => $this->id,
            'title' => $this->value->title,
            'text' => $this->value->text,
            'isRead' => $this->isRead($request->input('query.userId')),
            'date' => $this->created_at->translatedFormat('d M Y H:i')
        ];
    }
}
