<?php

namespace App\Http\Resources\API\Game\Quiz;

use App\Http\Resources\API\Game\PrizeResource;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResultResource extends JsonResource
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
            'wrong_answers_count'   => $this->wrong_count,
            'right_answers_count'   => $this->right_count,
            'questions_count'       => 10,
            'time_spent_in_minutes' => ceil($this->time_spent/60000),
            'max_xp'                => $this->max_xp,
            'actual_xp'             => $this->actual_xp,
            'prize'                 => PrizeResource::make($this->prize),
            'questions_count'       => 10,
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
