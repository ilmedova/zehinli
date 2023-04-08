<?php

namespace App\Http\Resources\API\Game\ClassicQuize;

use Illuminate\Http\Resources\Json\JsonResource;

class ClassicVariantArrayItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
