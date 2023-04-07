<?php

namespace App\Http\Resources\API\Additinal;

use Illuminate\Http\Resources\Json\JsonResource;

class FaqCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id"    => $this->id,
            "question"    => $this->question,
            "answer"    => $this->answer,
        ];
    }
}
