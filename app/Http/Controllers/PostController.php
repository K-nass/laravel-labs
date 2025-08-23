<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->paginate(10);
        return view("posts.index", ["posts" => $posts]);
    }

    public function create()
    {
        $users = User::all();
        return view('posts.create', ['users' => $users]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required|min:10'
        ]);

        $validated['user_id'] = auth()->id();

        Post::create($validated);

        return redirect()->route("posts.index")->with('success', 'Post created successfully.');
    }


    public function show(Post $post)
    {
        return view('posts.show', ["post" => $post]);
    }

    public function confirmDelete(Post $post)
    {
        return view('posts.confirm-delete', ["post" => $post]);
    }


    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }

    public function edit($id)
    {
        $users = User::all();
        $post = Post::findOrFail($id);
        return view('posts.edit', ["post" => $post, "users" => $users]);
    }
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $post->update($validated);

        return redirect()->route('posts.index');
    }

    public function listEmails()
    {
        $emails = User::pluck('email');

        return view('admin.emails', compact('emails'));
    }


    public function trashed()
    {
        $posts = Post::onlyTrashed()->paginate(10);
        dd($posts);
    }

    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        dd($post);
    }

    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->forceDelete();
        dd($post);
    }



}