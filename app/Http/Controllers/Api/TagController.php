<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return TagResource::collection($tags);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
        ]);

        $defaultUser = User::firstOrCreate(
            ['email' => 'default@example.com'],
            ['name' => 'Default User', 'password' => Hash::make('password')]
        );

        $tag = $defaultUser->tags()->create($validatedData);

        return TagResource::make($tag)->response()->setStatusCode(201);
    }

    public function show(Tag $tag)
    {
        return TagResource::make($tag);
    }

    public function update(Request $request, Tag $tag)
    {

        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tags')->ignore($tag->id),
            ],
        ]);

        $tag->update($validatedData);

        return TagResource::make($tag);
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return response()->noContent();
    }

}
