<?php

namespace App\Http\Resources\API\Specialists;

use App\Http\Resources\API\Game\QuestionArrayItemResource;
use Illuminate\Http\Resources\Json\JsonResource;

class SpecialistResource extends JsonResource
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
            'id'  => $this->id
        ];
    }
}
