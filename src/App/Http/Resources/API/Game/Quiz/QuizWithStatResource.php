<?php

namespace App\Http\Resources\API\Game\Quiz;

use App\Http\Resources\API\Game\PrizeResource;
use Domain\Prizes\Models\Prize;
use Domain\Users\Models\UserQuiz;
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
            'id'                  => $this->id,
            'day'                 => $this->day,
            'title'               => $this->title,
            'description'         => $this->description,
            'is_active'           => $this->status,
            'from'                => $this->from . 'T',
            'to'                  => $this->to . 'T',
            'image'               => $this->image,
            'has_started'         => $this->has_started,
            'has_ended'           => $this->has_ended,
            'can_participate'     => $this->can_participate,
            'duration_in_minutes' => $this->duration_in_minutes,
            'main_prize'          => PrizeResource::make(Prize::where('quiz_id', $this->id)->where('is_main', 1)->first()),
            'prizes'              => PrizeResource::collection(Prize::where('quiz_id', $this->id)->orderBy('is_main', 'DESC')->get()),
            'result_reference'    => QuizResultResource::make(UserQuiz::where('quiz_id', $this->id)->where('user_id', $request->user()->id)->first()),
            'questions_count'     => 10,
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }

}
