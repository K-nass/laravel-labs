@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto mt-10 p-6 bg-white shadow rounded">
        <h2 class="text-xl font-semibold mb-4">Delete Post</h2>
        <p> do u want delete this post</p>
        <div>
            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Yes</button>
                <a href={{ route("posts.index") }}>no</a>
            </form>

        </div>
    </div>
@endsection