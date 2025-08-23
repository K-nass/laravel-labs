<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:3',
        ]);

        $post->comments()->create([
            'body' => $validated['body'],
        ]);

        return redirect()->route('posts.show', $post->id);
    }

    public function edit(Comment $comment)
    {
        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:3',
        ]);

        $comment->update($validated);

        return redirect()->route('posts.show', $comment->commentable_id);
    }


    public function destroy(Comment $comment)
    {
        $postId = $comment->commentable_id;
        $comment->delete();
        return redirect()->route('posts.show', $postId);
    }
}

