@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-6">
        <div class="mb-4">
            <a href="{{ route('posts.create') }}"
                class="inline-block px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">
                Create Post
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border border-gray-200 shadow-sm rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Posted By</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Description</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Created At</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($posts as $post)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $post->title}}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $post->user ? $post->name : "not found"}}
                            <td class=" px-6 py-4 text-sm text-gray-900">{{ $post->description}}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $post->created_at }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('posts.confirmDelete', $post['id']) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('posts.show', $post['id']) }}"
                                        class="px-3  py-1 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1">
                                        View
                                    </a>
                                    <a href="{{ route('posts.confirmDelete', $post) }}"
                                        class="px-3 py-1 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700">
                                        Delete
                                    </a>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $posts->links() }}
            </div>

        </div>
    </div>

@endsection