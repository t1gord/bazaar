<?php

namespace App\Http\Resources;

use App\Actions\ShortcodeReplaceAction;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin UserNotification
 */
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
        return [
            'id' => $this->id,
            'title' => ShortcodeReplaceAction::handle(order: $this->order, user: $this->user, content: $this->value->title),
            'text' => ShortcodeReplaceAction::handle(order: $this->order, user: $this->user, content: $this->value->text),
            'isRead' => $this->isRead($request->input('query.userId')),
            'date' => $this->created_at->translatedFormat('d M Y H:i')
        ];
    }
}
