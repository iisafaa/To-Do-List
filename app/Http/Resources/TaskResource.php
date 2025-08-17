<?php

namespace App\Http\Resources;

use App\Enum\TaskStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status ?? TaskStatusEnum::INCOMPLETE->value,
            'created_at' => $this->created_at,
            'updated_at' =>$this->updated_at
        ];
    }
}
