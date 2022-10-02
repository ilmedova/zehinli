<?php

namespace App\Http\Resources\API\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'id'            => $this->id,
            'name'          => $this->name,
            'surname'       => $this->surname,
            'phone'         => $this->phone,
            'email'         => $this->email ?? null,
            'rank'          => $this->rank,
            'league'        => $this->league,
            'token'         => $this->token ?? null,
            'rank_progress' => $this->rank_progress,
            'current_xp'    => $this->current_xp,
            'total_xp'      => $this->total_xp,
            'device'        => $this->device
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
