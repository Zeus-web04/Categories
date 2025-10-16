<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Categories - My Laravel App</title>
    <!-- Add your CSS links here -->
</head>
<body>
    <header>
        <h1>Categories Section</h1>
        <nav>
            <a href="{{ route('categories.index') }}">All Categories</a> |
            <a href="{{ route('posts.index') }}">Posts</a> |
            <a href="{{ route('tags.index') }}">Tags</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} My Laravel App</p>
    </footer>
</body>
</html>
