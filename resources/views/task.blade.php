@extends('master')

@section('abc')
<form method="POST" action="{{ route('tasks.store') }}" class="max-w-md mx-auto mt-8">
    @csrf
    <div class="mb-4">
        <label for="title" class="block text-gray-700 font-bold mb-2">Title:</label>
        <input type="text" name="title" id="title" class="w-full border border-gray-300 p-2 rounded" required>
    </div>
    <div class="mb-4">
        <label for="description" class="block text-gray-700 font-bold mb-2">Description:</label>
        <textarea name="description" id="description" class="w-full border border-gray-300 p-2 rounded"></textarea>
    </div>
    <div class="mb-4">
        <label for="completed" class="inline-flex items-center">
            <input type="checkbox" name="completed" id="completed" class="form-checkbox">
            <span class="ml-2 text-gray-700">Completed</span>
        </label>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Create Task</button>
    
@endsection