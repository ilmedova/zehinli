<?php

namespace App\Http\Resources\API\Specialists;

use App\Http\Resources\API\Game\QuestionArrayItemResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StartSpecialistResource extends JsonResource
{
    public function __construct($specialist, $questions)
    {
        // Ensure you call the parent constructor
        $resource['specialist'] = $specialist;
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
            'specialist'  => SpecialistResource::make($this['specialist']),
            'questions' => QuestionArrayItemResource::collection($this['questions'])
        ];
    }
}
