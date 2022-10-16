<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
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
            'description'   => $this->description,
            'type'          => $this->type,
            'from'          => $this->from,
            'to'            => $this->to,
            'image'         => $this->image,
            'limit_per_day' => $this->limit_per_day
        ];
    }
}
