<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
    @extends('layouts.app')

    @section('content')
        <div class=" mx-auto px-4 py-6">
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
                        @foreach ($posts as $post)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $post->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $post->user->name }}</td>
                                <td class=" px-6 py-4 text-sm text-gray-900">{{ $post->description }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $post->created_at->diffForHumans() }}
                                </td>

                                <td class="flex px-6 py-4">
                                    <a class="bg-green-500 p-2 font-bold text-white"
                                        href="{{ route('posts.show', $post['id']) }}" class="">
                                        View
                                    </a>
                                    <a class="bg-blue-500 p-2 font-bold text-white"
                                        href="{{ route('posts.edit', $post->id) }}" class="">
                                        Edit
                                    </a>
                                    <a href="{{ route('posts.confirmDelete', $post->id) }}"
                                        class="bg-red-500 p-2 font-bold text-white">
                                        Delete
                                    </a>
                                </td>
            </div>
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

</x-app-layout>
