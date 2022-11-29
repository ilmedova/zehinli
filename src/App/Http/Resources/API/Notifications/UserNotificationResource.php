<?php

namespace App\Http\Resources\API\Notifications;

use Illuminate\Http\Resources\Json\JsonResource;

class UserNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'is_read' => $this->is_read,
            'notification'  => NotificationResource::make($this->notification)
        ];
    }
}
