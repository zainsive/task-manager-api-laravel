<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
      public function index()
    {
        $projects = Project::all();
        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $defaultUser = User::firstOrCreate(
            ['email' => 'default@example.com'],
            [
                'name' => 'Default User',
                'password' => Hash::make('password') // Create a dummy password
            ]
        );

        $project = $defaultUser->projects()->create($request->validated());

        return ProjectResource::make($project)->response()->setStatusCode(201);
    }

}
