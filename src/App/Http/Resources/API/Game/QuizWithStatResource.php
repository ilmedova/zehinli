<?php

namespace App\Http\Resources\API\Game;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizWithStatResource extends JsonResource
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
            'day'           => $this->day,
            'title'         => $this->title,
            'description'   => $this->description,
            'is_active'     => $this->status,
            'from'          => $this->from,
            'to'            => $this->to,
            'image'         => $this->image,
            'result_reference' => QuizResultResource::collection($this->user_quizzes)
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
