<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class VariantArrayItemResource extends JsonResource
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
            'id'   => $this['id'],
            'text' => $this['text'][app()->getLocale()],
            'type' => $this['type']
        ];
    }
}
