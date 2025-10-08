<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth is disabled
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'tags' => 'nullable|array',
            'tags.*' => 'integer|exists:tags,id',
            'due_date' => 'nullable|date',
            'status' => ['required', Rule::in(['todo', 'in-progress', 'done'])],
        ];
    }
}
