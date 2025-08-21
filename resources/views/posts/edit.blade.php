@extends('layouts.app')

@section('title', 'Update Post')

@section('content')
  <div class="w-full max-w-lg justify-content-center mx-auto mt-10">

    <form action="{{ route('posts.update', $post) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Title</label>
      <input
      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
      id="title" type="text" placeholder="Title" name="title" value="{{ old('title', $post->title) }}">
    </div>

    <div class="mb-6">
      <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
      <textarea name="description"
      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
      placeholder="Description">{{ old('description', $post->description) }}</textarea>
    </div>

    <div class="mb-6">
      <label class="block text-gray-700 text-sm font-bold mb-2" for="creator">Post Creator</label>
      <select name="creator" id="creator"
      class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
      @foreach($users as $user)
      <option value="{{ $user->id }}" {{ old('creator', $post->user_id) == $user->id ? 'selected' : '' }}>
      {{ $user->name }}
      </option>
    @endforeach
      </select>
    </div>

    <div class="flex items-center justify-between">
      <button class="bg-blue-500 hover:bg-blue-700 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
      type="submit">
      Update Post
      </button>
    </div>
    </form>

    @if($errors->any())
    <div class="text-red-500 mt-2">
    @foreach($errors->all() as $error)
    <p>{{ $error }}</p>
    @endforeach
    </div>
    @endif

    <p class="text-center text-gray-500 text-xs mt-4">
    &copy;2020 Acme Corp. All rights reserved.
    </p>
  </div>
@endsection