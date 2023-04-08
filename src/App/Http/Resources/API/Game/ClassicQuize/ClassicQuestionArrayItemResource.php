<?php

namespace App\Http\Resources\API\Game\ClassicQuize;

use App\Http\Resources\API\Game\VariantArrayItemResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassicQuestionArrayItemResource extends JsonResource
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
            'id'        => $this['id'],
            'text'      => $this['text'][app()->getLocale()],
            'index'     => $this['index'],
           // 'variants'  => VariantArrayItemResource::collection($this['variants'])
        ];
    }
}
