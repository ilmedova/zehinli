<?php

namespace App\Http\Resources\API\Account;

use Illuminate\Http\Resources\Json\JsonResource;

class AchievementTypeResource extends JsonResource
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
            'id'            => $this->id,
            'title'         => $this->title,
            'achievements'  => AchievementResource::collection($this->achievements)
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
