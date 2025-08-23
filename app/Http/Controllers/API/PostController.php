<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->get();
        return response()->json([
            'message' => 'Posts retrieved successfully',
            'data' => PostResource::collection($posts)
        ]);
    }

    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return new PostResource($post);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10'
        ]);

        $validated['user_id'] = auth()->id();
        $post = Post::create($validated);

        return new PostResource($post->load('user'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized. You can only update your own posts.'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string|min:10'
        ]);

        $post->update($validated);

        return new PostResource($post->load('user'));
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);


        if ($post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized. You can only delete your own posts.'], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
            'post' => new PostResource($post)
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'logged out successfully']);
    }
}