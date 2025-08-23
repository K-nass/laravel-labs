@extends('layouts.app')

@section('title', 'Post Details')

@section('content')
    <div class="max-w-sm rounded overflow-hidden shadow-lg">
        <div class="px-6 py-4">
            <div class="font-bold text-xl mb-2">{{ $post->title }}</div>
            <div class="font-bold text-xl mb-2">{{ $post->description }}</div>
            <div class="font-bold text-xl mb-2">
                Posted by: {{ $post->user ? $post->user->name : 'Unknown' }}
            </div>

        </div>
    </div>

    <div class="container mx-auto py-6">
        <h1 class="text-2xl font-bold mb-4">{{ $post->title }}</h1>
        <p class="mb-6">{{ $post->description }}</p>
        <div class="mb-6">
            <form action="{{ route('comments.store', $post->id) }}" method="POST">
                @csrf
                <textarea name="body" rows="3" class="border rounded w-full p-2" placeholder="Add a comment..."></textarea>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 mt-2 rounded">Post Comment</button>
            </form>
        </div>

        <h2 class="text-xl font-semibold mb-4">Comments ({{ $post->comments->count() }})</h2>
        <div>
            @foreach ($post->comments as $comment)
                <div class="border p-3 rounded mb-3">
                    <div class="flex justify-between items-start">
                        <p>{{ $comment->body }}</p>
                        <div class="flex space-x-2">
                            <button
                                onclick="document.getElementById('edit-comment-{{ $comment->id }}').classList.toggle('hidden')"
                                class="text-yellow-500">Edit</button>
                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>


                    <form id="edit-comment-{{ $comment->id }}" action="{{ route('comments.update', $comment->id) }}"
                        method="POST" class="mt-2 hidden">
                        @csrf
                        @method('PUT')
                        <textarea name="body" class="border rounded w-full p-2">{{ $comment->body }}</textarea>
                        <button type="submit" class="bg-green-500 text-white px-3 py-1 mt-1 rounded">Update</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

@endsection
