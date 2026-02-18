@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Manage Comments</h1>

    <form action="/comments/add" method="POST" class="mb-8">
        @csrf
        <input type="text" name="text" placeholder="Write a comment..." class="border p-2 rounded w-64">
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Add</button>
    </form>

    <hr>

    <ul class="mt-4">
        @foreach($comments as $comment)
            <li class="flex justify-between items-center bg-gray-50 p-2 mb-2 border">
                <span>{{ $comment->text }}</span>
                <form action="/comments/{{ $comment->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500 font-bold">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection