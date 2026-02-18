@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <a href="/articles" class="text-blue-500 hover:underline">← Back to Articles</a>
        
        <h1 class="text-3xl font-bold mt-4">{{ $article['title'] }}</h1>
        <p class="text-gray-600 mt-2 text-sm italic">Article ID: {{ $article['id'] }}</p>
        
        <div class="mt-6 p-4 bg-gray-50 rounded border">
            <h2 class="font-bold text-lg mb-2">Description</h2>
            <p class="text-gray-800 leading-relaxed">{{ $article['detail'] }}</p>
        </div>

        <div class="mt-8 border-t pt-4">
            <h3 class="font-semibold text-blue-600">Top Comment:</h3>
            <p class="text-gray-700 italic">"{{ $article['comment'] }}"</p>
        </div>
    </div>
@endsection