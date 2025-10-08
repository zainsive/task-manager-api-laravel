<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;

use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Response;

use Illuminate\Support\Collection;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['project', 'tags'])
            ->orderBy('due_date', 'asc')
            ->get();

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request)
    {
        $validatedData = $request->validated();
        $project = Project::find($validatedData['project_id']);

        // Create the task but exclude the tags for now
        $task = $project->tasks()->create(collect($validatedData)->except('tags')->toArray());

        // Process and sync the tags using our new helper method
        if (isset($validatedData['tags'])) {
            $tagIds = $this->processTags($validatedData['tags']);
            $task->tags()->sync($tagIds);
        }

        return TaskResource::make($task->load(['project', 'tags']))
            ->response()->setStatusCode(201);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $validatedData = $request->validated();
        $task->update(collect($validatedData)->except('tags')->toArray());
        $tagIds = $this->processTags($validatedData['tags'] ?? []);
        $task->tags()->sync($tagIds);

        return TaskResource::make($task->load(['project', 'tags']));
    }


    public function destroy(Request $request, Task $task)
    {
        if (!$request->user()->tasks()->where('tasks.id', $task->id)->exists()) {
            abort(403, 'You are not authorized to perform this action.');
        }

        $task->delete();

        return response()->noContent(); // Returns a 204 status code
    }

     private function processTags(array $tags): array
    {
        //
        $defaultUser = User::firstOrCreate(
            ['email' => 'default@example.com'],
            ['name' => 'Default User', 'password' => Hash::make('password')]
        );

        return collect($tags)->map(function ($tag) use ($defaultUser) {
            if (is_numeric($tag)) {
                //
                return (int)$tag;
            }

            //
            return $defaultUser->tags()->firstOrCreate(['name' => $tag])->id;
        })->all();
    }
}
