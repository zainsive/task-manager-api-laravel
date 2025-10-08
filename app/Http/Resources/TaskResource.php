<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\TagResource;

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
        'due_date' => $this->due_date?->format('Y-m-d'),
        'status' => $this->status,
        'project' => ProjectResource::make($this->whenLoaded('project')),
        'tags' => TagResource::collection($this->whenLoaded('tags')),
    ];
}
}
