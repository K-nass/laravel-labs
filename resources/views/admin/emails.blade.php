@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-6 py-6">
        <h2 class="text-xl font-bold mb-4">All User Emails</h2>
        <ul class="list-disc pl-5">
            @foreach ($emails as $email)
                <li class="text-gray-700">{{ $email }}</li>
            @endforeach
        </ul>
    </div>
@endsection
