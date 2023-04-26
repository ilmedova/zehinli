<?php

namespace App\Http\Resources\API\Missions;

use Illuminate\Http\Resources\Json\JsonResource;

class MissionResource extends JsonResource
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
            "category_event_id"=> $this->id,
            "title"=> $this->title,
            "category_id" => $this->category->name,
            "pass_time" => $this->pass_time . ' minut',
            "pass_value" => $this->pass_value. ' dogry jogap',
        ];
    }
}
