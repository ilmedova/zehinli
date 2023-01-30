<?php

namespace App\Http\Resources\API\Billing;

use Illuminate\Http\Resources\Json\JsonResource;

class PricingResource extends JsonResource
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
            'id'       => $this->id,
            'title'     => $this->title,
            'price'     => $this->price,
            'is_trial'  => $this->is_trial,
            'days'      => $this->time
        ];
    }
}
