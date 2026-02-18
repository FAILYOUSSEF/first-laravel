@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">All Articles</h1>
    
    <div class="grid gap-4">
        @foreach($articles as $article)
            <div class="p-4 border rounded shadow-sm bg-white">
                <h2 class="text-xl font-semibold">{{ $article['title'] }}</h2>
                <a href="/articles/{{ $article['id'] }}" 
                   class="inline-block mt-2 bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700">
                    View Details
                </a>
            </div>
        @endforeach
    </div>
@endsection