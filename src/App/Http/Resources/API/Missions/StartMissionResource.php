<?php

namespace App\Http\Resources\API\Missions;
use App\Http\Resources\API\Game\QuestionArrayItemResource;
use App\Http\Resources\API\Bonus\BonusResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StartMissionResource extends JsonResource
{
    public function __construct($bonuses, $mission, $questions)
    {
        // Ensure you call the parent constructor
        $resource['bonuses'] = $bonuses;
        $resource['mission'] = $mission;
        $resource['questions'] = $questions;
        parent::__construct($resource);
        $this->resource = $resource;
    }

    public function toArray($request)
    {
        return [
            'bonuses'  => BonusResource::make($this['bonuses']),
            'mission'  => MissionResource::make($this['mission']),
            'questions' => QuestionArrayItemResource::collection($this['questions'])
        ];
    }
}
