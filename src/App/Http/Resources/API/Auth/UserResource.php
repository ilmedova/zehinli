<?php

namespace App\Http\Resources\API\Auth;

use App\Http\Resources\API\Game\LeagueResource;
use App\Http\Resources\API\Game\RankResource;
use App\Http\Resources\API\Account\CityResource;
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
            'city'          => CityResource::make($this->city),
            'email'         => $this->email ?? null,
            'avatar'        => $this->avatar,
            'rank'          => RankResource::make($this->rank),
            'league'        => LeagueResource::make($this->league),
            'token'         => $this->token ?? null,
            'rank_progress' => $this->rank_progress,
            'current_xp'    => $this->current_xp,
            'total_xp'      => $this->total_xp,
            'device'        => $this->device,
            'has_new_notifications' => $this->has_new_notifications
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
