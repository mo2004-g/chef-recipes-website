<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
             'id'=>$this->id,
            'Recipe_Name'=>$this->name,
            'Type'=>$this->type,
            'Ingredients'=>$this->ingredients,
            'Steps'=>$this->steps,
            'Image'=>$this->image,
            'Video'=>$this->video,
        ];
    }
}
