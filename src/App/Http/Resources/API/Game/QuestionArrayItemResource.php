<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class QuestionArrayItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $text = json_decodde($this['text']);
        return [
            'id'        => $this['id'],
            //'text'      => $this['text'],
            'text'      => $text[app()->getLocale()],
            'index'     => $this['index'],
            'xp'        => $this['xp'],
            'variants'  => VariantArrayItemResource::collection($this['variants'])
        ];
    }
}
