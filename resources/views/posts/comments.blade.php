@foreach ($post->comments as $comment)
    <div class="mb-2 p-2 border rounded">
        <strong>{{ $comment->author_name ?? 'Guest' }}</strong>
        <p>{{ $comment->body }}</p>
    </div>
@endforeach

<form action="{{ route('comments.store', $post->id) }}" method="POST" class="mt-4">
    @csrf
    <input type="text" name="author_name" class="w-full border rounded p-2 mb-2" placeholder="Your name (optional)">
    <textarea name="body" rows="3" class="w-full border rounded p-2" placeholder="Write a comment..."></textarea>
    <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded">Add Comment</button>
</form>