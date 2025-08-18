<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->paginate(10);
        $users = User::all();
        return view("posts.index", ["posts" => $posts, "users" => $users]);
    }



    public function create()
    {
        $users = User::all();
        return view('posts.create', ["users" => $users]);
    }

    public function store(Request $request)
    {
        Post::create([
            "title" => $request->title,
            "description" => $request->description,
            "creator" => $request->creator,
            "user_id" => $request->creator
        ]);
        return redirect()->route("posts.index");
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



}