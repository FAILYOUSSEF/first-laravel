<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/articles', function () {
    $articles = [
        ['id' => 1, 'title' => 'Laravel for Beginners', 'detail' => 'Full guide to Laravel...', 'comment' => 'Very helpful!'],
        ['id' => 2, 'title' => 'Mastering Blade', 'detail' => 'Learn how to use @yield and @section...', 'comment' => 'Clear examples.'],
    ];
    return view('articles', compact('articles'));
});


Route::get('/articles/{id}', function ($id) {
    
    $article = [
        'id' => $id, 
        'title' => 'Article ' . $id, 
        'detail' => 'This is the full detailed content for article number ' . $id . '.', 
        'comment' => 'Sample comment for this post.'
    ];
    
    return view('detail', compact('article'));
});

Route::get('/comments', function () {
    $comments = [
        (object)['id' => 1, 'text' => 'This is a sample comment'],
    ];
    return view('comments', compact('comments'));
});

Route::get('/users', function () {
    return view('users');
});