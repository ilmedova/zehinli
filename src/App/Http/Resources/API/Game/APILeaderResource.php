<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class APILeaderResource extends JsonResource
{
    public function __construct($leaders, $lead_position_holders)
    {
        $resource['leaders'] = $leaders;
        $resource['lead_position_holders'] = $lead_position_holders;
        parent::__construct($resource);
        $this->resource = $resource;
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'leaders'               => LeaderResource::collection($this->leaders),
            'lead_position_holders' => LeaderResource::collection($this->lead_position_holders)
        ];
    }
}
