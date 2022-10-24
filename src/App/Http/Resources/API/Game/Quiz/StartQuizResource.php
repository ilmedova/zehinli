<?php

namespace App\Http\Resources\API\Game\Quiz;

use App\Http\Resources\API\Game\QuestionArrayItemResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StartQuizResource extends JsonResource
{
    public function __construct($quiz, $questions)
    {
        // Ensure you call the parent constructor
        $resource['quiz'] = $quiz;
        $resource['questions'] = $questions;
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
            'quiz'  => QuizResource::make($this['quiz']),
            'questions' => QuestionArrayItemResource::collection($this['questions'])
        ];
    }
}
