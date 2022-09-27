<?php

namespace App\Http\Resources\API\Quotes;

use Illuminate\Http\Resources\Json\JsonResource;

class QuoteResource extends JsonResource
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
            'id'     => $this->id,
            'text'   => $this->text,
            'author' => AuthorResource::make($this->author)
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
        ];
    }
}
