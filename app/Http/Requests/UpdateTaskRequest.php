<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Use the 'task' route parameter.
        // Check if the authenticated user's tasks include the one being updated.
        $task = $this->route('task');
        return $this->user()->tasks()->where('tasks.id', $task->id)->exists();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')->where('user_id', $this->user()->id),
            ],
            'tags' => 'nullable|array',
            'tags.*' => [
                'integer',
                Rule::exists('tags', 'id')->where('user_id', $this->user()->id),
            ],
            'due_date' => 'nullable|date',
            'status' => ['required', Rule::in(['todo', 'in-progress', 'done'])],
        ];
    }
}
