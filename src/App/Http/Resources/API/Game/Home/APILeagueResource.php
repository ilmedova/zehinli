<?php

namespace App\Http\Resources\API\Game\Home;

use Illuminate\Http\Resources\Json\JsonResource;

class APILeagueResource extends JsonResource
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
            'name'      => $this['name'][app()->getLocale()],
            'leaders'   => LeaderResource::collection($this['leaders'])
        ];
    }
}
