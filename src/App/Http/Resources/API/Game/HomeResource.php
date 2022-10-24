<?php

namespace App\Http\Resources\API\Game;

use App\Http\Resources\API\Game\Quiz\QuizWithStatResource;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeResource extends JsonResource
{
    public function __construct($quizzes, $challenges, $prizes)
    {
        // Ensure you call the parent constructor
        $resource['quizzes'] = $quizzes;
        $resource['challenges'] = $challenges;
        $resource['prizes'] = $prizes;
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
            'quizzes'       => QuizWithStatResource::collection($this['quizzes']),
            'challenges'    => ChallengeResource::collection($this['challenges']),
            'prizes'        => PrizeResource::collection($this['prizes']),
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
