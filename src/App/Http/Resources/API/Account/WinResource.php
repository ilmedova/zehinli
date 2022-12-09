<?php

namespace App\Http\Resources\API\Account;

use App\Http\Resources\API\Game\Quiz\QuizResultResource;
use Illuminate\Http\Resources\Json\JsonResource;

class WinResource extends JsonResource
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
            'id'                    => $this->id,
            'place'                 => $this->place,
            'type'                  => $this->daily,
            'earned_xp'             => $this->earned_xp,
            'quiz_result_reference' => QuizResultResource::make($this->userquiz)
        ];
    }
}
