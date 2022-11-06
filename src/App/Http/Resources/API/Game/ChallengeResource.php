<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class ChallengeResource extends JsonResource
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
            'id'        => $this->id,
            'title'     => $this->title,
            'text'      => $this->text,
            'icon'      => $this->icon,
            'points'    => $this->points,
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
