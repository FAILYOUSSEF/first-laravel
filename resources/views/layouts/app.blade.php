<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel Portal</title>
    <script src="https://cdn.tailwindcss.com"></script> </head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white flex gap-6">
        <a href="/articles" class="hover:underline">Articles</a>
        <a href="/comments" class="hover:underline">Comments</a>
        <a href="/users" class="hover:underline">Users</a>
    </nav>

    <div class="container mx-auto mt-8 p-4 bg-white shadow-lg rounded">
        @yield('content')
    </div>
</body>
</html>